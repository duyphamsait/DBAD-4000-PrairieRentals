<?php

namespace App\Services;

final class OfficeNavigation
{
    public function items(string $current): array
    {
        $links = [
            ['Overview', 'office.dashboard', 'layout-dashboard'],
            ['Reservations', 'office.reservations.index', 'calendar-days'],
            ['Inspection reviews', 'office.inspections.index', 'clipboard-list'],
            ['Fleet', 'office.fleet.index', 'car-front'],
            ['Customers', 'office.customers.index', 'user-round'],
            ['Rental history', 'office.history', 'clock-3'],
            ['Billing', 'office.billing.index', 'receipt'],
            ['Activity', 'office.activity', 'clock-3'],
        ];

        return array_map(fn (array $link) => [
            'label' => $link[0], 'url' => route($link[1]), 'current' => $current === $link[1], 'icon' => $link[2],
        ], $links);
    }
}
