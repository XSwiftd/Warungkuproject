<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowStockController extends Controller
{
    /**
     * Menampilkan daftar produk dengan stok habis dan menipis milik toko aktif.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        // Ringkasan kondisi stok seluruh toko (tidak terpengaruh filter tabel)
        $outOfStockCount = Product::forTenant($tenantId)->outOfStock()->count();
        $warningStockCount = Product::forTenant($tenantId)->warningStock()->count();
        $totalLowStockCount = $outOfStockCount + $warningStockCount;

        $products = Product::forTenant($tenantId)
            ->lowStock()
            ->with('category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($status === 'out', function ($query) {
                $query->outOfStock();
            })
            ->when($status === 'warning', function ($query) {
                $query->warningStock();
            })
            // Prioritaskan produk stok habis (0) di paling atas, lalu selisih kekurangan terbesar
            ->orderByRaw('CASE WHEN stock = 0 THEN 0 ELSE 1 END ASC')
            ->orderByRaw('(CAST(min_stock AS SIGNED) - CAST(stock AS SIGNED)) DESC')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::forTenant($tenantId)
            ->orderBy('name')
            ->get();

        return view('low-stock.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status',
            'outOfStockCount',
            'warningStockCount',
            'totalLowStockCount'
        ));
    }
}