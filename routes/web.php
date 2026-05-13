<?php

use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', function () {
    return view('pages.index');
});

// Страница "Об отеле"
Route::get('/about', function () {
    return view('pages.about');
});

// Страница "Авторизации хз регистрации"
Route::get('/login', function () {
    return view('pages.login');
});

// Страница "Номеров"
Route::get('/comfort', function () {
    return view('pages.comfort');
});

// Страница "Номера"
Route::get('/contacts', function () {
    return view('pages.contacts');
});

// Страница "Услуг"
Route::get('/services', function () {
    return view('pages.services');
});

