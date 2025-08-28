<?php

use App\Http\Controllers\ElectionResultsController;
use App\Http\Controllers\TallySheetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TallySheetController::class, 'stats'])->name('home');
Route::get('/tally-sheets', [TallySheetController::class, 'index'])->name('tally-sheets.index');
Route::get('/tally-sheets/{id}/download', [TallySheetController::class, 'download'])->name('tally-sheets.download');
Route::get('/stats', [TallySheetController::class, 'stats'])->name('tally-sheets.stats');

// Election Results Routes
Route::get('/results', [ElectionResultsController::class, 'index'])->name('election-results.index');
Route::get('/results/candidate/{id}', [ElectionResultsController::class, 'candidate'])->name('election-results.candidate');
Route::get('/results/district/{id}', [ElectionResultsController::class, 'district'])->name('election-results.district');
Route::get('/results/comparison', [ElectionResultsController::class, 'comparison'])->name('election-results.comparison');
Route::get('/api/chart-data', [ElectionResultsController::class, 'chartData'])->name('election-results.chart-data');
