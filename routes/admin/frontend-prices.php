<?php
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\FrontendPrices\FrontendPrices;
use App\Livewire\Admin\FrontendPrices\Create;
use App\Livewire\Admin\FrontendPrices\Edit;
Route::prefix('frontend-prices')->group(function () {
    Route::get('/', FrontendPrices::class)->name('admin.frontend-prices.index');
    Route::get('create', Create::class)->name('admin.frontend-prices.create');
    Route::get('/{' . 'frontendPrice' . '}/edit', Edit::class)->name('admin.frontend-prices.edit');
});