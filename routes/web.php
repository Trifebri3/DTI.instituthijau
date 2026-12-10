<?php

use App\Http\Controllers\DtiAdminController;
use App\Http\Controllers\DtiPublicController;
use App\Http\Controllers\DtiSsoController;
use App\Http\Middleware\EnsureDtiAccount;
use Illuminate\Support\Facades\Route;

// Public Digital Service & Help Center (5 Menu Utama, tanpa tombol login publik)
Route::get('/', [DtiPublicController::class, 'home'])->name('dti.home');
Route::get('/layanan', [DtiPublicController::class, 'services'])->name('dti.services');
Route::get('/layanan/{service:slug}', [DtiPublicController::class, 'serviceDetail'])->name('dti.services.show');
Route::get('/panduan', [DtiPublicController::class, 'guides'])->name('dti.guides');
Route::get('/panduan/{guide:slug}', [DtiPublicController::class, 'guideDetail'])->name('dti.guides.show');
Route::get('/faq', [DtiPublicController::class, 'faq'])->name('dti.faq');
Route::get('/kontak', [DtiPublicController::class, 'contact'])->name('dti.contact');

// SSO Khusus Akun dti@instituthijauindonesia.or.id via IN Portal
Route::get('/login', [DtiSsoController::class, 'redirectToInPortal'])->name('login');
Route::get('/sso/in', [DtiSsoController::class, 'redirectToInPortal'])->name('dti.sso.in');
Route::get('/sso/callback', [DtiSsoController::class, 'callback'])->name('dti.sso.callback');
Route::post('/logout', [DtiSsoController::class, 'logout'])->name('logout');

// CMS Admin DTI (Hanya untuk dti@instituthijauindonesia.or.id)
Route::middleware(['auth', EnsureDtiAccount::class])->prefix('admin')->name('dti.admin.')->group(function () {
    Route::get('/', [DtiAdminController::class, 'index'])->name('index');

    Route::post('/services', [DtiAdminController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [DtiAdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [DtiAdminController::class, 'destroyService'])->name('services.destroy');

    Route::post('/guides', [DtiAdminController::class, 'storeGuide'])->name('guides.store');
    Route::post('/guides/upload-image', [DtiAdminController::class, 'uploadGuideImage'])->name('guides.upload-image');
    Route::put('/guides/{guide}', [DtiAdminController::class, 'updateGuide'])->name('guides.update');
    Route::delete('/guides/{guide}', [DtiAdminController::class, 'destroyGuide'])->name('guides.destroy');

    Route::post('/faqs', [DtiAdminController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [DtiAdminController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [DtiAdminController::class, 'destroyFaq'])->name('faqs.destroy');

    Route::post('/announcements', [DtiAdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::put('/announcements/{announcement}', [DtiAdminController::class, 'updateAnnouncement'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [DtiAdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');

    Route::post('/contacts', [DtiAdminController::class, 'storeContact'])->name('contacts.store');
    Route::put('/contacts/{contact}', [DtiAdminController::class, 'updateContact'])->name('contacts.update');
    Route::delete('/contacts/{contact}', [DtiAdminController::class, 'destroyContact'])->name('contacts.destroy');
});
