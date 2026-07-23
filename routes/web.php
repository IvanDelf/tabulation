<?php

use App\Http\Controllers\ContestController;
use App\Http\Controllers\JudgeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContestController::class, 'index'])->name('contests.index');
Route::get('/contests/create', [ContestController::class, 'create'])->name('contests.create');
Route::post('/contests', [ContestController::class, 'store'])->name('contests.store');
Route::get('/contests/{contest}/settings', [ContestController::class, 'settings'])->name('contests.settings');
Route::post('/contests/{contest}/update', [ContestController::class, 'update'])->name('contests.update');
Route::post('/contests/{contest}/activate', [ContestController::class, 'activate'])->name('contests.activate');
Route::post('/contests/{contest}/complete', [ContestController::class, 'complete'])->name('contests.complete');
Route::post('/contests/{contest}/contestants', [ContestController::class, 'storeContestant'])->name('contests.contestants.store');
Route::post('/contests/{contest}/judges', [ContestController::class, 'storeJudge'])->name('contests.judges.store');
Route::post('/contests/{contest}/exposures', [ContestController::class, 'storeExposure'])->name('contests.exposures.store');
Route::post('/contests/{contest}/exposures/{exposure}/criteria', [ContestController::class, 'storeCriterion'])->name('contests.exposures.criteria.store');
Route::post('/contests/{contest}/exposures/{exposure}/toggle-lock', [ContestController::class, 'toggleExposureLock'])->name('contests.exposures.toggleLock');
Route::get('/contests/{contest}/tabulate', [ContestController::class, 'tabulate'])->name('contests.tabulate');
Route::get('/contests/{contest}/results', [ContestController::class, 'results'])->name('contests.results');
Route::get('/contests/{contest}/print-scores', [ContestController::class, 'printScores'])->name('contests.printScores');
Route::get('/contests/{contest}/print-results', [ContestController::class, 'printResults'])->name('contests.printResults');
Route::get('/contests/{contest}/print-rankings', [ContestController::class, 'printRankings'])->name('contests.printRankings');

Route::get('/judge', [JudgeController::class, 'loginForm'])->name('judge.loginForm');
Route::post('/judge/login', [JudgeController::class, 'login'])->name('judge.login');
Route::get('/judge/score', [JudgeController::class, 'scoreForm'])->name('judge.score');
Route::post('/judge/score/{exposure}', [JudgeController::class, 'submitScore'])->name('judge.score.submit');
Route::post('/judge/logout', [JudgeController::class, 'logout'])->name('judge.logout');
