<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\RestockRecommendationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestockController extends Controller
{
    public function __construct(
        private readonly RestockRecommendationService $restockService
    ) {}

    /**
     * Menampilkan halaman analisis rekomendasi restock produk.
     */
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;

        $days = (int) $request->input('days', 14);
        if (! in_array($days, [7, 14, 30], true)) {
            $days = 14;
        }

        $categoryId = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $priority = $request->input('priority');
        $search = $request->input('search');

        // Hitung ringkasan keseluruhan (tanpa filter prioritas/pencarian) untuk kartu statistik
        $allRecommendations = $this->restockService->getRecommendations($tenantId, $days);
        $criticalCount = $allRecommendations->where('priority', 'critical')->count();
        $highCount = $allRecommendations->where('priority', 'high')->count();
        $totalEstimatedBudget = (float) $allRecommendations->sum('estimated_cost');

        // Data terfilter untuk tabel utama
        $recommendations = $this->restockService->getRecommendations(
            $tenantId,
            $days,
            $categoryId,
            $priority ?: null,
            $search ?: null
        );

        $categories = Category::forTenant($tenantId)->orderBy('name')->get();

        return view('restock.index', compact(
            'recommendations',
            'categories',
            'days',
            'categoryId',
            'priority',
            'search',
            'criticalCount',
            'highCount',
            'totalEstimatedBudget'
        ));
    }
}