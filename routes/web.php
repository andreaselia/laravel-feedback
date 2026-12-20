<?php

use AndreasElia\Feedback\Http\Controllers\ShowFeedbackDashboard;
use AndreasElia\Feedback\Http\Controllers\StoreFeedbackSubmission;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowFeedbackDashboard::class)->name('feedback.dashboard');
Route::post('/', StoreFeedbackSubmission::class)->name('feedback.store');
