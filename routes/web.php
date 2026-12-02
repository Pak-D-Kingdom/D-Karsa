<?php

use App\Http\Controllers\InvitationController;
use App\Http\Controllers\MidtransPaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

Route::get('/', [InvitationController::class, 'index'])->name('invitation.index');
Route::get('/buat-undangan', [InvitationController::class, 'create'])->name('invitation.create');
Route::get('/buat-undangan/contoh-tamu', [InvitationController::class, 'guestTemplateSample'])->name('invitation.guest-sample');
Route::post('/buat-undangan/simpan-tamu', [InvitationController::class, 'saveGuests'])->middleware('throttle:60,1')->name('invitation.guests.store');
Route::post('/buat-undangan/kirim-tamu', [InvitationController::class, 'bulkSendGuests'])->middleware('throttle:120,1')->name('invitation.bulk-send');
Route::post('/buat-undangan/tes-wa', [InvitationController::class, 'testSendGuest'])->middleware('throttle:12,1')->name('invitation.test-send');
Route::post('/buat-undangan', [InvitationController::class, 'store'])->middleware('throttle:12,1')->name('invitation.store');
Route::get('/buat-undangan/sukses/{slug}', [InvitationController::class, 'success'])->name('invitation.success');
Route::get('/buat-undangan/pembayaran/{slug}', [MidtransPaymentController::class, 'checkout'])->name('midtrans.checkout');
Route::post('/buat-undangan/pembayaran/{slug}/simulasi', [MidtransPaymentController::class, 'simulatePayment'])->middleware('throttle:6,1')->name('midtrans.simulate');
Route::post('/midtrans/notification', [MidtransPaymentController::class, 'notification'])->name('midtrans.notification');
Route::get('/undangan/{slug}', [InvitationController::class, 'showInvitation'])->name('invitation.show');
Route::get('/u/{slug}', [InvitationController::class, 'showInvitation'])->name('invitation.short');
Route::get('/demo', [InvitationController::class, 'demoIndex'])->name('invitation.demo.index');
Route::post('/demo/tautan', [InvitationController::class, 'previewLink'])->middleware('throttle:60,1')->name('invitation.preview.link');
Route::get('/p/{token}', [InvitationController::class, 'shortPreview'])->name('invitation.preview');
Route::get('/p/{token}/tamu', [InvitationController::class, 'shortPreviewGuestLinks'])->name('invitation.preview.guests');
Route::get('/demo/{templateKey}/{tier?}', [InvitationController::class, 'demoTemplate'])->name('invitation.demo');
Route::post('/rsvp', [InvitationController::class, 'rsvp'])->middleware('throttle:20,1')->name('invitation.rsvp');
Route::post('/wish', [InvitationController::class, 'wish'])->middleware('throttle:20,1')->name('invitation.wish');
Route::post('/_ai/widget-event', function (\Illuminate\Http\Request $request) {
    $event = $request->validate([
        'event' => 'required|in:widget_load_failed',
    ]);

    Log::warning('dkarsa.ai_widget.event', ['event' => $event['event']]);

    return response()->json(['status' => 'recorded']);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->middleware('throttle:10,1')
    ->name('dkarsa.ai-widget-event');
