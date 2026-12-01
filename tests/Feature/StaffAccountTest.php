<?php
namespace Tests\Feature;

use App\Services\AdminDemoStore;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class StaffAccountTest extends TestCase
{
    public function test_staff_can_update_only_own_profile_and_password(): void
    {
        config(['app.data_mode'=>'demo','database.connections.admin_demo.database'=>':memory:']);
        DB::purge('admin_demo');
        foreach (['yard','office'] as $role) {
            $email=config('app.demo_'.$role.'.email');
            $old=config('app.demo_'.$role.'.password');
            $other=$role==='yard'?'office':'yard';
            $this->withSession(['demo_staff'=>['email'=>$email,'role'=>$role.'_staff']]);
            $this->get('/'.$role.'/profile')->assertOk();
            $this->get('/'.$role.'/profile/edit')->assertOk();
            $this->get('/'.$role.'/password')->assertOk();
            $this->get('/'.$other.'/profile')->assertForbidden();
            $this->post('/'.$role.'/profile',['name'=>'Updated Staff','phone'=>'555-0100','role'=>'admin','email'=>'other@example.test'])->assertRedirect('/'.$role.'/profile');
            $account=app(AdminDemoStore::class)->account($email);
            $this->assertSame('Updated Staff',$account['name']);
            $this->assertSame($role.'_staff',$account['role']);
            $this->assertSame($email,$account['email']);
            $new='New-staff-password-2026';
            $this->post('/'.$role.'/password',['current_password'=>'wrong','password'=>$new,'password_confirmation'=>$new])->assertSessionHasErrors('current_password');
            $this->post('/'.$role.'/password',['current_password'=>$old,'password'=>$new,'password_confirmation'=>$new])->assertRedirect('/'.$role.'/profile');
            $this->assertNull(app(AdminDemoStore::class)->authenticate($email,$old,$role.'_staff'));
            $this->assertNotNull(app(AdminDemoStore::class)->authenticate($email,$new,$role.'_staff'));
            $this->post('/'.$role.'/logout');
            $this->post('/'.$role.'/login',['email'=>$email,'password'=>$new])->assertRedirect('/'.$role);
        }
    }
}
