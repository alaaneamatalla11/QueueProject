<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsletterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/newsletter/form',[NewsletterController::class,'showForm'])->name('newsletterForm');
Route::post('/newsletter/send',[NewsletterController::class,'send'])->name('sendNewsletter');
Route::get('/dashboard',[NewsletterController::class,'dashboard'])->name('dashboard');
