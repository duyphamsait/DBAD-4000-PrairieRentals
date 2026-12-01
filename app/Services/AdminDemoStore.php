<?php

namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/** Isolated Admin demo edits. The shared workflow SQLite and PostgreSQL are never migrated here. */
final class AdminDemoStore
{
    private bool $ready = false;

    private function table()
    {
        abort_unless(config('app.data_mode') === 'demo', 503, 'Admin editing is unavailable in read-only database mode.');
        if (! $this->ready) {
            $path = (string) config('database.connections.admin_demo.database');
            if ($path !== ':memory:') {
                File::ensureDirectoryExists(dirname($path));
                if (! File::exists($path)) File::put($path, '');
            }
            if (! Schema::connection('admin_demo')->hasTable('admin_records')) {
                Schema::connection('admin_demo')->create('admin_records', function (Blueprint $table): void {
                    $table->string('type');
                    $table->string('key');
                    $table->longText('data');
                    $table->timestamps();
                    $table->primary(['type', 'key']);
                });
            }
            $this->ready = true;
        }
        return DB::connection('admin_demo')->table('admin_records');
    }

    public function all(string $type): array
    {
        $path = (string) config('database.connections.admin_demo.database');
        if ($path !== ':memory:' && ! File::exists($path)) return [];
        if (! Schema::connection('admin_demo')->hasTable('admin_records')) return [];
        return $this->table()->where('type', $type)->get()->mapWithKeys(
            fn ($row) => [$row->key => json_decode($row->data, true, 512, JSON_THROW_ON_ERROR)]
        )->all();
    }

    public function find(string $type, string $key): ?array
    {
        return $this->all($type)[$key] ?? null;
    }

    public function put(string $type, string $key, array $data): void
    {
        $this->table()->updateOrInsert(['type' => $type, 'key' => $key], [
            'data' => json_encode($data, JSON_THROW_ON_ERROR), 'updated_at' => now(), 'created_at' => now(),
        ]);
    }

    public function nextId(string $type, int $minimum = 1): int
    {
        $keys = array_map('intval', array_keys($this->all($type)));
        return max([$minimum - 1, ...$keys]) + 1;
    }

    /** Existing demo credentials remain valid unless an Admin override changes that account. */
    public function account(string $email): ?array
    {
        $email = mb_strtolower($email);
        if ($saved = $this->find('account', $email)) return $saved;
        foreach (['admin' => 'admin', 'office' => 'office_staff', 'yard' => 'yard_staff', 'client' => 'client'] as $config => $role) {
            $demo = config('app.demo_'.$config);
            if (mb_strtolower($demo['email']) === $email) return [
                'name' => ucfirst($config).' Demo', 'email' => $email, 'role' => $role,
                'active' => true, 'location_id' => null, 'password_hash' => Hash::make($demo['password']),
                'built_in' => true,
            ];
        }
        return null;
    }

    public function accounts(): array
    {
        $accounts = [];
        foreach (['admin', 'office', 'yard', 'client'] as $role) {
            $email = mb_strtolower(config('app.demo_'.$role.'.email'));
            $accounts[$email] = $this->account($email);
        }
        return array_replace($accounts, $this->all('account'));
    }

    public function authenticate(string $email, string $password, string $role): ?array
    {
        $account = $this->account($email);
        return $account && $account['active'] && $account['role'] === $role && Hash::check($password, $account['password_hash']) ? $account : null;
    }
}
