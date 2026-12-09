<?php

use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GymController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers');
Route::get('/gyms', [GymController::class, 'index'])->name('gyms');
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');
Route::get('/competitions/{competition:slug}', [CompetitionController::class, 'show'])->name('competitions.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Legacy .html 301 redirects for SEO continuity
Route::redirect('/index.html', '/', 301);
Route::redirect('/about.html', '/about', 301);
Route::redirect('/courses.html', '/courses', 301);
Route::redirect('/trainers.html', '/trainers', 301);
Route::redirect('/gyms.html', '/gyms', 301);
Route::redirect('/events.html', '/competitions', 301);
Route::redirect('/contact.html', '/contact', 301);
