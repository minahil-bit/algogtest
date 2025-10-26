<?php
use App\Http\Controllers\Api\AnalyticsController;

Route::prefix('analytics')->group(function () {
    Route::get('/summary', [AnalyticsController::class, 'summary']);
    Route::get('/sales-trend', [AnalyticsController::class, 'salesTrend']);
    Route::get('/top-products', [AnalyticsController::class, 'topProducts']);
});
