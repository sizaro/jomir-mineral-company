<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::livewire('/', 'public.home')->name('home');
Route::livewire('/home', 'public.home')->name('home');
Route::livewire('/services', 'public.services')->name('services');
Route::livewire('/about', 'public.about')->name('about');
Route::livewire('/products', 'public.products')->name('products');
Route::livewire('/contact', 'public.contact')->name('contact');
