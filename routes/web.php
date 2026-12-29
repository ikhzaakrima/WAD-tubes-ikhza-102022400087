<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\Api\CampaignApiController;

// Redirect halaman awal langsung ke daftar campaign
Route::get('/', function () {
    return redirect()->route('campaigns.index');
});

Auth::routes();

// Route RESTful API JSON (Publik - bisa dites di browser atau Postman)
Route::get('/api/campaigns', [CampaignApiController::class, 'index']);

// Route Web yang wajib Login
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [CampaignController::class, 'index'])->name('home');
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');

    // Khusus Admin (dilindungi AdminMiddleware)
    Route::middleware(['admin'])->group(function () {
        Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    });
});