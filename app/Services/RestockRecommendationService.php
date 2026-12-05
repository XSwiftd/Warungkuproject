<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Support\Collection;

class RestockRecommendationService
{
    /**
     * Menghasilkan daftar rekomendasi kulakan produk untuk toko tertentu
     * berdasarkan laju penjualan historis, stok saat ini, min_stock, dan lead_time.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getRecommendations(
        int $tenantId,
        int $lookbackDays = 14,
        ?int $categoryId = null,
        ?string $priorityFilter = null,
        ?string $search = null
    ): Collection {
        $lookbackDays = max(1, $lookbackDays);
        $sinceDate = now()->subDays($lookbackDays)->startOfDay();

        // 1. Hitung total unit terjual per produk dalam periode analisis
        $salesByProduct = TransactionItem::query()
            ->selectRaw('transaction_items.product_id, SUM(transaction_items.quantity) as total_sold')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.tenant_id', $tenantId)
            ->where('transactions.transaction_date', '>=', $sinceDate)
            ->groupBy('transaction_items.product_id')
            ->pluck('total_sold', 'product_id');

        // 2. Ambil seluruh produk milik toko aktif
        $products = Product::forTenant($tenantId)
            ->with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->get();

        $recommendations = collect();

        foreach ($products as $product) {
            $totalSold = (int) ($salesByProduct[$product->id] ?? 0);
            $avgDailySales = round($totalSold / $lookbackDays, 2);
            $leadTime = max(1, (int) ($product->lead_time ?? 1));

            // Estimasi sisa hari sebelum stok habis berdasarkan kecepatan jual harian
            $daysUntilEmpty = $avgDailySales > 0
                ? round($product->stock / $avgDailySales, 1)
                : null;

            // Target stok ideal: kebutuhan selama lead_time + buffer 7 hari, minimal setara min_stock + buffer
            $salesBasedTarget = (int) ceil($avgDailySales * ($leadTime + 7));
            $minimumBasedTarget = (int) $product->min_stock + (int) ceil($avgDailySales * $leadTime);
            $targetStock = max($salesBasedTarget, $minimumBasedTarget);

            // Tentukan apakah produk perlu direkomendasikan untuk restock
            $isOutOfStock = $product->stock <= 0;
            $isBelowMinStock = $product->stock <= $product->min_stock;
            $isRunningOutSoon = $daysUntilEmpty !== null && $daysUntilEmpty <= ($leadTime + 5);

            if (! $isOutOfStock && ! $isBelowMinStock && ! $isRunningOutSoon) {
                continue;
            }

            $recommendedQty = max(1, $targetStock - $product->stock);
            $estimatedCost = $recommendedQty * (float) $product->purchase_price;

            // Tentukan tingkat urgensi/prioritas
            if ($isOutOfStock || ($daysUntilEmpty !== null && $daysUntilEmpty <= $leadTime)) {
                $priority = 'critical';
                $priorityRank = 1;
                $priorityLabel = 'Segera Kulakan';
            } elseif ($isBelowMinStock || ($daysUntilEmpty !== null && $daysUntilEmpty <= ($leadTime + 3))) {
                $priority = 'high';
                $priorityRank = 2;
                $priorityLabel = 'Prioritas Tinggi';
            } else {
                $priority = 'medium';
                $priorityRank = 3;
                $priorityLabel = 'Perlu Dijadwalkan';
            }

            if ($priorityFilter && $priority !== $priorityFilter) {
                continue;
            }

            $recommendations->push([
                'product'          => $product,
                'total_sold'       => $totalSold,
                'avg_daily_sales'  => $avgDailySales,
                'days_until_empty' => $daysUntilEmpty,
                'lead_time'        => $leadTime,
                'target_stock'     => $targetStock,
                'recommended_qty'  => $recommendedQty,
                'estimated_cost'   => $estimatedCost,
                'priority'         => $priority,
                'priority_rank'    => $priorityRank,
                'priority_label'   => $priorityLabel,
            ]);
        }

        return $recommendations
            ->sortBy([
                ['priority_rank', 'asc'],
                fn ($a, $b) => ($a['days_until_empty'] ?? 9999) <=> ($b['days_until_empty'] ?? 9999),
                ['total_sold', 'desc'],
            ])
            ->values();
    }
}