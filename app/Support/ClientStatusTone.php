<?php
namespace App\Support;

final class ClientStatusTone
{
    public static function resolve(string $status, string $fallback = 'neutral'): string
    {
        return match (strtolower(trim($status))) {
            'pending', 'pending confirmation', 'due soon', 'inspection', 'inspection in progress', 'under review', 'return under office review' => 'warning',
            'confirmed', 'reserved', 'active', 'completed', 'picked up' => 'success',
            'received', 'upcoming' => 'info',
            'overdue', 'failed' => 'error',
            'cancelled', 'canceled', 'unknown', 'status unavailable' => 'neutral',
            default => in_array($fallback, ['neutral','success','warning','error','info'], true) ? $fallback : 'neutral',
        };
    }
}
