<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::middleware(['auth:source-match'])->match(['get', 'post'], 'lead', [LeadController::class, 'store'])->name('api.lead');
});

