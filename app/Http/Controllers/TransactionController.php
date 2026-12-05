<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Menampilkan riwayat transaksi penjualan milik toko aktif.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');
        $paymentMethod = $request->input('payment_method');
        $date = $request->input('date');

        $baseQuery = Transaction::forTenant($tenantId)
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($paymentMethod, function ($query, $paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            })
            ->when($date, function ($query, $date) {
                $query->whereDate('transaction_date', $date);
            });

        $totalTransactions = (clone $baseQuery)->count();
        $totalRevenue = (float) (clone $baseQuery)->sum('total_amount');
        $totalDebtRevenue = (float) (clone $baseQuery)
            ->where('payment_method', Transaction::METHOD_DEBT)
            ->sum('total_amount');

        $transactions = $baseQuery
            ->with(['user'])
            ->withCount('items')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'search',
            'paymentMethod',
            'date',
            'totalTransactions',
            'totalRevenue',
            'totalDebtRevenue'
        ));
    }

    /**
     * Menampilkan halaman kasir untuk membuat transaksi penjualan baru.
     */
    public function create(): View
    {
        $tenantId = auth()->user()->tenant_id;

        $products = Product::forTenant($tenantId)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('products'));
    }

    /**
     * Menyimpan transaksi penjualan baru, mengurangi stok produk, mencatat mutasi keluar,
     * serta otomatis membuat catatan piutang apabila metode pembayaran adalah kasbon/utang.
     */
    public function store(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in([Transaction::METHOD_CASH, Transaction::METHOD_DEBT])],
            'customer_name'  => [
                Rule::requiredIf(fn () => $request->input('payment_method') === Transaction::METHOD_DEBT),
                'nullable',
                'string',
                'max:150',
            ],
            'customer_phone'   => ['nullable', 'string', 'max:30'],
            'paid_amount'      => ['nullable', 'numeric', 'min:0'],
            'notes'            => ['nullable', 'string', 'max:500'],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'payment_method.required'      => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'            => 'Metode pembayaran tidak valid.',
            'customer_name.required'       => 'Nama pelanggan wajib diisi untuk transaksi utang / kasbon.',
            'customer_name.max'            => 'Nama pelanggan maksimal 150 karakter.',
            'customer_phone.max'           => 'Nomor telepon pelanggan maksimal 30 karakter.',
            'paid_amount.numeric'          => 'Nominal bayar harus berupa angka.',
            'paid_amount.min'              => 'Nominal bayar tidak boleh kurang dari 0.',
            'notes.max'                    => 'Catatan maksimal 500 karakter.',
            'items.required'               => 'Minimal harus ada 1 produk dalam keranjang transaksi.',
            'items.min'                    => 'Minimal harus ada 1 produk dalam keranjang transaksi.',
            'items.*.product_id.required'  => 'Produk pada baris item wajib dipilih.',
            'items.*.product_id.distinct'  => 'Produk yang sama tidak boleh dipilih dua kali dalam satu transaksi (gabungkan jumlahnya).',
            'items.*.product_id.exists'    => 'Produk yang dipilih tidak valid untuk toko Anda.',
            'items.*.quantity.required'    => 'Jumlah pembelian wajib diisi.',
            'items.*.quantity.integer'     => 'Jumlah pembelian harus berupa bilangan bulat.',
            'items.*.quantity.min'         => 'Jumlah pembelian minimal 1.',
        ]);

        $transaction = DB::transaction(function () use ($validated, $tenantId) {
            $now = now();
            $totalAmount = 0;
            $preparedItems = [];

            // 1. Kunci setiap produk, cek ketersediaan stok, dan hitung subtotal
            foreach ($validated['items'] as $index => $itemInput) {
                $product = Product::forTenant($tenantId)
                    ->lockForUpdate()
                    ->findOrFail($itemInput['product_id']);

                $qty = (int) $itemInput['quantity'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => "Stok {$product->name} tidak mencukupi (tersedia: {$product->stock} {$product->unit}, diminta: {$qty} {$product->unit}).",
                    ]);
                }

                $unitPrice = (float) $product->selling_price;
                $purchasePrice = (float) $product->purchase_price;
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'product'        => $product,
                    'quantity'       => $qty,
                    'unit_price'     => $unitPrice,
                    'purchase_price' => $purchasePrice,
                    'subtotal'       => $subtotal,
                ];
            }

            // 2. Validasi nominal pembayaran sesuai metode (Tunai vs Utang/Kasbon)
            $paymentMethod = $validated['payment_method'];
            $paidAmount = (float) ($validated['paid_amount'] ?? 0);

            if ($paymentMethod === Transaction::METHOD_CASH) {
                if ($paidAmount < $totalAmount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal bayar tunai (Rp ' . number_format($paidAmount, 0, ',', '.') . ') kurang dari total belanja (Rp ' . number_format($totalAmount, 0, ',', '.') . ').',
                    ]);
                }
                $changeAmount = $paidAmount - $totalAmount;
            } else {
                $paidAmount = 0;
                $changeAmount = 0;
            }

            // 3. Simpan header transaksi
            $transaction = Transaction::create([
                'tenant_id'        => $tenantId,
                'user_id'          => auth()->id(),
                'invoice_number'   => Transaction::generateInvoiceNumber($tenantId, $now),
                'transaction_date' => $now,
                'payment_method'   => $paymentMethod,
                'customer_name'    => $validated['customer_name'] ?? null,
                'customer_phone'   => $validated['customer_phone'] ?? null,
                'total_amount'     => $totalAmount,
                'paid_amount'      => $paidAmount,
                'change_amount'    => $changeAmount,
                'notes'            => $validated['notes'] ?? null,
            ]);

            // 4. Simpan rincian item, kurangi stok produk, dan tulis buku besar mutasi keluar
            foreach ($preparedItems as $itemData) {
                /** @var Product $product */
                $product = $itemData['product'];
                $qty = $itemData['quantity'];

                $transaction->items()->create([
                    'product_id'     => $product->id,
                    'quantity'       => $qty,
                    'unit_price'     => $itemData['unit_price'],
                    'purchase_price' => $itemData['purchase_price'],
                    'subtotal'       => $itemData['subtotal'],
                ]);

                $stockBefore = $product->stock;
                $stockAfter = $stockBefore - $qty;

                $product->stock = $stockAfter;
                $product->save();

                StockMutation::create([
                    'tenant_id'       => $tenantId,
                    'product_id'      => $product->id,
                    'user_id'         => auth()->id(),
                    'type'            => StockMutation::TYPE_OUT,
                    'quantity_change' => -$qty,
                    'stock_before'    => $stockBefore,
                    'stock_after'     => $stockAfter,
                    'reference_type'  => 'transaction',
                    'reference_id'    => $transaction->id,
                    'reason'          => 'Transaksi Penjualan',
                    'notes'           => 'Nota ' . $transaction->invoice_number . ($transaction->customer_name ? ' — Pelanggan: ' . $transaction->customer_name : ''),
                ]);
            }

            // 5. Jika metode pembayaran adalah Utang / Kasbon, otomatis buat catatan piutang (STR-005)
            if ($paymentMethod === Transaction::METHOD_DEBT) {
                Debt::create([
                    'tenant_id'      => $tenantId,
                    'transaction_id' => $transaction->id,
                    'user_id'        => auth()->id(),
                    'customer_name'  => $transaction->customer_name,
                    'customer_phone' => $transaction->customer_phone,
                    'total_debt'     => $totalAmount,
                    'paid_amount'    => 0,
                    'remaining_debt' => $totalAmount,
                    'status'         => Debt::STATUS_UNPAID,
                    'due_date'       => null,
                    'notes'          => $validated['notes'] ?? ('Kasbon dari nota ' . $transaction->invoice_number),
                ]);
            }

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->invoice_number} berhasil disimpan dan stok produk telah diperbarui.");
    }

    /**
     * Menampilkan detail nota/struk transaksi penjualan.
     */
    public function show(Transaction $transaction): View
    {
        $this->authorizeTenant($transaction);

        $transaction->load(['items.product', 'user', 'tenant', 'debt']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Memastikan transaksi benar-benar milik toko yang sedang login.
     */
    private function authorizeTenant(Transaction $transaction): void
    {
        abort_if(
            $transaction->tenant_id !== auth()->user()->tenant_id,
            403,
            'Anda tidak memiliki izin untuk mengakses transaksi ini.'
        );
    }
}