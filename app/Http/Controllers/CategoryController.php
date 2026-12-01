<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori milik toko yang sedang login.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');

        $categories = Category::forTenant($tenantId)
            ->withCount('products')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    /**
     * Menampilkan form tambah kategori baru.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'   => 'Nama kategori wajib diisi.',
            'name.max'        => 'Nama kategori maksimal 100 karakter.',
            'name.unique'     => 'Nama kategori sudah ada di toko Anda.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        Category::create([
            'tenant_id'   => $tenantId,
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan form ubah kategori.
     */
    public function edit(Category $category): View
    {
        $this->authorizeTenant($category);

        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui data kategori yang dipilih.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeTenant($category);

        $tenantId = auth()->user()->tenant_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where(function ($query) use ($tenantId) {
                        return $query->where('tenant_id', $tenantId);
                    })
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'   => 'Nama kategori wajib diisi.',
            'name.max'        => 'Nama kategori maksimal 100 karakter.',
            'name.unique'     => 'Nama kategori sudah digunakan oleh kategori lain di toko Anda.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        $category->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori apabila tidak sedang digunakan oleh produk.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeTenant($category);

        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Memastikan kategori benar-benar milik toko yang sedang login.
     */
    private function authorizeTenant(Category $category): void
    {
        abort_if(
            $category->tenant_id !== auth()->user()->tenant_id,
            403,
            'Anda tidak memiliki izin untuk mengakses data kategori ini.'
        );
    }
}