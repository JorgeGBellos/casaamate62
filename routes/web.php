<?php

use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VolunteerInquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/locale/{locale}', LocaleController::class)
    ->whereIn('locale', ['es', 'en'])
    ->name('locale.switch');

Route::view('/', 'home')->name('home');

Route::view('/nosotros', 'pages.nosotros')->name('nosotros');
Route::post('/nosotros/voluntariado', [VolunteerInquiryController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('volunteer.store');

Route::view('/habitaciones', 'pages.habitaciones')->name('habitaciones');
Route::view('/daypass', 'pages.daypass')->name('daypass');
Route::view('/experiencias', 'pages.experiencias')->name('experiencias');
Route::view('/eventos', 'pages.eventos')->name('eventos');

Route::view('/contacto', 'pages.contacto')->name('contacto');
Route::post('/contacto', [ContactInquiryController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('contact.store');

Route::view('/gracias', 'pages.gracias')->name('gracias');
