<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DebtController extends Controller
{
    /**
     * Menampilkan daftar catatan utang/kasbon pelanggan milik toko aktif.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');
        $status = $request->input('status');

        // Ringkasan piutang aktif toko secara keseluruhan
        $activeQuery = Debt::forTenant($tenantId)->active();
        $totalRemainingDebt = (float) (clone $activeQuery)->sum('remaining_debt');
        $activeDebtorsCount = (clone $activeQuery)->count();
        $overdueCount = (clone $activeQuery)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->count();

        $debts = Debt::forTenant($tenantId)
            ->with(['transaction', 'user'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhereHas('transaction', function ($trxQuery) use ($search) {
                            $trxQuery->where('invoice_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE status WHEN 'unpaid' THEN 0 WHEN 'partial' THEN 1 ELSE 2 END ASC")
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('debts.index', compact(
            'debts',
            'search',
            'status',
            'totalRemainingDebt',
            'activeDebtorsCount',
            'overdueCount'
        ));
    }

    /**
     * Menampilkan formulir pencatatan utang pelanggan secara manual (di luar kasir).
     */
    public function create(): View
    {
        return view('debts.create');
    }

    /**
     * Menyimpan catatan utang pelanggan baru (input manual).
     */
    public function store(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'customer_name'  => ['required', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'total_debt'     => ['required', 'numeric', 'min:100'],
            'due_date'       => ['nullable', 'date'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_name.max'      => 'Nama pelanggan maksimal 150 karakter.',
            'customer_phone.max'     => 'Nomor telepon maksimal 30 karakter.',
            'total_debt.required'    => 'Nominal utang wajib diisi.',
            'total_debt.numeric'     => 'Nominal utang harus berupa angka.',
            'total_debt.min'         => 'Nominal utang minimal Rp 100.',
            'due_date.date'          => 'Format tanggal jatuh tempo tidak valid.',
            'notes.max'              => 'Catatan maksimal 500 karakter.',
        ]);

        $amount = (float) $validated['total_debt'];

        $debt = Debt::create([
            'tenant_id'      => $tenantId,
            'transaction_id' => null,
            'user_id'        => auth()->id(),
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'total_debt'     => $amount,
            'paid_amount'    => 0,
            'remaining_debt' => $amount,
            'status'         => Debt::STATUS_UNPAID,
            'due_date'       => $validated['due_date'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ]);

        return redirect()->route('debts.show', $debt)
            ->with('success', "Catatan utang atas nama {$debt->customer_name} berhasil ditambahkan.");
    }

    /**
     * Menampilkan detail utang pelanggan beserta riwayat pembayaran cicilan/pelunasan.
     */
    public function show(Debt $debt): View
    {
        $this->authorizeTenant($debt);

        $debt->load(['transaction.items.product', 'payments.user', 'user']);

        return view('debts.show', compact('debt'));
    }

    /**
     * Mencatat pembayaran cicilan atau pelunasan utang pelanggan.
     */
    public function storePayment(Request $request, Debt $debt): RedirectResponse
    {
        $this->authorizeTenant($debt);

        $validated = $request->validate([
            'amount'       => ['required', 'numeric', 'min:1'],
            'payment_date' => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:255'],
        ], [
            'amount.required'   => 'Nominal pembayaran wajib diisi.',
            'amount.numeric'    => 'Nominal pembayaran harus berupa angka.',
            'amount.min'        => 'Nominal pembayaran minimal Rp 1.',
            'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
            'notes.max'         => 'Catatan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($validated, $debt) {
            $lockedDebt = Debt::lockForUpdate()->findOrFail($debt->id);

            if ($lockedDebt->isPaid()) {
                throw ValidationException::withMessages([
                    'amount' => 'Catatan utang ini sudah berstatus lunas.',
                ]);
            }

            $payAmount = (float) $validated['amount'];
            $remaining = (float) $lockedDebt->remaining_debt;

            if ($payAmount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran (Rp ' . number_format($payAmount, 0, ',', '.') . ') melebihi sisa utang (Rp ' . number_format($remaining, 0, ',', '.') . ').',
                ]);
            }

            $paymentDate = ! empty($validated['payment_date'])
                ? now()->parse($validated['payment_date'])->setTimeFrom(now())
                : now();

            $lockedDebt->payments()->create([
                'user_id'      => auth()->id(),
                'payment_date' => $paymentDate,
                'amount'       => $payAmount,
                'notes'        => $validated['notes'] ?? null,
            ]);

            $newPaidAmount = (float) $lockedDebt->paid_amount + $payAmount;
            $newRemaining = max(0, (float) $lockedDebt->total_debt - $newPaidAmount);

            $lockedDebt->paid_amount = $newPaidAmount;
            $lockedDebt->remaining_debt = $newRemaining;
            $lockedDebt->status = $newRemaining <= 0
                ? Debt::STATUS_PAID
                : Debt::STATUS_PARTIAL;
            $lockedDebt->save();
        });

        $debt->refresh();
        $message = $debt->isPaid()
            ? "Pembayaran berhasil dicatat. Utang atas nama {$debt->customer_name} kini LUNAS!"
            : "Cicilan berhasil dicatat. Sisa utang {$debt->customer_name}: Rp " . number_format($debt->remaining_debt, 0, ',', '.') . '.';

        return redirect()->route('debts.show', $debt)->with('success', $message);
    }

    /**
     * Memastikan catatan utang benar-benar milik toko yang sedang login.
     */
    private function authorizeTenant(Debt $debt): void
    {
        abort_if(
            $debt->tenant_id !== auth()->user()->tenant_id,
            403,
            'Anda tidak memiliki izin untuk mengakses data utang ini.'
        );
    }
}