<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// SMS Routes
Route::prefix('sms')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('sms/dashboard');
    })->name('sms.dashboard');
    
    Route::get('/send', function () {
        return Inertia::render('sms/send');
    })->name('sms.send');
    
    Route::get('/messages', function () {
        return Inertia::render('sms/messages');
    })->name('sms.messages');
    
    Route::get('/contacts', function () {
        return Inertia::render('sms/contacts');
    })->name('sms.contacts');
    
    Route::get('/campaigns', function () {
        return Inertia::render('sms/campaigns');
    })->name('sms.campaigns');
    
    Route::get('/templates', function () {
        return Inertia::render('sms/templates');
    })->name('sms.templates');
    
    Route::get('/schedule', function () {
        return Inertia::render('sms/schedule');
    })->name('sms.schedule');
    
    Route::get('/credits', function () {
        return Inertia::render('sms/credits');
    })->name('sms.credits');
    
    Route::get('/settings', function () {
        return Inertia::render('sms/settings');
    })->name('sms.settings');
});

require __DIR__.'/settings.php';
