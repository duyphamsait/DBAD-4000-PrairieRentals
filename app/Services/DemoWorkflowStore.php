<?php

namespace App\Services;

use Closure;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Throwable;

final class DemoWorkflowStore
{
    private bool $ready = false;

    public function ensureReady(): void
    {
        if (config('app.data_mode') !== 'demo') {
            throw new LogicException('The shared demo workflow store is disabled outside demo mode.');
        }
        $path = (string) config('database.connections.demo.database');
        if ($path !== '' && $path !== ':memory:') {
            File::ensureDirectoryExists(dirname($path));
            if (! File::exists($path)) file_put_contents($path, '');
        }

        if (! Schema::connection('demo')->hasTable('demo_workflow_records')) {
            Schema::connection('demo')->create('demo_workflow_records', function (Blueprint $table): void {
                $table->bigIncrements('id');
                $table->string('reference')->unique();
                $table->string('record_type')->default('return')->index();
                $table->string('client_email')->index();
                $table->string('vehicle_id')->nullable();
                $table->string('vehicle');
                $table->string('category')->nullable();
                $table->string('license_plate')->nullable();
                $table->date('pickup_date')->nullable();
                $table->date('return_date')->nullable()->index();
                $table->string('pickup_location')->nullable();
                $table->string('return_location')->nullable();
                $table->string('booking_status')->nullable();
                $table->string('return_status')->nullable();
                $table->string('workflow_state')->default('reserved')->index();
                $table->decimal('daily_rate', 10, 2)->nullable();
                $table->decimal('estimate', 12, 2)->nullable();
                $table->unsignedInteger('days')->nullable();
                $table->longText('workflow_data')->nullable();
                $table->timestamps();
                $table->index(['client_email', 'return_date']);
                $table->index(['record_type', 'workflow_state']);
            });
        }

        $connection = DB::connection('demo');
        if ($this->ready) {
            return;
        }
        foreach ($this->fixtures() as $fixture) {
            $connection->table('demo_workflow_records')->insertOrIgnore($fixture);
        }
        $this->ready = true;
    }

    /** @return array<int, array<string, mixed>> */
    public function clientReservations(string $email): array
    {
        $this->ensureReady();
        $this->promoteDueBookings();

        return DB::connection('demo')->table('demo_workflow_records')
            ->where('client_email', mb_strtolower($email))
            ->orderByDesc('pickup_date')->orderByDesc('id')->get()
            ->map(fn ($row) => $this->clientRecord((array) $row))->all();
    }

    /** @return array<int, array<string, mixed>> */
    public function yardRecords(): array
    {
        $this->ensureReady();
        $this->promoteDueBookings();

        return DB::connection('demo')->table('demo_workflow_records')
            ->where('record_type', 'return')
            ->orderBy('return_date')->orderBy('id')->get()
            ->map(fn ($row) => $this->normalize((array) $row))->all();
    }

    /** @return array<int, array<string, mixed>> */
    public function returnQueue(): array
    {
        $states = ['return_due', 'inspection', 'damage_review', 'submitting'];

        return array_values(array_filter($this->yardRecords(), fn (array $record) => in_array($record['workflow_state'], $states, true)));
    }

    /** @return array<int, array<string, mixed>> */
    public function reinspectionQueue(): array
    {
        return array_values(array_filter($this->yardRecords(), fn (array $record) => in_array($record['workflow_state'], ['reinspection_required', 'reinspection_in_progress'], true)));
    }

    /** @return array<int, array<string, mixed>> */
    public function history(): array
    {
        return array_values(array_filter($this->yardRecords(), fn (array $record) => in_array($record['workflow_state'], ['completed', 'sent_to_office', 'reinspection_completed'], true) && str_starts_with($record['reference'], 'PR-DEMO-') || in_array($record['workflow_state'], ['completed', 'sent_to_office', 'reinspection_completed'], true) && $record['reference'] === 'PR-YARD-1003'));
    }

    /** Role-neutral shared-store reader for the later Office portal. */
    public function officeQueue(): array
    {
        return array_values(array_filter($this->yardRecords(), fn (array $record) => $record['workflow_state'] === 'sent_to_office'));
    }

    /** Read-only dashboard snapshot across the shared demo workspace. */
    public function officeRecords(): array
    {
        $this->ensureReady();

        return DB::connection('demo')->table('demo_workflow_records')
            ->orderBy('pickup_date')->orderBy('reference')->get()
            ->map(fn ($row) => $this->normalize((array) $row))->all();
    }

    public function find(string $reference): ?array
    {
        $this->ensureReady();
        $row = DB::connection('demo')->table('demo_workflow_records')->where('reference', $reference)->first();

        return $row ? $this->normalize((array) $row) : null;
    }

    /** Atomically update a reservation using a caller-supplied, freshly validated column delta. */
    public function updateReservation(string $reference, Closure $mutator): array
    {
        $this->ensureReady();

        return DB::connection('demo')->transaction(function () use ($reference, $mutator): array {
            $row = DB::connection('demo')->table('demo_workflow_records')->where('reference', $reference)->lockForUpdate()->first();
            if (! $row) throw new InvalidWorkflowTransition('The reservation could not be found.');
            $record = $this->normalize((array) $row);
            if ($record['record_type'] !== 'reservation') throw new InvalidWorkflowTransition('Only a reservation can be reassigned.');

            $delta = $mutator($record);
            if (! is_array($delta) || $delta === []) return $record;
            $allowed = ['vehicle_id', 'vehicle', 'category', 'license_plate', 'workflow_data'];
            $changes = array_intersect_key($delta, array_flip($allowed));
            if ($changes === []) return $record;
            $changes['updated_at'] = now();
            $updated = DB::connection('demo')->table('demo_workflow_records')
                ->where('id', $record['id'])->where('updated_at', $row->updated_at)->update($changes);
            if ($updated !== 1) throw new \Symfony\Component\HttpKernel\Exception\ConflictHttpException('The reservation changed. Refresh and review it again.');

            return $this->find($reference) ?? throw new LogicException('The reservation could not be reloaded after update.');
        });
    }

    /** @return array<int, array<string, mixed>> */
    public function forVehicle(string $vehicleId): array
    {
        $this->ensureReady();

        return DB::connection('demo')->table('demo_workflow_records')
            ->where('vehicle_id', $vehicleId)->orderByDesc('return_date')->get()
            ->map(fn ($row) => $this->normalize((array) $row))->all();
    }

    /** @param array<string, mixed> $selection
     *  @param array<string, mixed> $vehicle
     */
    public function createBooking(string $email, array $selection, array $vehicle, string $pickupLocation, string $returnLocation): array
    {
        $this->ensureReady();

        return DB::connection('demo')->transaction(function () use ($email, $selection, $vehicle, $pickupLocation, $returnLocation): array {
            $id = DB::connection('demo')->table('demo_workflow_records')->insertGetId([
                'reference' => 'pending-'.bin2hex(random_bytes(8)),
                'record_type' => 'reservation',
                'client_email' => mb_strtolower($email),
                'vehicle_id' => (string) $vehicle['id'],
                'vehicle' => $vehicle['name'],
                'category' => $vehicle['category'],
                'license_plate' => null,
                'pickup_date' => $selection['pickup_date'],
                'return_date' => $selection['return_date'],
                'pickup_location' => $pickupLocation,
                'return_location' => $returnLocation,
                'booking_status' => 'Pending',
                'return_status' => null,
                'workflow_state' => 'reserved',
                'daily_rate' => $vehicle['rate'],
                'estimate' => $vehicle['rate'] === null ? null : round($vehicle['rate'] * $selection['days'], 2),
                'days' => $selection['days'],
                'workflow_data' => json_encode(['events' => []], JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $number = DB::connection('demo')->table('demo_workflow_records')->where('record_type', 'reservation')->where('reference', 'like', 'PR-DEMO-%')->count() + 1;
            $reference = 'PR-DEMO-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            DB::connection('demo')->table('demo_workflow_records')->where('id', $id)->update([
                'reference' => $reference,
                'updated_at' => now(),
            ]);

            return $this->find($reference) ?? throw new LogicException('The demo reservation could not be loaded after creation.');
        });
    }

    /** @param array<string, mixed> $inspection */
    public function recordInspection(string $reference, array $inspection, string $staffEmail, bool $allowDemoEdit = false): array
    {
        return $this->mutate($reference, function (array &$record) use ($inspection, $staffEmail, $allowDemoEdit): void {
            if ($record['record_type'] !== 'return' || ! (($record['return_status'] === 'Received' && $record['workflow_state'] === 'return_due') || ($allowDemoEdit && config('app.data_mode') === 'demo' && $record['return_status'] === 'Inspection' && $record['workflow_state'] === 'inspection'))) {
                throw new InvalidWorkflowTransition('This return is not ready for a new inspection.');
            }

            $record['return_status'] = 'Inspection';
            $record['workflow_state'] = 'inspection';
            $record['workflow_data'] = array_replace($record['workflow_data'], $inspection, ['inspected_by' => $staffEmail]);
            $this->event($record, 'inspection', 'Inspection recorded', $staffEmail);
        });
    }

    public function confirmInspection(string $reference, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($staffEmail): void {
            if ($record['workflow_state'] === 'submitting' && in_array($record['workflow_data']['submission_destination'] ?? null,['completed','office'],true)) return;
            if ($record['return_status'] !== 'Inspection' || $record['workflow_state'] !== 'inspection') {
                throw new InvalidWorkflowTransition('Only a saved inspection can be confirmed.');
            }

            $hasDamage = count($record['workflow_data']['damages'] ?? []) > 0;
            $record['workflow_state'] = $hasDamage ? 'damage_review' : 'submitting';
            $record['workflow_data']['submission_destination'] = $hasDamage ? null : 'completed';
            $this->event($record, $record['workflow_state'], 'Inspection confirmed', $staffEmail);
        });
    }

    public function sendToOffice(string $reference, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($staffEmail): void {
            if (in_array($record['workflow_state'],['submitting','sent_to_office'],true) && ($record['workflow_data']['submission_destination'] ?? null) === 'office') return;
            if ($record['return_status'] !== 'Inspection' || $record['workflow_state'] !== 'damage_review' || empty($record['workflow_data']['damages'])) {
                throw new InvalidWorkflowTransition('Only a confirmed damaged return can be sent to the Office queue.');
            }

            $record['workflow_state'] = 'submitting';
            $record['workflow_data']['submission_destination'] = 'office';
            $this->event($record, 'submitting', 'Damage review sent for Office assessment', $staffEmail);
        });
    }

    public function completeSubmission(string $reference, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($staffEmail): void {
            if (in_array($record['workflow_state'],['completed','sent_to_office'],true)) return;
            if ($record['workflow_state'] !== 'submitting') {
                throw new InvalidWorkflowTransition('Only a submitting return can be finalized.');
            }

            if (($record['workflow_data']['submission_destination'] ?? null) === 'office') {
                $record['workflow_state'] = 'sent_to_office';
                $this->event($record, 'sent_to_office', 'Return sent to Office', $staffEmail);
            } else {
                $record['workflow_state'] = 'completed';
                $record['return_status'] = 'Completed';
                $this->event($record, 'completed', 'Clean return completed', $staffEmail);
            }
        });
    }

    public function startReinspection(string $reference, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($staffEmail): void {
            if ($record['workflow_state'] !== 'reinspection_required' || ($record['workflow_data']['reinspection_status'] ?? null) !== 'Requested') {
                throw new InvalidWorkflowTransition('There is no requested reinspection to start.');
            }

            $record['workflow_state'] = 'reinspection_in_progress';
            $record['workflow_data']['reinspection_status'] = 'InProgress';
            $record['workflow_data']['reinspection_started_by'] = $staffEmail;
            $this->event($record, 'reinspection_in_progress', 'Reinspection started', $staffEmail);
        });
    }

    /** @param array<string, mixed> $result */
    public function submitReinspection(string $reference, array $result, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($result, $staffEmail): void {
            if ($record['workflow_state'] === 'reinspection_completed' && ($record['workflow_data']['reinspection_status'] ?? null) === 'Submitted') return;
            if ($record['workflow_state'] !== 'reinspection_in_progress' || ($record['workflow_data']['reinspection_status'] ?? null) !== 'InProgress') {
                throw new InvalidWorkflowTransition('Start the requested reinspection before submitting results.');
            }

            $record['workflow_state'] = 'reinspection_completed';
            $record['workflow_data']['reinspection_status'] = 'Submitted';
            $record['workflow_data']['reinspection_result'] = [...$result, 'submitted_by' => $staffEmail, 'submitted_at' => now()->toIso8601String()];
            $this->event($record, 'reinspection_completed', 'Reinspection results submitted', $staffEmail);
        });
    }

    /** Office review actions preserve the Yard return contract and never assess customer charges. */
    public function officeReviewAction(string $reference, string $action, string $reason, string $staffEmail): array
    {
        return $this->mutate($reference, function (array &$record) use ($action, $reason, $staffEmail): void {
            if ($record['record_type'] !== 'return') throw new InvalidWorkflowTransition('Only a return can be reviewed.');
            if ($action === 'reinspection') {
                if (! in_array($record['workflow_state'], ['sent_to_office', 'reinspection_completed'], true)) throw new InvalidWorkflowTransition('This return is not ready for an Office reinspection request.');
                $record['workflow_data']['reinspection_history'] ??= [];
                $record['workflow_data']['reinspection_history'][] = [
                    'reason' => $reason, 'requested_by' => $staffEmail, 'requested_at' => now()->toIso8601String(),
                    'prior_result' => $record['workflow_data']['reinspection_result'] ?? null,
                ];
                $record['workflow_data']['reinspection_reason'] = $reason;
                $record['workflow_data']['reinspection_requested_by'] = $staffEmail;
                $record['workflow_data']['reinspection_status'] = 'Requested';
                $record['workflow_state'] = 'reinspection_required';
                $this->event($record, 'reinspection_required', 'Office requested a reinspection', $staffEmail);
                return;
            }
            if ($action === 'complete') {
                if (! in_array($record['workflow_state'], ['sent_to_office', 'reinspection_completed'], true) || $record['return_status'] !== 'Inspection') throw new InvalidWorkflowTransition('Only a return under Office review with any submitted reinspection completed can be completed.');
                $record['workflow_state'] = 'completed';
                $record['return_status'] = 'Completed';
                $record['workflow_data']['office_review'] = [
                    'decision' => 'completed_without_charge_assessment', 'note' => $reason,
                    'reviewed_by' => $staffEmail, 'reviewed_at' => now()->toIso8601String(),
                ];
                $this->event($record, 'completed', 'Office review completed without a charge assessment', $staffEmail);
                return;
            }
            throw new InvalidWorkflowTransition('This Office review action is not supported.');
        });
    }

    public function reset(): void
    {
        $this->ready = false;
        DB::purge('demo');
        $this->ensureReady();
        app(InspectionDraftStore::class)->reset();
        DB::connection('demo')->table('demo_workflow_records')->delete();
        app(DemoEvidenceStorage::class)->reset();
        foreach ($this->fixtures() as $fixture) {
            DB::connection('demo')->table('demo_workflow_records')->insert($fixture);
        }
    }

    /** @param array<string, mixed> $record */
    private function event(array &$record, string $state, string $label, string $staffEmail): void
    {
        $record['workflow_data']['events'] ??= [];
        $record['workflow_data']['events'][] = [
            'state' => $state,
            'label' => $label,
            'by' => $staffEmail,
            'at' => now()->toIso8601String(),
        ];
    }

    /** @param Closure(array<string, mixed>&): void $callback */
    private function mutate(string $reference, Closure $callback): array
    {
        $this->ensureReady();

        return DB::connection('demo')->transaction(function () use ($reference, $callback): array {
            $row = DB::connection('demo')->table('demo_workflow_records')->where('reference', $reference)->first();
            if (! $row) {
                throw new InvalidWorkflowTransition('The requested return record was not found.');
            }

            $record = $this->normalize((array) $row);
            $callback($record);
            DB::connection('demo')->table('demo_workflow_records')->where('id', $record['id'])->update([
                'return_status' => $record['return_status'],
                'workflow_state' => $record['workflow_state'],
                'workflow_data' => json_encode($record['workflow_data'], JSON_THROW_ON_ERROR),
                'updated_at' => now(),
            ]);

            return $this->find($reference) ?? throw new LogicException('The workflow record disappeared during update.');
        });
    }

    private function promoteDueBookings(): void
    {
        DB::connection('demo')->table('demo_workflow_records')
            ->where('record_type', 'reservation')
            ->whereDate('return_date', '<=', now()->toDateString())
            ->update([
                'record_type' => 'return',
                'return_status' => 'Received',
                'workflow_state' => 'return_due',
                'workflow_data' => json_encode(['events' => [['state' => 'return_due', 'label' => 'Trip is ready for vehicle return', 'by' => 'system', 'at' => now()->toIso8601String()]], 'checklist' => [], 'damages' => [], 'photos' => []], JSON_THROW_ON_ERROR),
                'updated_at' => now(),
            ]);
    }

    /** @param array<string, mixed> $row
     *  @return array<string, mixed>
     */
    private function normalize(array $row): array
    {
        try {
            $workflow = is_array($row['workflow_data'] ?? null) ? $row['workflow_data'] : json_decode((string) ($row['workflow_data'] ?? '{}'), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            $workflow = [];
        }

        return [...$row, 'workflow_data' => is_array($workflow) ? $workflow : []];
    }

    /** @param array<string, mixed> $row
     *  @return array<string, mixed>
     */
    private function clientRecord(array $row): array
    {
        $record = $this->normalize($row);
        $status = $record['record_type'] === 'reservation' ? ($record['booking_status'] ?: 'Pending') : ($record['workflow_state'] === 'sent_to_office' ? 'Return under Office review' : ($record['return_status'] ?: $record['workflow_state']));

        return [
            'reference' => $record['reference'],
            'vehicle' => $record['vehicle'],
            'vehicle_id' => $record['vehicle_id'],
            'category' => $record['category'],
            'pickup_date' => $record['pickup_date'],
            'return_date' => $record['return_date'],
            'pickup_location' => $record['pickup_location'],
            'return_location' => $record['return_location'],
            'status' => $status,
            'estimate' => $record['estimate'] !== null ? (float) $record['estimate'] : null,
            'daily_rate' => $record['daily_rate'] !== null ? (float) $record['daily_rate'] : null,
            'days' => $record['days'],
            'license_plate' => $record['license_plate'],
            'workflow_state' => $record['workflow_state'],
            'workflow_data' => $record['workflow_data'],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function fixtures(): array
    {
        $client = mb_strtolower(config('app.demo_client.email'));
        $today = now()->toDateString();
        $base = [
            'client_email' => $client,
            'record_type' => 'return',
            'booking_status' => 'Confirmed',
            'return_status' => 'Received',
            'workflow_state' => 'return_due',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        return [
            [...$base, 'id' => -2001, 'reference' => 'PR-OFFICE-TODAY-2001', 'record_type' => 'reservation', 'client_email' => 'ava.martin@demo.prairierentals.test', 'vehicle_id' => '5', 'vehicle' => 'Honda Odyssey', 'category' => 'Minivan', 'license_plate' => 'DEMO-AB-21', 'pickup_date' => $today, 'return_date' => now()->addDays(4)->toDateString(), 'pickup_location' => 'Banff Town Centre', 'return_location' => 'Banff Town Centre', 'booking_status' => 'Confirmed', 'return_status' => null, 'workflow_state' => 'reserved', 'daily_rate' => 104, 'estimate' => 416, 'days' => 4, 'workflow_data' => json_encode(['readiness_confirmed' => true, 'events' => [['state' => 'reserved', 'label' => 'Reservation confirmed', 'by' => 'demo', 'at' => now()->subDay()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -2004, 'reference' => 'PR-OFFICE-TODAY-2004', 'record_type' => 'reservation', 'client_email' => 'noah.singh@demo.prairierentals.test', 'vehicle_id' => '6', 'vehicle' => 'Toyota Corolla', 'category' => 'Compact Sedan', 'license_plate' => 'DEMO-AB-24', 'pickup_date' => $today, 'return_date' => now()->addDay()->toDateString(), 'pickup_location' => 'Edmonton South', 'return_location' => 'Edmonton South', 'booking_status' => 'Confirmed', 'return_status' => null, 'workflow_state' => 'reserved', 'daily_rate' => 64, 'estimate' => 64, 'days' => 1, 'workflow_data' => json_encode(['events' => [['state' => 'reserved', 'label' => 'Reservation confirmed', 'by' => 'demo', 'at' => now()->subDay()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -2005, 'reference' => 'PR-OFFICE-TODAY-2005', 'record_type' => 'reservation', 'client_email' => 'olivia.brown@demo.prairierentals.test', 'vehicle_id' => '1', 'vehicle' => 'Toyota RAV4 Hybrid', 'category' => 'Hybrid SUV', 'license_plate' => null, 'pickup_date' => $today, 'return_date' => now()->addDays(3)->toDateString(), 'pickup_location' => 'Calgary International Airport', 'return_location' => 'Calgary International Airport', 'booking_status' => 'Pending', 'return_status' => null, 'workflow_state' => 'reserved', 'daily_rate' => 89, 'estimate' => 267, 'days' => 3, 'workflow_data' => json_encode(['events' => [['state' => 'reserved', 'label' => 'Reservation requested', 'by' => 'demo', 'at' => now()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -2006, 'reference' => 'PR-OFFICE-TODAY-2006', 'record_type' => 'reservation', 'client_email' => 'ethan.wilson@demo.prairierentals.test', 'vehicle_id' => '3', 'vehicle' => 'Ford F-150 XLT', 'category' => 'Pickup Truck', 'license_plate' => 'DEMO-AB-26', 'pickup_date' => $today, 'return_date' => now()->addDays(2)->toDateString(), 'pickup_location' => 'Edmonton South', 'return_location' => 'Edmonton South', 'booking_status' => 'Confirmed', 'return_status' => null, 'workflow_state' => 'reserved', 'daily_rate' => 109, 'estimate' => 218, 'days' => 2, 'workflow_data' => json_encode(['events' => [['state' => 'reserved', 'label' => 'Reservation confirmed', 'by' => 'demo', 'at' => now()->subDay()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -2002, 'reference' => 'PR-OFFICE-RISK-2002', 'record_type' => 'reservation', 'client_email' => 'liam.chen@demo.prairierentals.test', 'vehicle_id' => '6', 'vehicle' => 'Toyota Corolla', 'category' => 'Compact Sedan', 'license_plate' => 'DEMO-AB-22', 'pickup_date' => now()->addDay()->toDateString(), 'return_date' => now()->addDays(3)->toDateString(), 'pickup_location' => 'Edmonton South', 'return_location' => 'Edmonton South', 'booking_status' => 'Pending', 'return_status' => null, 'workflow_state' => 'reserved', 'daily_rate' => 64, 'estimate' => 128, 'days' => 2, 'workflow_data' => json_encode(['events' => [['state' => 'reserved', 'label' => 'Reservation requested', 'by' => 'demo', 'at' => now()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -2003, 'reference' => 'PR-OFFICE-HANDOFF-2003', 'client_email' => 'mia.tremblay@demo.prairierentals.test', 'vehicle_id' => '4', 'vehicle' => 'Hyundai IONIQ 5', 'category' => 'Electric Crossover', 'license_plate' => 'DEMO-BC-23', 'pickup_date' => now()->subDays(5)->toDateString(), 'return_date' => now()->subDay()->toDateString(), 'pickup_location' => 'Vancouver Downtown', 'return_location' => 'Vancouver Downtown', 'return_status' => 'Inspection', 'workflow_state' => 'sent_to_office', 'workflow_data' => json_encode(['condition' => 'damage', 'odometer' => 18470, 'fuel_level' => '75%', 'guided_areas' => [], 'damages' => [['location' => 'Passenger door', 'severity' => 'minor', 'description' => 'Small scuff recorded during return inspection.']], 'photos' => [], 'submission_destination' => 'office', 'events' => [['state' => 'sent_to_office', 'label' => 'Inspection sent to Office', 'by' => 'yard@prairierentals.test', 'at' => now()->subDay()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -1005, 'reference' => 'PR-ACTIVE-1005', 'record_type' => 'reservation', 'vehicle_id' => '2', 'vehicle' => 'Subaru Outback', 'category' => 'Mid-Size Crossover', 'license_plate' => 'DEMO-AB-05', 'pickup_date' => now()->subDay()->toDateString(), 'return_date' => now()->addDays(5)->toDateString(), 'pickup_location' => 'Calgary International Airport', 'return_location' => 'Calgary International Airport', 'booking_status' => 'Active', 'return_status' => null, 'workflow_state' => 'active', 'daily_rate' => 82, 'estimate' => 492, 'days' => 6, 'workflow_data' => json_encode(['events' => [['state' => 'active', 'label' => 'Vehicle picked up', 'by' => 'demo', 'at' => now()->subDay()->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -1001, 'reference' => 'PR-YARD-1001', 'vehicle_id' => '1', 'vehicle' => 'Toyota RAV4 Hybrid', 'category' => 'Hybrid SUV', 'license_plate' => 'DEMO-AB-01', 'pickup_date' => now()->subDays(3)->toDateString(), 'return_date' => $today, 'pickup_location' => 'Calgary International Airport', 'return_location' => 'Calgary International Airport', 'workflow_data' => json_encode(['checklist' => [], 'damages' => [], 'photos' => [], 'events' => []], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -1002, 'reference' => 'PR-YARD-1002', 'vehicle_id' => '3', 'vehicle' => 'Ford F-150 XLT', 'category' => 'Pickup Truck', 'license_plate' => 'DEMO-AB-02', 'pickup_date' => now()->subDays(4)->toDateString(), 'return_date' => $today, 'pickup_location' => 'Edmonton South', 'return_location' => 'Edmonton South', 'workflow_data' => json_encode(['checklist' => [], 'damages' => [], 'photos' => [], 'events' => []], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -1003, 'reference' => 'PR-YARD-1003', 'vehicle_id' => '2', 'vehicle' => 'Subaru Outback', 'category' => 'Mid-Size Crossover', 'license_plate' => 'DEMO-AB-03', 'pickup_date' => now()->subDays(9)->toDateString(), 'return_date' => now()->subDays(6)->toDateString(), 'return_status' => 'Completed', 'workflow_state' => 'completed', 'daily_rate' => 82, 'estimate' => 246, 'days' => 3, 'workflow_data' => json_encode(['condition' => 'clean', 'checklist' => [], 'damages' => [], 'photos' => [], 'events' => [['state' => 'completed', 'label' => 'Clean return completed', 'by' => 'yard@prairierentals.test', 'at' => now()->subDays(6)->toIso8601String()]]], JSON_THROW_ON_ERROR)],
            [...$base, 'id' => -1004, 'reference' => 'PR-YARD-1004', 'vehicle_id' => '4', 'vehicle' => 'Hyundai IONIQ 5', 'category' => 'Electric Crossover', 'license_plate' => 'DEMO-BC-04', 'pickup_date' => now()->subDays(7)->toDateString(), 'return_date' => now()->subDays(4)->toDateString(), 'return_status' => 'Inspection', 'workflow_state' => 'reinspection_required', 'workflow_data' => json_encode(['condition' => 'damage', 'checklist' => [], 'damages' => [['location' => 'Rear bumper', 'severity' => 'minor', 'description' => 'Existing demo scuff, routed for a second look.']], 'photos' => [], 'reinspection_status' => 'Requested', 'reinspection_reason' => 'Confirm the marked bumper scuff is pre-existing.', 'events' => []], JSON_THROW_ON_ERROR)],
        ];
    }
}
