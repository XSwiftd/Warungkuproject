<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Utama dengan ringkasan metrik real-time toko.
     */
    public function index(): View
    {
        $tenantId = Auth::user()->tenant_id;
        $today = Carbon::today()->toDateString();

        // 1. Total Penjualan & Jumlah Transaksi Hari Ini (terisolasi per tenant_id)
        $todayTransactionsQuery = Transaction::query()
            ->where('tenant_id', $tenantId)
            ->whereDate('transaction_date', $today);

        $todaySalesTotal = (float) (clone $todayTransactionsQuery)->sum('total_amount');
        $todayTransactionCount = (int) (clone $todayTransactionsQuery)->count();

        // 2. Jumlah Produk dengan Stok Menipis (stock <= min_stock)
        $lowStockCount = (int) Product::query()
            ->where('tenant_id', $tenantId)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        // 3. Total Sisa Utang Pelanggan yang Belum Lunas (menggunakan kolom remaining_debt)
        $unpaidDebtTotal = (float) Debt::query()
            ->where('tenant_id', $tenantId)
            ->where('remaining_debt', '>', 0)
            ->sum('remaining_debt');

        // 4. 5 Transaksi Terbaru untuk pemantauan cepat di Dashboard
        $recentTransactions = Transaction::query()
            ->where('tenant_id', $tenantId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // 5. Daftar maksimal 5 Produk Stok Menipis untuk peringatan cepat
        $lowStockProducts = Product::query()
            ->where('tenant_id', $tenantId)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'todaySalesTotal'       => $todaySalesTotal,
            'todayTransactionCount' => $todayTransactionCount,
            'lowStockCount'         => $lowStockCount,
            'unpaidDebtTotal'       => $unpaidDebtTotal,
            'recentTransactions'    => $recentTransactions,
            'lowStockProducts'      => $lowStockProducts,
            'txTotalCol'            => 'total_amount',
            'txDateCol'             => 'transaction_date',
            'stockCol'              => 'stock',
            'minStockCol'           => 'min_stock',
            'tenantId'              => $tenantId,
        ]);
    }

    /**
     * Menampilkan halaman Laporan Penjualan dan Estimasi Keuntungan (STR-007).
     */
    public function reports(Request $request): View
    {
        $tenantId = Auth::user()->tenant_id;
        $period = $request->input('period', 'daily');

        // Tentukan rentang tanggal filter laporan
        [$startDate, $endDate, $periodLabel] = $this->resolveDateRange($request, $period);

        // Query dasar transaksi pada periode terpilih (terisolasi per tenant_id)
        $baseTxQuery = Transaction::query()
            ->where('tenant_id', $tenantId)
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        $totalRevenue = (float) (clone $baseTxQuery)->sum('total_amount');
        $totalTransactions = (int) (clone $baseTxQuery)->count();

        // Pemisahan Omzet Tunai vs Penjualan Utang/Bon
        $cashRevenue = (float) (clone $baseTxQuery)
            ->whereIn(DB::raw('LOWER(payment_method)'), ['cash', 'tunai'])
            ->sum('total_amount');

        $debtRevenue = (float) (clone $baseTxQuery)
            ->whereIn(DB::raw('LOWER(payment_method)'), ['debt', 'utang', 'kasbon'])
            ->sum('total_amount');

        // Perhitungan Total Modal (HPP) dan Jumlah Item Terjual berdasarkan snapshot transaksi
        $itemFinancials = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.tenant_id', $tenantId)
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->selectRaw('
                COALESCE(SUM(COALESCE(transaction_items.purchase_price, products.purchase_price, 0) * transaction_items.quantity), 0) as total_cost,
                COALESCE(SUM(transaction_items.quantity), 0) as total_items_sold
            ')
            ->first();

        $totalCost = (float) ($itemFinancials->total_cost ?? 0);
        $grossProfit = $totalRevenue - $totalCost;
        $totalItemsSold = (int) ($itemFinancials->total_items_sold ?? 0);

        // Total Cicilan/Pelunasan Utang yang Diterima pada periode terpilih
        $debtPaymentsCollected = (float) DB::table('debt_payments')
            ->join('debts', 'debt_payments.debt_id', '=', 'debts.id')
            ->where('debts.tenant_id', $tenantId)
            ->whereDate('debt_payments.payment_date', '>=', $startDate)
            ->whereDate('debt_payments.payment_date', '<=', $endDate)
            ->sum('debt_payments.amount');

        // 5 Produk Terlaris pada periode terpilih
        $topProducts = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.tenant_id', $tenantId)
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->groupBy('transaction_items.product_id', 'products.name')
            ->selectRaw("
                COALESCE(products.name, 'Produk Dihapus') as product_name,
                SUM(transaction_items.quantity) as total_qty,
                SUM(COALESCE(transaction_items.subtotal, transaction_items.quantity * transaction_items.unit_price)) as total_sales,
                SUM(
                    COALESCE(transaction_items.subtotal, transaction_items.quantity * transaction_items.unit_price)
                    - (COALESCE(transaction_items.purchase_price, products.purchase_price, 0) * transaction_items.quantity)
                ) as total_profit
            ")
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Daftar Rincian Transaksi pada periode terpilih
        $transactions = (clone $baseTxQuery)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', [
            'period'                => $period,
            'periodLabel'           => $periodLabel,
            'startDate'             => $startDate,
            'endDate'               => $endDate,
            'totalRevenue'          => $totalRevenue,
            'totalCost'             => $totalCost,
            'grossProfit'           => $grossProfit,
            'totalTransactions'     => $totalTransactions,
            'totalItemsSold'        => $totalItemsSold,
            'cashRevenue'           => $cashRevenue,
            'debtRevenue'           => $debtRevenue,
            'debtPaymentsCollected' => $debtPaymentsCollected,
            'topProducts'           => $topProducts,
            'transactions'          => $transactions,
            'txTotalCol'            => 'total_amount',
            'txPaymentCol'          => 'payment_method',
            'txDateCol'             => 'transaction_date',
        ]);
    }

    /**
     * Menentukan tanggal mulai, tanggal akhir, dan label berdasarkan filter periode.
     */
    private function resolveDateRange(Request $request, string $period): array
    {
        $today = Carbon::today();

        return match ($period) {
            'weekly' => [
                $today->copy()->startOfWeek()->toDateString(),
                $today->copy()->endOfWeek()->toDateString(),
                'Minggu Ini (' . $today->copy()->startOfWeek()->translatedFormat('d M') . ' - ' . $today->copy()->endOfWeek()->translatedFormat('d M Y') . ')',
            ],
            'monthly' => [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
                'Bulan Ini (' . $today->translatedFormat('F Y') . ')',
            ],
            'custom' => (function () use ($request, $today) {
                $start = $request->filled('start_date')
                    ? Carbon::parse($request->input('start_date'))->toDateString()
                    : $today->copy()->startOfMonth()->toDateString();
                $end = $request->filled('end_date')
                    ? Carbon::parse($request->input('end_date'))->toDateString()
                    : $today->toDateString();

                if ($start > $end) {
                    [$start, $end] = [$end, $start];
                }

                return [
                    $start,
                    $end,
                    'Periode ' . Carbon::parse($start)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($end)->translatedFormat('d M Y'),
                ];
            })(),
            default => [
                $today->toDateString(),
                $today->toDateString(),
                'Hari Ini (' . $today->translatedFormat('d F Y') . ')',
            ],
        };
    }
}