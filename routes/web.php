<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\OfficeReservationController;
use App\Http\Controllers\OfficeInspectionController;
use App\Http\Controllers\OfficeReadController;
use App\Http\Controllers\OfficeAssistantController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\YardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/vehicles', [PublicController::class, 'vehicles'])->name('vehicles.index');
Route::get('/vehicles/{vehicle}', [PublicController::class, 'vehicle'])->whereNumber('vehicle')->name('vehicle.show');
Route::get('/compare', [PublicController::class, 'compare'])->name('vehicles.compare');
Route::get('/locations', [PublicController::class, 'locations'])->name('locations');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/design-system', fn () => view('design-system.index', ['designTokens' => require app_path('Support/DesignTokens.php')]))->name('design-system');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:6,1')->name('login.submit');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'createDemoAccount'])->middleware('throttle:4,1')->name('register.submit');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetNotice'])->middleware('throttle:3,1')->name('password.email');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminController::class,'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class,'authenticate'])->middleware('throttle:6,1')->name('admin.login.submit');
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
    Route::post('/logout',[AdminController::class,'logout'])->name('logout');
    Route::get('/',[AdminController::class,'dashboard'])->name('dashboard');
    foreach (['accounts','vehicles','categories','locations'] as $section) {
        Route::get('/'.$section,fn (\Illuminate\Http\Request $request, \App\Services\AdminDemoStore $store, \App\Services\FleetCatalog $catalog) => app(AdminController::class)->index($request,$section,$store,$catalog))->name($section.'.index');
        Route::get('/'.$section.'/create',fn () => app(AdminController::class)->form($section))->name($section.'.create');
        Route::post('/'.$section,fn (\Illuminate\Http\Request $request, \App\Services\AdminDemoStore $store) => app(AdminController::class)->save($request,$section,null,$store))->name($section.'.store');
        Route::get('/'.$section.'/{id}/edit',fn (string $id) => app(AdminController::class)->form($section,$id))->name($section.'.edit');
        Route::put('/'.$section.'/{id}',fn (\Illuminate\Http\Request $request, string $id, \App\Services\AdminDemoStore $store) => app(AdminController::class)->save($request,$section,$id,$store))->name($section.'.update');
        Route::get('/'.$section.'/{id}',fn (string $id, \App\Services\AdminDemoStore $store) => app(AdminController::class)->detail($section,$id,$store))->name($section.'.show');
    }
    Route::get('/pricing',[AdminController::class,'pricing'])->name('pricing.index');
    Route::post('/pricing/rate',[AdminController::class,'updateRate'])->name('pricing.update');
    Route::post('/pricing/recommendation',[AdminController::class,'recommendation'])->name('pricing.recommendation');
    Route::match(['get','post'],'/reports',[\App\Http\Controllers\AdminReportController::class,'index'])->name('reports');
    Route::get('/inventory',[AdminController::class,'inventory'])->name('inventory');
    Route::get('/settings',[AdminController::class,'settings'])->name('settings');
});

Route::get('/yard/login', [YardController::class, 'login'])->name('yard.login');
Route::post('/yard/login', [YardController::class, 'authenticate'])->middleware('throttle:6,1')->name('yard.login.submit');
Route::prefix('yard')->name('yard.')->middleware('yard')->group(function (): void {
    Route::get('/profile', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\StaffAccountController::class, 'update'])->middleware('throttle:15,1')->name('profile.update');
    Route::get('/password', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('password');
    Route::post('/password', [\App\Http\Controllers\StaffAccountController::class, 'password'])->middleware('throttle:6,1')->name('password.update');
    require __DIR__.'/yard-inspection-drafts.php';
    Route::post('/logout', [YardController::class, 'logout'])->name('logout');
    Route::get('/', [YardController::class, 'dashboard'])->name('dashboard');
    Route::post('/tasks/priority', [\App\Http\Controllers\YardTaskController::class, 'apply'])->name('tasks.apply');
    Route::post('/tasks/undo', [\App\Http\Controllers\YardTaskController::class, 'undo'])->name('tasks.undo');
    Route::get('/detailing', [\App\Http\Controllers\DetailingController::class, 'index'])->name('detailing');
    Route::post('/detailing', [\App\Http\Controllers\DetailingController::class, 'apply'])->name('detailing.apply');
    Route::post('/detailing/undo', [\App\Http\Controllers\DetailingController::class, 'undo'])->name('detailing.undo');
    Route::get('/returns', [YardController::class, 'queue'])->name('queue');
    Route::get('/returns/{reference}', [YardController::class, 'show'])->name('return');
    Route::get('/returns/{reference}/submission-status', [YardController::class, 'submissionStatus'])->name('submission-status');
    Route::get('/returns/{reference}/inspection', fn (string $reference) => redirect()->route('yard.return', $reference))->name('inspection.resume');
    Route::post('/returns/{reference}/inspection', [YardController::class, 'inspect'])->middleware('throttle:yard-inspection-submit')->name('inspection');
    Route::post('/returns/{reference}/confirm', [YardController::class, 'confirm'])->name('confirm');
    Route::post('/returns/{reference}/send-to-office', [YardController::class, 'sendToOffice'])->name('send-to-office');
    Route::post('/returns/{reference}/finalize', [YardController::class, 'finalize'])->name('finalize');
    Route::get('/reinspection', [YardController::class, 'reinspection'])->name('reinspection');
    Route::post('/returns/{reference}/reinspection/start', [YardController::class, 'startReinspection'])->name('reinspection.start');
    Route::post('/returns/{reference}/reinspection', [YardController::class, 'submitReinspection'])->name('reinspection.submit');
    Route::get('/fleet', [YardController::class, 'fleet'])->name('fleet');
    Route::get('/fleet/{vehicle}', [YardController::class, 'vehicle'])->whereNumber('vehicle')->name('vehicle');
    Route::get('/returns/{reference}/evidence/{photo}', [YardController::class, 'photo'])->name('evidence');
    Route::post('/demo/reset', [YardController::class, 'reset'])->name('reset');
});

Route::get('/office/login', [OfficeController::class, 'login'])->name('office.login');
Route::post('/office/login', [OfficeController::class, 'authenticate'])->middleware('throttle:6,1')->name('office.login.submit');
Route::prefix('office')->name('office.')->middleware('office')->group(function (): void {
    Route::get('/profile', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\StaffAccountController::class, 'update'])->middleware('throttle:15,1')->name('profile.update');
    Route::get('/password', [\App\Http\Controllers\StaffAccountController::class, 'show'])->name('password');
    Route::post('/password', [\App\Http\Controllers\StaffAccountController::class, 'password'])->middleware('throttle:6,1')->name('password.update');
    Route::post('/logout', [OfficeController::class, 'logout'])->name('logout');
    Route::get('/', [OfficeController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservations', [OfficeReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reference}', [OfficeReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reference}/reassignment/review', [OfficeReservationController::class, 'review'])->name('reservations.reassignment.review');
    Route::get('/reassignments/{operation}', [OfficeReservationController::class, 'reviewPage'])->name('reassignments.show');
    Route::post('/reassignments/{operation}/cancel', [OfficeReservationController::class, 'cancelReview'])->name('reassignments.cancel');
    Route::post('/reassignments/{operation}/confirm', [OfficeReservationController::class, 'confirm'])->name('reassignments.confirm');
    Route::post('/reservations/{reference}/reassignment/{operation}/undo', [OfficeReservationController::class, 'undo'])->name('reassignments.undo');
    Route::get('/inspections', [OfficeInspectionController::class,'index'])->name('inspections.index');
    Route::get('/inspections/{reference}', [OfficeInspectionController::class,'show'])->name('inspections.show');
    Route::post('/inspections/{reference}/action', [OfficeInspectionController::class,'action'])->name('inspections.action');
    Route::get('/inspections/{reference}/evidence/{photo}', [OfficeInspectionController::class,'evidence'])->name('inspections.evidence');
    Route::get('/fleet', [OfficeReadController::class,'fleet'])->name('fleet.index');
    Route::get('/fleet/{id}', [OfficeReadController::class,'vehicle'])->whereNumber('id')->name('fleet.show');
    Route::get('/customers', [OfficeReadController::class,'customers'])->name('customers.index');
    Route::get('/customers/{email}', [OfficeReadController::class,'customer'])->name('customers.show');
    Route::get('/history', [OfficeReadController::class,'history'])->name('history');
    Route::get('/history/{reference}', [OfficeReadController::class,'rental'])->name('history.show');
    Route::get('/billing', [OfficeReadController::class,'billing'])->name('billing.index');
    Route::get('/billing/{reference}', [OfficeReadController::class,'invoice'])->name('billing.show');
    Route::get('/billing/{reference}/pdf', [OfficeReadController::class,'billingPdf'])->name('billing.pdf');
    Route::get('/activity', [OfficeReadController::class,'activity'])->name('activity');
    Route::get('/assistant', [OfficeAssistantController::class,'show'])->name('assistant.show');
    Route::post('/assistant/capture', [OfficeAssistantController::class,'capture'])->name('assistant.capture');
    Route::post('/assistant/consent', [OfficeAssistantController::class,'consent'])->name('assistant.consent');
    Route::post('/assistant/stop', [OfficeAssistantController::class,'stop'])->name('assistant.stop');
    Route::post('/assistant/continue', [OfficeAssistantController::class,'continue'])->name('assistant.continue');
    Route::post('/assistant/edit', [OfficeAssistantController::class,'edit'])->name('assistant.edit');
    Route::post('/assistant/approve', [OfficeAssistantController::class,'approve'])->name('assistant.approve');
});

Route::post('/booking/start', [BookingController::class, 'start'])->middleware('throttle:10,1')->name('booking.start');
Route::get('/booking/checkout', [BookingController::class, 'checkout'])->middleware('client')->name('booking.checkout');
Route::post('/booking/confirm', [BookingController::class, 'confirm'])->middleware('throttle:6,1')->name('booking.confirm');
Route::get('/booking/confirmation', [BookingController::class, 'confirmation'])->middleware('client')->name('booking.confirmation');

Route::prefix('account')->name('account.')->middleware('client')->group(function (): void {
    Route::get('/', [ClientPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservations', [ClientPortalController::class, 'reservations'])->name('reservations');
    Route::get('/active', [ClientPortalController::class, 'active'])->name('active');
    Route::get('/history', [ClientPortalController::class, 'history'])->name('history');
    Route::get('/returns', [ClientPortalController::class, 'returns'])->name('returns');
    Route::get('/payments/{reference}/download', [ClientPortalController::class, 'downloadBilling'])->name('payments.download');
    Route::get('/payments', [ClientPortalController::class, 'payments'])->name('payments');
    Route::post('/profile', [ClientPortalController::class, 'updateProfile'])->middleware('throttle:15,1')->name('profile.update');
    Route::get('/profile', [ClientPortalController::class, 'profile'])->name('profile');
});
