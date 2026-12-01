<?php
namespace App\Services;

final class ClientRentalLifecycle
{
    public static function classify(array $item, string $today): array
    {
        $status = strtolower(trim((string) ($item['status'] ?? '')));
        $state = $item['workflow_state'] ?? '';
        if (in_array($status, ['cancelled','canceled'], true)) return ['history','cancelled','Cancelled','neutral'];
        if ($state === 'completed' || $status === 'completed') return ['history','completed','Completed','success'];
        if (in_array($state, ['sent_to_office','damage_review','reinspection_required','reinspection_in_progress','reinspection_completed'], true) || $status === 'return under office review') return ['returns','review','Under review','warning'];
        if (in_array($state, ['inspection','submitting'], true) || $status === 'inspection') return ['returns','inspection','Inspection','warning'];
        if ($state === 'return_due' || $status === 'received') return ['returns','received','Received','info'];
        if (in_array($status, ['active','in progress','overdue','picked up'], true)) {
            $end = $item['return_date'] ?? '';
            if ($status === 'overdue' || ($end && $end < $today)) return ['active','overdue','Overdue','error'];
            if ($end && $end <= date('Y-m-d', strtotime($today.' +2 days'))) return ['active','due','Due soon','warning'];
            return ['active','active','Active','success'];
        }
        if ($status === 'pending') return ['reservations','pending','Pending','warning'];
        if (in_array($status, ['confirmed','reserved'], true)) return ['reservations','confirmed','Confirmed','success'];
        return ['reservations','other', ($item['status'] ?? '') ?: 'Status unavailable','neutral'];
    }
}
