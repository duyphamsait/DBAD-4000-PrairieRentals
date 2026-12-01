<?php
namespace App\Services;

class PricingSimulationService
{
    public function calculate(float $base, string $demand, int $utilization, string $season): array
    {
        $d = match ($demand) { 'high' => 8, 'low' => -8, default => 0 };
        $u = $utilization >= 80 ? 5 : ($utilization < 40 ? -5 : 0);
        $s = match ($season) { 'holiday' => 10, 'offpeak' => -5, default => 0 };
        return ['demand' => $d, 'utilization' => $u, 'season' => $s, 'percent' => $d+$u+$s, 'rate' => round($base*(1+($d+$u+$s)/100), 2)];
    }
}
