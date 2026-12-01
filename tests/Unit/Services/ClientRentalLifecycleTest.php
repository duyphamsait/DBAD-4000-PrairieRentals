<?php
namespace Tests\Unit\Services;
use App\Services\ClientRentalLifecycle;
use PHPUnit\Framework\TestCase;
final class ClientRentalLifecycleTest extends TestCase
{
    public function test_lifecycle_uses_status_not_dates_alone(): void
    {
        $today = '2026-11-25';
        foreach ([
            [['status'=>'Pending','return_date'=>'2026-11-20'], 'reservations','pending'],
            [['status'=>'Confirmed','pickup_date'=>'2026-11-20'], 'reservations','confirmed'],
            [['status'=>'Active','return_date'=>'2026-11-24'], 'active','overdue'],
            [['status'=>'Active','return_date'=>'2026-11-26'], 'active','due'],
            [['status'=>'Active','return_date'=>'2026-12-01'], 'active','active'],
            [['status'=>'Received','workflow_state'=>'return_due'], 'returns','received'],
            [['status'=>'Inspection','workflow_state'=>'reinspection_completed'], 'returns','review'],
            [['status'=>'Inspection','workflow_state'=>'sent_to_office'], 'returns','review'],
            [['status'=>'Completed','workflow_state'=>'completed'], 'history','completed'],
            [['status'=>'Cancelled'], 'history','cancelled'],
        ] as [$item,$section,$group]) {
            self::assertSame([$section,$group], array_slice(ClientRentalLifecycle::classify($item,$today),0,2));
        }
    }
}
