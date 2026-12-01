<?php
// Included inside the existing yard-prefixed, yard-authorized route group.
use App\Http\Controllers\InspectionDraftController;
use Illuminate\Support\Facades\Route;
Route::get('/returns/{reference}/draft', [InspectionDraftController::class,'show'])->name('draft.show');
Route::post('/returns/{reference}/draft', [InspectionDraftController::class,'save'])->middleware('throttle:yard-inspection-draft')->name('draft.save');
Route::delete('/returns/{reference}/draft', [InspectionDraftController::class,'destroy'])->name('draft.destroy');
Route::get('/returns/{reference}/draft/photos/{photo}', [InspectionDraftController::class,'photo'])->name('draft.photo');
