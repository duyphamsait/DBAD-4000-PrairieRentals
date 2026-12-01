<?php

namespace App\Services;

final class AdminNavigation
{
    public function items(string $current): array
    {
        $links = [
            ['Overview','admin.dashboard','layout-dashboard'], ['Accounts','admin.accounts.index','user-round'],
            ['Vehicles','admin.vehicles.index','car-front'], ['Categories','admin.categories.index','car-front'],
            ['Locations','admin.locations.index','map-pin'], ['Pricing','admin.pricing.index','receipt'],
            ['Reports','admin.reports','layout-dashboard'], ['Parts & Inventory','admin.inventory','circle-help'],
            ['Settings','admin.settings','info'],
        ];
        return array_map(fn ($link) => ['label'=>$link[0], 'url'=>route($link[1]), 'current'=>$current===$link[1], 'icon'=>$link[2]], $links);
    }
}
