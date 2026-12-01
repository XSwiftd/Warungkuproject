<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik toko aktif beserta fitur pencarian dan filter kategori.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $products = Product::forTenant($tenantId)
            ->with('category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    /**
     * Menampilkan form tambah produk baru.
     */
    public function create(): View
    {
        $tenantId = auth()->user()->tenant_id;

        $categories = Category::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan data produk baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'name'           => ['required', 'string', 'max:150'],
            'unit'           => ['required', 'string', 'max:50'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'min_stock'      => ['required', 'integer', 'min:0'],
            'lead_time'      => ['nullable', 'integer', 'min:1', 'max:365'],
        ], [
            'category_id.required'    => 'Kategori produk wajib dipilih.',
            'category_id.exists'      => 'Kategori yang dipilih tidak valid untuk toko Anda.',
            'name.required'           => 'Nama produk wajib diisi.',
            'name.max'                => 'Nama produk maksimal 150 karakter.',
            'unit.required'           => 'Satuan barang wajib diisi (contoh: pcs, kg, dus).',
            'unit.max'                => 'Satuan barang maksimal 50 karakter.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric'  => 'Harga beli harus berupa angka.',
            'purchase_price.min'      => 'Harga beli tidak boleh kurang dari 0.',
            'selling_price.required'  => 'Harga jual wajib diisi.',
            'selling_price.numeric'   => 'Harga jual harus berupa angka.',
            'selling_price.min'       => 'Harga jual tidak boleh kurang dari 0.',
            'stock.required'          => 'Jumlah stok awal wajib diisi.',
            'stock.integer'           => 'Jumlah stok awal harus berupa bilangan bulat.',
            'stock.min'               => 'Jumlah stok awal tidak boleh kurang dari 0.',
            'min_stock.required'      => 'Stok minimum wajib diisi.',
            'min_stock.integer'       => 'Stok minimum harus berupa bilangan bulat.',
            'min_stock.min'           => 'Stok minimum tidak boleh kurang dari 0.',
            'lead_time.integer'       => 'Lead time harus berupa bilangan bulat (dalam hari).',
            'lead_time.min'           => 'Lead time minimal 1 hari.',
            'lead_time.max'           => 'Lead time maksimal 365 hari.',
        ]);

        Product::create([
            'tenant_id'      => $tenantId,
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'unit'           => $validated['unit'],
            'purchase_price' => $validated['purchase_price'],
            'selling_price'  => $validated['selling_price'],
            'stock'          => $validated['stock'],
            'min_stock'      => $validated['min_stock'],
            'lead_time'      => $validated['lead_time'] ?? null,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman detail produk.
     */
    public function show(Product $product): View
    {
        $this->authorizeTenant($product);
        $product->load('category');

        return view('products.show', compact('product'));
    }

    /**
     * Menampilkan form ubah data produk.
     */
    public function edit(Product $product): View
    {
        $this->authorizeTenant($product);

        $tenantId = auth()->user()->tenant_id;

        $categories = Category::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui informasi produk yang dipilih.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeTenant($product);

        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'name'           => ['required', 'string', 'max:150'],
            'unit'           => ['required', 'string', 'max:50'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0'],
            'min_stock'      => ['required', 'integer', 'min:0'],
            'lead_time'      => ['nullable', 'integer', 'min:1', 'max:365'],
        ], [
            'category_id.required'    => 'Kategori produk wajib dipilih.',
            'category_id.exists'      => 'Kategori yang dipilih tidak valid untuk toko Anda.',
            'name.required'           => 'Nama produk wajib diisi.',
            'name.max'                => 'Nama produk maksimal 150 karakter.',
            'unit.required'           => 'Satuan barang wajib diisi (contoh: pcs, kg, dus).',
            'unit.max'                => 'Satuan barang maksimal 50 karakter.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric'  => 'Harga beli harus berupa angka.',
            'purchase_price.min'      => 'Harga beli tidak boleh kurang dari 0.',
            'selling_price.required'  => 'Harga jual wajib diisi.',
            'selling_price.numeric'   => 'Harga jual harus berupa angka.',
            'selling_price.min'       => 'Harga jual tidak boleh kurang dari 0.',
            'min_stock.required'      => 'Stok minimum wajib diisi.',
            'min_stock.integer'       => 'Stok minimum harus berupa bilangan bulat.',
            'min_stock.min'           => 'Stok minimum tidak boleh kurang dari 0.',
            'lead_time.integer'       => 'Lead time harus berupa bilangan bulat (dalam hari).',
            'lead_time.min'           => 'Lead time minimal 1 hari.',
            'lead_time.max'           => 'Lead time maksimal 365 hari.',
        ]);

        $product->update([
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'unit'           => $validated['unit'],
            'purchase_price' => $validated['purchase_price'],
            'selling_price'  => $validated['selling_price'],
            'min_stock'      => $validated['min_stock'],
            'lead_time'      => $validated['lead_time'] ?? null,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dengan validasi stok dan keterkaitan riwayat data.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeTenant($product);

        if ($product->stock > 0) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena masih memiliki stok aktif. Pastikan stok bernilai 0 terlebih dahulu.');
        }

        try {
            $product->delete();
        } catch (QueryException $e) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat barang masuk atau transaksi.');
        }

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Memastikan produk benar-benar milik toko yang sedang login.
     */
    private function authorizeTenant(Product $product): void
    {
        abort_if(
            $product->tenant_id !== auth()->user()->tenant_id,
            403,
            'Anda tidak memiliki izin untuk mengakses data produk ini.'
        );
    }
}