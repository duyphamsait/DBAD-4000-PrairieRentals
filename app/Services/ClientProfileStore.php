<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;

final class ClientProfileStore
{
    public function demo(): bool { return config('app.data_mode') === 'demo'; }
    private function email(): string { $email = mb_strtolower((string) session('demo_client.email')); abort_unless($this->demo() && $email !== '', 403); return $email; }
    private function table() {
        $this->email();
        app(DemoWorkflowStore::class)->ensureReady();
        if (!Schema::connection('demo')->hasTable('demo_client_profiles')) {
            Schema::connection('demo')->create('demo_client_profiles', function(Blueprint $t) { $t->string('email')->primary(); $t->string('name')->nullable(); $t->string('phone')->nullable(); $t->string('address')->nullable(); $t->string('payment_preference')->nullable(); });
        }
        return DB::connection('demo')->table('demo_client_profiles');
    }
    public function current(): array {
        if ($this->demo()) {
            $email = $this->email(); $row = $this->table()->where('email',$email)->first();
            return ['demo'=>true,'email'=>$email,'name'=>$row?->name ?: session('demo_client.label','Customer'),'phone'=>$row?->phone,'address'=>$row?->address,'payment_preference'=>$row?->payment_preference];
        }
        $account = Auth::user(); abort_unless($account && $account->customer_id,403);
        $row = DB::connection('pgsql')->table('customer')->where('customerid',$account->customer_id)->first(['email','phone','address']);
        return ['demo'=>false,'email'=>$account->login_email,'name'=>null,'phone'=>$row?->phone,'address'=>$row?->address,'payment_preference'=>null];
    }
    public function update(array $values): void { $email = $this->email(); $this->table()->updateOrInsert(['email'=>$email],$values); }
}
