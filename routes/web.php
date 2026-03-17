<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'marketing.home')->name('marketing.home');
Route::view('/features', 'marketing.features')->name('marketing.features');
Route::view('/pricing', 'marketing.pricing')->name('marketing.pricing');
Route::view('/contact', 'marketing.contact')->name('marketing.contact');
