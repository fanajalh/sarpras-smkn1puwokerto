<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/lokasi', 'pages.lokasi')->name('lokasi.index');
Route::view('/aset', 'pages.aset')->name('aset.index');
Route::view('/aset/detail', 'pages.aset-detail')->name('aset.detail');
Route::view('/monitoring', 'pages.monitoring')->name('monitoring.index');
Route::view('/perbaikan', 'pages.perbaikan')->name('perbaikan.index');
Route::view('/anggaran', 'pages.anggaran')->name('anggaran.index');
Route::view('/laporan', 'pages.laporan')->name('laporan.index');
Route::view('/pengaturan', 'pages.pengaturan')->name('pengaturan.index');
Route::view('/login', 'pages.login')->name('login');
