<?php

use Illuminate\Support\Facades\Route;

Route::get('/', App\Livewire\Public\Home\Index::class)->name('public.home');
Route::get('/contact', App\Livewire\Public\Contact\Index::class)->name('public.contact');
Route::get('/profil', App\Livewire\Public\Profil\Index::class)->name('public.profil');
Route::get('/berita', App\Livewire\Public\Berita\Index::class)->name('public.berita');
Route::get('/galery', App\Livewire\Public\Galery\Index::class)->name('public.galery');
Route::get('/sejarahpsht', App\Livewire\Public\Sejarahpsht\Index::class)->name('public.sejarahpsht');
Route::get('/pshtoganilir', App\Livewire\Public\Pshtoganilir\Index::class)->name('public.pshtoganilir');
Route::get('/detailberita', App\Livewire\Public\Detailberita\Index::class)->name('public.detailberita');

