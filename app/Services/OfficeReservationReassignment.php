<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

final class OfficeReservationReassignment
{
    public function __construct(private DemoWorkflowStore $store, private FleetCatalog $catalog, private OfficeVehicleEligibility $eligibility) {}

    public function candidates(array $reservation): array
    {
        return $this->eligibility->candidates($reservation, $this->catalog->vehicles(), $this->store->officeRecords());
    }

    public function confirm(string $reference, ?string $expectedVehicleId, string $replacementId, string $operationId, string $reason, string $source, string $staffEmail): array
    {
        return $this->store->updateReservation($reference, function (array $record) use ($reference, $expectedVehicleId, $replacementId, $operationId, $reason, $source, $staffEmail): array {
            $existing = $record['workflow_data']['reassignment'] ?? [];
            if (($existing['operation_id'] ?? null) === $operationId) return [];
            if ($record['vehicle_id'] !== $expectedVehicleId) throw new ConflictHttpException('The reservation assignment changed. Review the latest details before confirming.');
            if (! in_array($record['booking_status'], ['Pending', 'Confirmed', 'Active'], true)) throw new ConflictHttpException('This reservation is no longer eligible for reassignment.');

            $candidate = collect($this->candidates($record))->firstWhere('id', (int) $replacementId);
            if (! $candidate || ! $candidate['eligible']) throw new ConflictHttpException('The replacement vehicle no longer meets the category, branch, availability and readiness checks.');

            $at = now();
            $undoUntil = $at->copy()->addSeconds(30)->toIso8601String();
            $undoToken = $this->undoToken($reference, $operationId, $undoUntil);
            $entry = [
                'operation_id' => $operationId,
                'undo_token_hash' => hash('sha256', $undoToken),
                'undo_until' => $undoUntil,
                'status' => 'applied',
                'from_vehicle_id' => $record['vehicle_id'],
                'from_vehicle' => $record['vehicle'] ?: 'Unassigned',
                'to_vehicle_id' => (string) $candidate['id'],
                'to_vehicle' => $candidate['name'],
                'reason' => $reason,
                'source' => in_array($source, ['manual', 'assistant'], true) ? $source : 'manual',
                'readiness_source' => $candidate['readiness_source'],
                'actor' => $staffEmail,
                'at' => $at->toIso8601String(),
            ];
            $data = $record['workflow_data'];
            $data['reassignment'] = $entry;
            $data['reassignment_history'] ??= [];
            $data['reassignment_history'][] = $entry;
            $data['events'] ??= [];
            $data['events'][] = ['state' => 'reassigned', 'label' => 'Vehicle reassigned to '.$candidate['name'], 'by' => $staffEmail, 'at' => $entry['at']];

            return ['vehicle_id' => (string) $candidate['id'], 'vehicle' => $candidate['name'], 'category' => $candidate['category'], 'license_plate' => $candidate['license_plate'], 'workflow_data' => $data];
        });
    }

    public function undo(string $reference, string $operationId, string $undoToken, string $staffEmail): array
    {
        return $this->store->updateReservation($reference, function (array $record) use ($operationId, $undoToken, $staffEmail): array {
            $entry = $record['workflow_data']['reassignment'] ?? [];
            if (($entry['operation_id'] ?? null) !== $operationId) throw new ConflictHttpException('Undo is no longer available for this reservation.');
            if (($entry['status'] ?? null) === 'undone') return [];
            if (($entry['status'] ?? null) !== 'applied' || ! hash_equals((string) ($entry['undo_token_hash'] ?? ''), hash('sha256', $undoToken))) throw new ConflictHttpException('Undo is no longer available for this reservation.');
            if (now()->greaterThan(Carbon::parse($entry['undo_until'] ?? '2000-01-01'))) throw new ConflictHttpException('The 30-second undo period has expired.');
            if ((string) $record['vehicle_id'] !== (string) ($entry['to_vehicle_id'] ?? '')) throw new ConflictHttpException('The reservation changed after reassignment. Refresh before undoing.');

            $fromId = $entry['from_vehicle_id'] ?? null;
            $fromVehicle = null;
            if ($fromId !== null) {
                $fromVehicle = collect($this->candidates($record))->firstWhere('id', (int) $fromId);
                if (! $fromVehicle || ! $fromVehicle['eligible']) throw new ConflictHttpException('The original vehicle is no longer confirmed safe and available. Undo was not applied.');
            }

            $at = now()->toIso8601String();
            $entry['status'] = 'undone';
            $entry['undone_at'] = $at;
            $entry['undone_by'] = $staffEmail;
            $data = $record['workflow_data'];
            $data['reassignment'] = $entry;
            $history = $data['reassignment_history'] ?? [];
            foreach ($history as &$past) if (($past['operation_id'] ?? null) === $entry['operation_id']) $past = $entry;
            unset($past);
            $data['reassignment_history'] = $history;
            $data['events'] ??= [];
            $data['events'][] = ['state' => 'reassignment_undone', 'label' => 'Vehicle reassignment undone', 'by' => $staffEmail, 'at' => $at];

            return ['vehicle_id' => $fromVehicle ? (string) $fromVehicle['id'] : null, 'vehicle' => $fromVehicle['name'] ?? '', 'category' => $fromVehicle['category'] ?? $record['category'], 'license_plate' => $fromVehicle['license_plate'] ?? null, 'workflow_data' => $data];
        });
    }

    public function undoTokenFor(array $record): ?string
    {
        $entry = $record['workflow_data']['reassignment'] ?? [];
        if (($entry['status'] ?? null) !== 'applied' || empty($entry['operation_id']) || empty($entry['undo_until'])) return null;
        try { if (now()->greaterThan(Carbon::parse($entry['undo_until']))) return null; }
        catch (\Throwable) { return null; }
        $token = $this->undoToken($record['reference'], $entry['operation_id'], $entry['undo_until']);
        return hash_equals((string) ($entry['undo_token_hash'] ?? ''), hash('sha256', $token)) ? $token : null;
    }

    private function undoToken(string $reference, string $operationId, string $undoUntil): string
    {
        return hash_hmac('sha256', $reference.'|'.$operationId.'|'.$undoUntil, (string) config('app.key'));
    }
}
