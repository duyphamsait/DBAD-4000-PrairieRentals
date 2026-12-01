<?php
namespace App\Http\Controllers;

use App\Services\AdminDemoStore;
use App\Services\OfficeNavigation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class StaffAccountController extends Controller
{
    private function context(Request $request, AdminDemoStore $store): array
    {
        $role = $request->routeIs('office.*') ? 'office' : 'yard';
        $email = (string) $request->session()->get('demo_staff.email');
        $account = $store->account($email);
        abort_unless($account && $account['active'] && $account['role'] === $role.'_staff', 403);
        return [$role, $email, $account];
    }

    public function show(Request $request, AdminDemoStore $store, OfficeNavigation $office)
    {
        [$role, , $account] = $this->context($request, $store);
        $mode = $request->routeIs('*.password') ? 'password' : ($request->routeIs('*.profile.edit') ? 'edit' : 'view');
        $navigation = $role === 'office' ? $office->items('') : array_map(fn ($item) => ['label'=>$item[0], 'url'=>route('yard.'.$item[1]), 'icon'=>$item[2], 'current'=>false], [
            ['Overview','dashboard','circle-check'], ['Return queue','queue','calendar-days'], ['Detailing','detailing','sparkles'], ['Reinspection','reinspection','rotate-ccw'], ['Fleet','fleet','car-front'],
        ]);
        unset($account['password_hash']);
        return view('staff.account', compact('role','account','mode','navigation'));
    }

    public function update(Request $request, AdminDemoStore $store)
    {
        [$role, $email, $account] = $this->context($request, $store);
        $data = $request->validate(['name'=>['required','string','max:120'], 'phone'=>['nullable','string','max:40']]);
        $store->put('account', $email, array_replace($account, $data));
        return redirect()->route($role.'.profile')->with('staff_saved','Profile updated successfully.');
    }

    public function password(Request $request, AdminDemoStore $store)
    {
        [$role, $email, $account] = $this->context($request, $store);
        $data = $request->validate(['current_password'=>['required','string','max:200'], 'password'=>['required','string','min:8','max:72','confirmed','different:current_password', function ($attribute,$value,$fail) { if (strlen($value)>72) $fail('The password must not exceed 72 bytes.'); }]]);
        if (!Hash::check($data['current_password'], $account['password_hash'])) {
            throw ValidationException::withMessages(['current_password'=>'The current password is incorrect.']);
        }
        $account['password_hash'] = Hash::make($data['password']);
        $store->put('account', $email, $account);
        $request->session()->regenerate(true);
        return redirect()->route($role.'.profile')->with('staff_saved','Password updated successfully.');
    }
}
