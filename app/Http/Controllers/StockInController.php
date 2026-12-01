<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockMutation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockInController extends Controller
{
    /**
     * Menampilkan riwayat pencatatan barang masuk milik toko aktif.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');
        $productId = $request->input('product_id');

        $stockIns = StockIn::forTenant($tenantId)
            ->with(['product', 'user'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('supplier', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($productId, function ($query, $productId) {
                $query->where('product_id', $productId);
            })
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $products = Product::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('stock-ins.index', compact('stockIns', 'products', 'search', 'productId'));
    }

    /**
     * Menampilkan formulir pencatatan barang masuk baru.
     */
    public function create(): View
    {
        $tenantId = auth()->user()->tenant_id;

        $products = Product::forTenant($tenantId)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('stock-ins.create', compact('products'));
    }

    /**
     * Menyimpan barang masuk baru, memperbarui stok produk, dan mencatat mutasi stok.
     */
    public function store(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'quantity'              => ['required', 'integer', 'min:1'],
            'purchase_price'        => ['required', 'numeric', 'min:0'],
            'entry_date'            => ['required', 'date'],
            'supplier'              => ['nullable', 'string', 'max:150'],
            'notes'                 => ['nullable', 'string', 'max:500'],
            'update_purchase_price' => ['nullable', 'boolean'],
        ], [
            'product_id.required'     => 'Produk wajib dipilih.',
            'product_id.exists'       => 'Produk yang dipilih tidak valid untuk toko Anda.',
            'quantity.required'       => 'Jumlah barang masuk wajib diisi.',
            'quantity.integer'        => 'Jumlah barang masuk harus berupa bilangan bulat.',
            'quantity.min'            => 'Jumlah barang masuk minimal 1.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric'  => 'Harga beli harus berupa angka.',
            'purchase_price.min'      => 'Harga beli tidak boleh kurang dari 0.',
            'entry_date.required'     => 'Tanggal masuk wajib diisi.',
            'entry_date.date'         => 'Format tanggal masuk tidak valid.',
            'supplier.max'            => 'Sumber pembelian maksimal 150 karakter.',
            'notes.max'               => 'Catatan maksimal 500 karakter.',
        ]);

        $shouldUpdatePrice = $request->boolean('update_purchase_price');

        DB::transaction(function () use ($validated, $tenantId, $shouldUpdatePrice) {
            // Kunci baris produk selama transaksi berlangsung agar stok selalu konsisten
            $product = Product::forTenant($tenantId)
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $validated['quantity'];

            $stockIn = StockIn::create([
                'tenant_id'      => $tenantId,
                'product_id'     => $product->id,
                'user_id'        => auth()->id(),
                'quantity'       => $validated['quantity'],
                'purchase_price' => $validated['purchase_price'],
                'entry_date'     => $validated['entry_date'],
                'supplier'       => $validated['supplier'] ?? null,
                'notes'          => $validated['notes'] ?? null,
            ]);

            $product->stock = $stockAfter;
            if ($shouldUpdatePrice) {
                $product->purchase_price = $validated['purchase_price'];
            }
            $product->save();

            $mutationNote = $validated['supplier']
                ? 'Sumber: ' . $validated['supplier'] . (!empty($validated['notes']) ? ' — ' . $validated['notes'] : '')
                : ($validated['notes'] ?? null);

            StockMutation::create([
                'tenant_id'       => $tenantId,
                'product_id'      => $product->id,
                'user_id'         => auth()->id(),
                'type'            => StockMutation::TYPE_IN,
                'quantity_change' => $validated['quantity'],
                'stock_before'    => $stockBefore,
                'stock_after'     => $stockAfter,
                'reference_type'  => 'stock_in',
                'reference_id'    => $stockIn->id,
                'reason'          => 'Barang Masuk',
                'notes'           => $mutationNote,
            ]);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Barang masuk berhasil dicatat dan stok produk telah diperbarui.');
    }

    /**
     * Menampilkan formulir koreksi pencatatan barang masuk.
     */
    public function edit(StockIn $stockIn): View
    {
        $this->authorizeTenant($stockIn);
        $stockIn->load('product');

        return view('stock-ins.edit', compact('stockIn'));
    }

    /**
     * Memperbarui catatan barang masuk sekaligus menyesuaikan selisih stok dan mencatat mutasi koreksi.
     */
    public function update(Request $request, StockIn $stockIn): RedirectResponse
    {
        $this->authorizeTenant($stockIn);

        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'quantity'       => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'entry_date'     => ['required', 'date'],
            'supplier'       => ['nullable', 'string', 'max:150'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.required'       => 'Jumlah barang masuk wajib diisi.',
            'quantity.integer'        => 'Jumlah barang masuk harus berupa bilangan bulat.',
            'quantity.min'            => 'Jumlah barang masuk minimal 1.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric'  => 'Harga beli harus berupa angka.',
            'purchase_price.min'      => 'Harga beli tidak boleh kurang dari 0.',
            'entry_date.required'     => 'Tanggal masuk wajib diisi.',
            'entry_date.date'         => 'Format tanggal masuk tidak valid.',
            'supplier.max'            => 'Sumber pembelian maksimal 150 karakter.',
            'notes.max'               => 'Catatan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($validated, $stockIn, $tenantId) {
            $product = Product::forTenant($tenantId)
                ->lockForUpdate()
                ->findOrFail($stockIn->product_id);

            $oldQuantity = $stockIn->quantity;
            $newQuantity = (int) $validated['quantity'];
            $difference = $newQuantity - $oldQuantity;

            if (($product->stock + $difference) < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Koreksi gagal karena stok saat ini ({$product->stock} {$product->unit}) tidak mencukupi untuk pengurangan sebanyak " . abs($difference) . " {$product->unit}.",
                ]);
            }

            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $difference;

            $stockIn->update([
                'quantity'       => $newQuantity,
                'purchase_price' => $validated['purchase_price'],
                'entry_date'     => $validated['entry_date'],
                'supplier'       => $validated['supplier'] ?? null,
                'notes'          => $validated['notes'] ?? null,
            ]);

            // Catat mutasi koreksi hanya apabila jumlah barang benar-benar berubah
            if ($difference !== 0) {
                $product->stock = $stockAfter;
                $product->save();

                $defaultNote = "Koreksi jumlah barang masuk dari {$oldQuantity} menjadi {$newQuantity} {$product->unit}.";

                StockMutation::create([
                    'tenant_id'       => $tenantId,
                    'product_id'      => $product->id,
                    'user_id'         => auth()->id(),
                    'type'            => StockMutation::TYPE_CORRECTION,
                    'quantity_change' => $difference,
                    'stock_before'    => $stockBefore,
                    'stock_after'     => $stockAfter,
                    'reference_type'  => 'stock_in',
                    'reference_id'    => $stockIn->id,
                    'reason'          => 'Koreksi Barang Masuk',
                    'notes'           => !empty($validated['notes']) ? "{$defaultNote} ({$validated['notes']})" : $defaultNote,
                ]);
            }
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Koreksi data barang masuk berhasil disimpan.');
    }

    /**
     * Menampilkan formulir penyesuaian stok (barang rusak, hilang, kedaluwarsa, atau selisih opname).
     */
    public function createAdjustment(): View
    {
        $tenantId = auth()->user()->tenant_id;

        $products = Product::forTenant($tenantId)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('stock-ins.adjustment', compact('products'));
    }

    /**
     * Memproses penyesuaian stok dan mencatatnya pada riwayat mutasi stok.
     */
    public function storeAdjustment(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'direction' => ['required', Rule::in(['decrease', 'increase'])],
            'quantity'  => ['required', 'integer', 'min:1'],
            'reason'    => ['required', 'string', 'max:100'],
            'notes'     => ['nullable', 'string', 'max:500'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists'   => 'Produk yang dipilih tidak valid untuk toko Anda.',
            'direction.required'  => 'Jenis penyesuaian wajib dipilih.',
            'direction.in'        => 'Jenis penyesuaian tidak valid.',
            'quantity.required'   => 'Jumlah penyesuaian wajib diisi.',
            'quantity.integer'    => 'Jumlah penyesuaian harus berupa bilangan bulat.',
            'quantity.min'        => 'Jumlah penyesuaian minimal 1.',
            'reason.required'     => 'Alasan penyesuaian wajib dipilih atau diisi.',
            'reason.max'          => 'Alasan penyesuaian maksimal 100 karakter.',
            'notes.max'           => 'Catatan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($validated, $tenantId) {
            $product = Product::forTenant($tenantId)
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            $quantityChange = $validated['direction'] === 'decrease'
                ? -$validated['quantity']
                : (int) $validated['quantity'];

            if (($product->stock + $quantityChange) < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok saat ini ({$product->stock} {$product->unit}) tidak mencukupi untuk dikurangi sebanyak {$validated['quantity']} {$product->unit}.",
                ]);
            }

            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $quantityChange;

            $product->stock = $stockAfter;
            $product->save();

            StockMutation::create([
                'tenant_id'       => $tenantId,
                'product_id'      => $product->id,
                'user_id'         => auth()->id(),
                'type'            => StockMutation::TYPE_ADJUSTMENT,
                'quantity_change' => $quantityChange,
                'stock_before'    => $stockBefore,
                'stock_after'     => $stockAfter,
                'reference_type'  => 'manual_adjustment',
                'reference_id'    => null,
                'reason'          => $validated['reason'],
                'notes'           => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('stock-ins.mutations')
            ->with('success', 'Penyesuaian stok berhasil disimpan dan dicatat dalam riwayat mutasi.');
    }

    /**
     * Menampilkan seluruh riwayat mutasi stok milik toko aktif.
     */
    public function mutations(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $productId = $request->input('product_id');
        $type = $request->input('type');

        $mutations = StockMutation::forTenant($tenantId)
            ->with(['product', 'user'])
            ->when($productId, function ($query, $productId) {
                $query->where('product_id', $productId);
            })
            ->when($type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $products = Product::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('stock-ins.mutations', compact('mutations', 'products', 'productId', 'type'));
    }

    /**
     * Memastikan catatan barang masuk benar-benar milik toko yang sedang login.
     */
    private function authorizeTenant(StockIn $stockIn): void
    {
        abort_if(
            $stockIn->tenant_id !== auth()->user()->tenant_id,
            403,
            'Anda tidak memiliki izin untuk mengakses data barang masuk ini.'
        );
    }
}