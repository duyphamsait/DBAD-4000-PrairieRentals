<?php

namespace App\Services;

final class AdminPricingInsights
{
    /** Recommendations use recorded completed rentals only; estimates are not revenue. */
    public function recommend(array $records, array $vehicles): array
    {
        $rates = [];
        foreach ($vehicles as $vehicle) $rates[$vehicle['category']] ??= (float) ($vehicle['rate'] ?? 0);
        $groups = [];
        foreach ($records as $record) {
            if (($record['workflow_state'] ?? '') !== 'completed') continue;
            $category = $record['category'] ?? null;
            if ($category && isset($rates[$category]) && $rates[$category] > 0) $groups[$category][] = $record;
        }
        $results = [];
        foreach ($groups as $category => $history) {
            if (count($history) < 3) continue;
            $recent = count(array_filter($history, fn ($r) => !empty($r['return_date']) && $r['return_date'] >= now()->subDays(90)->toDateString()));
            $adjustment = $recent >= 3 ? 0.05 : -0.03;
            $results[] = ['category' => $category, 'current' => $rates[$category], 'suggested' => round($rates[$category] * (1 + $adjustment), 2), 'percent' => (int) round($adjustment * 100), 'period' => 'Next 30 days', 'reason' => $recent >= 3 ? 'At least three completed rentals were recorded in the last 90 days.' : 'At least three completed rentals exist, with fewer than three in the last 90 days.'];
        }
        return $results;
    }
}
