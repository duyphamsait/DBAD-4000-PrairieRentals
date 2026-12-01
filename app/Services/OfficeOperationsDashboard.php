<?php

namespace App\Services;

use App\Services\ClientRentalLifecycle;
use Illuminate\Support\Carbon;

final class OfficeOperationsDashboard
{
    private const STATES = ['ready', 'rented', 'preparing', 'maintenance', 'unverified'];

    public function build(DemoWorkflowStore $store, FleetCatalog $catalog, VehicleImageCatalog $images): array
    {
        $today = Carbon::today(config('app.timezone'))->toDateString();
        $records = $store->officeRecords();
        $reservations = array_values(array_filter($records, fn (array $record) => $record['record_type'] === 'reservation' && ! in_array(strtolower((string) $record['booking_status']), ['cancelled', 'canceled', 'completed'], true)));
        $riskReasons = $this->riskReasons($reservations, $today);
        $reservationRows = [];

        foreach ($reservations as $record) {
            [$section, $group, $label, $tone] = ClientRentalLifecycle::classify([
                ...$record,
                'status' => $record['booking_status'] ?: $record['workflow_state'],
            ], $today);
            $views = [];
            if ($record['pickup_date'] === $today) $views[] = 'today';
            if ($record['pickup_date'] && $record['pickup_date'] > $today) $views[] = 'upcoming';
            if ($group === 'active' || ($record['booking_status'] === 'Active' && in_array($today, [$record['pickup_date'], $record['return_date']], true))) $views[] = 'active';
            if (isset($riskReasons[$record['reference']])) $views[] = 'risk';
            $vehicle = $images->find($record['vehicle_id'], $record['vehicle'], $record['category']);
            $reservationRows[] = [
                ...$record,
                'status_label' => $label,
                'status_tone' => $tone,
                'views' => $views,
                'risk_reason' => $riskReasons[$record['reference']] ?? null,
                'image' => $vehicle['path'] ?? null,
                'image_alt' => $vehicle['alt'] ?? 'Vehicle image unavailable',
                'time_label' => 'Pickup time not recorded in this demo record',
            ];
        }

        $fleet = $this->fleetAvailability($catalog->vehicles(), $records, $today);
        $atRisk = array_values(array_filter($reservationRows, fn (array $record) => $record['risk_reason'] !== null));
        $officeQueue = array_values(array_filter($records, fn (array $record) => $record['record_type'] === 'return' && $record['workflow_state'] === 'sent_to_office'));
        $attentionRefs = array_unique([
            ...array_column($atRisk, 'reference'),
            ...array_column($officeQueue, 'reference'),
        ]);
        $alerts = [];

        foreach ($atRisk as $record) {
            $alerts[] = ['type' => 'risk', 'reference' => $record['reference'], 'title' => 'Reservation needs review', 'description' => $record['risk_reason'], 'target' => 'office-reservation-'.$record['reference'], 'action' => 'Review reservation'];
        }
        foreach ($officeQueue as $record) {
            $alerts[] = ['type' => 'handoff', 'reference' => $record['reference'], 'title' => 'Inspection report sent to Office', 'description' => $record['vehicle'].' · '.$record['return_location'], 'target' => 'office-handoff-'.$record['reference'], 'action' => 'Review handoff details'];
        }
        if ($fleet['counts']['unverified'] > 0) {
            $alerts[] = ['type' => 'data', 'reference' => null, 'title' => 'Fleet readiness data is incomplete', 'description' => $fleet['counts']['unverified'].' of '.$fleet['total'].' demo vehicles do not have a confirmed availability or maintenance state.', 'target' => 'fleet-availability', 'action' => 'Review fleet data'];
        }

        return [
            'records' => $records,
            'reservations' => $reservationRows,
            'alerts' => $alerts,
            'office_queue' => $officeQueue,
            'today' => $today,
            'counts' => [
                'today' => count(array_filter($reservationRows, fn (array $r) => in_array('today', $r['views'], true))),
                'upcoming' => count(array_filter($reservationRows, fn (array $r) => in_array('upcoming', $r['views'], true))),
                'active' => count(array_filter($reservationRows, fn (array $r) => in_array('active', $r['views'], true))),
                'at_risk' => count($atRisk),
                'available' => $fleet['counts']['ready'],
                'needs_attention' => count($attentionRefs),
            ],
            'fleet' => $fleet,
            'suggested_reference' => $reservationRows[0]['reference'] ?? null,
            'suggested_branch' => $catalog->locations()[0]['name'] ?? null,
        ];
    }

    private function riskReasons(array $reservations, string $today): array
    {
        $reasons = [];
        $windowEnd = Carbon::parse($today)->addDays(2)->toDateString();
        foreach ($reservations as $reservation) {
            if ($reservation['booking_status'] === 'Pending' && $reservation['pickup_date'] && $reservation['pickup_date'] <= $windowEnd) {
                $reasons[$reservation['reference']] = 'Booking confirmation is still pending within two days of pickup.';
            }
            if (empty($reservation['vehicle_id']) && in_array($reservation['booking_status'], ['Confirmed', 'Active'], true) && $reservation['pickup_date'] && $reservation['pickup_date'] <= $windowEnd) {
                $reasons[$reservation['reference']] = 'No vehicle assignment is recorded for the approaching pickup.';
            }
        }

        for ($i = 0; $i < count($reservations); $i++) {
            for ($j = $i + 1; $j < count($reservations); $j++) {
                $a = $reservations[$i];
                $b = $reservations[$j];
                if (empty($a['vehicle_id']) || $a['vehicle_id'] !== $b['vehicle_id'] || empty($a['pickup_date']) || empty($b['pickup_date']) || empty($a['return_date']) || empty($b['return_date'])) continue;
                if ($a['pickup_date'] < $b['return_date'] && $a['return_date'] > $b['pickup_date']) {
                    $reasons[$a['reference']] = 'The assigned vehicle overlaps reservation '.$b['reference'].'.';
                    $reasons[$b['reference']] = 'The assigned vehicle overlaps reservation '.$a['reference'].'.';
                }
            }
        }

        return $reasons;
    }

    private function fleetAvailability(array $vehicles, array $records, string $today): array
    {
        $counts = array_fill_keys(self::STATES, 0);
        $rows = [];
        foreach ($vehicles as $vehicle) {
            $related = array_values(array_filter($records, fn (array $record) => (string) ($record['vehicle_id'] ?? '') === (string) $vehicle['id']));
            $state = null;
            foreach ($related as $record) {
                $explicit = $record['workflow_data']['fleet_status'] ?? null;
                if (is_string($explicit) && in_array(strtolower($explicit), self::STATES, true)) {
                    $state = strtolower($explicit);
                    break;
                }
                if (($record['workflow_data']['readiness_confirmed'] ?? false) === true) {
                    $state = 'ready';
                    break;
                }
            }
            if ($state === null) {
                foreach ($related as $record) {
                    if ($record['record_type'] === 'reservation' && $record['booking_status'] === 'Active' && $record['pickup_date'] <= $today && $record['return_date'] >= $today) {
                        $state = 'rented';
                        break;
                    }
                    if (($record['workflow_data']['detailing']['status'] ?? null) === 'In progress') $state = 'preparing';
                }
            }
            $state ??= 'unverified';
            $counts[$state]++;
            $rows[] = [...$vehicle, 'fleet_state' => $state];
        }

        return ['counts' => $counts, 'rows' => $rows, 'total' => count($rows)];
    }
}
