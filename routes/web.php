<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

$pages = [
    'dashboard' => 'Dashboard',
    'keuangan' => 'Keuangan',
    'tugas' => 'Tugas',
    'catatan' => 'Catatan',
    'kalender' => 'Kalender',
    'goals' => 'Goals',
    'habits' => 'Habits',
    'analytics' => 'Analytics',
    'langganan' => 'Langganan',
    'admin' => 'Admin',
];

foreach ($pages as $slug => $title) {
    Route::view('/'.$slug, 'pages.'.$slug, ['title' => $title])
        ->name($slug);
}
