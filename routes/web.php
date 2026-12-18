<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Auth\TwoFaController;
use App\Http\Controllers\WelcomeController;
use App\Livewire\Admin\AuditTrails;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Roles\Edit;
use App\Livewire\Admin\Roles\Roles;
use App\Livewire\Admin\Settings\Settings;
use App\Livewire\Admin\Users\EditUser;
use App\Livewire\Admin\Users\ShowUser;
use App\Livewire\Admin\Users\Users;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

Livewire::setUpdateRoute(function ($handle) {
    return Route::post('livewire/update', $handle);
});

Route::get('/', \App\Livewire\Public\LandingPage::class)->name('home');
Route::get('/preventivo', \App\Livewire\Public\ConfiguratorPage::class)->name('configurator');
Route::redirect('/configurator', '/preventivo', 301);
Route::get('/servizi', [\App\Http\Controllers\Public\ServicePageController::class, 'index'])->name('services');
Route::get('/servizi/{slug}', [\App\Http\Controllers\Public\ServicePageController::class, 'show'])
    ->whereIn('slug', ['car-wrapping', 'oscuramento-vetri', 'car-detailing', 'lucidatura-auto'])
    ->name('services.show');
Route::redirect('/services', '/servizi', 301);
Route::view('/contatti', 'public.contact')->name('contact');
Route::redirect('/contact', '/contatti', 301);
Route::get('s/{slug}', [\App\Http\Controllers\ShopLandingController::class, 'show'])->name('shop.landing');
Route::view('/terms', 'public.terms')->name('terms');
Route::view('/privacy', 'public.privacy')->name('privacy');
Route::get('view-job/{token}', [App\Http\Controllers\Admin\JobPrintController::class, 'publicShow'])->name('public.job.view');
Route::get('view-job/{token}/preview.jpg', [App\Http\Controllers\Admin\JobPrintController::class, 'previewImage'])->name('public.job.preview-image');
Route::get('language/{locale}', function ($locale) {
    session()->put('locale', $locale);
    return redirect()->back();
})->name('language.switch');

// Secure Storage File Serve Route for Shared Hosting / Hostinger
Route::get('storage-file/{path}', function (string $path) {
    if (!auth()->check()) {
        abort(403, 'Unauthorized storage access.');
    }

    $cleanPath = str_replace(['..', '\\'], ['', '/'], $path);
    $fullPath = storage_path('app/public/' . $cleanPath);

    if (!file_exists($fullPath)) {
        $fullPath = storage_path('app/' . $cleanPath);
    }

    if (!file_exists($fullPath)) {
        abort(404, 'Storage file not found.');
    }

    $mime = @mime_content_type($fullPath) ?: 'image/png';

    return response()->file($fullPath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'max-age=86400, public',
    ]);
})->where('path', '.*')->middleware(['web', 'auth'])->name('storage.file');

// SMS Action Routes
Route::get('sms/confirm/{token}', [App\Http\Controllers\Public\SmsActionController::class, 'confirm'])->name('sms.confirm');
Route::get('sms/cancel/{token}', [App\Http\Controllers\Public\SmsActionController::class, 'cancel'])->name('sms.cancel');

Route::prefix(config('admintw.prefix'))->middleware(['auth', 'verified', 'activeUser', 'ipCheckMiddleware'])->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');

    Route::post('image-upload', UploadController::class)->name('image-upload');

    Route::view('developer-reference', 'developer-reference')
        ->name('developer-reference');

    Route::get('2fa', [TwoFaController::class, 'index'])->name('admin.2fa');
    Route::post('2fa', [TwoFaController::class, 'update'])->name('admin.2fa.update');
    Route::get('2fa-setup', [TwoFaController::class, 'setup'])->name('admin.2fa-setup');
    Route::post('2fa-setup', [TwoFaController::class, 'setupUpdate'])->name('admin.2fa-setup.update');

    Route::prefix('settings')->group(function () {
        Route::get('audit-trails', AuditTrails::class)->name('admin.settings.audit-trails.index');
        Route::get('system-settings', Settings::class)->name('admin.settings');
        Route::get('ai-assistant', \App\Livewire\Admin\AiAssistant::class)->name('admin.settings.ai-assistant');
        Route::get('languages', \App\Livewire\Admin\Settings\Languages::class)->name('admin.settings.languages.index');
        Route::get('notifications', \App\Livewire\Admin\Settings\NotificationSettings::class)->name('admin.settings.notifications');
        Route::get('roles', Roles::class)->name('admin.settings.roles.index');
        Route::get('roles/{role}/edit', Edit::class)->name('admin.settings.roles.edit');
    });

    Route::prefix('users')->group(function () {
        Route::get('/', Users::class)->name('admin.users.index');
        Route::get('{user}/edit', EditUser::class)->name('admin.users.edit');
        Route::get('{user}', ShowUser::class)->name('admin.users.show');
    });

    foreach (glob(__DIR__.'/admin/*.php') as $filename) {
        require $filename;
    }
});

require __DIR__.'/auth.php';
