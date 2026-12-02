<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/lokasi', 'pages.lokasi')->name('lokasi.index');
Route::view('/denah', 'pages.denah')->name('denah.index');
Route::view('/aset', 'pages.aset')->name('aset.index');
Route::view('/aset/detail', 'pages.aset-detail')->name('aset.detail');
Route::view('/monitoring', 'pages.monitoring')->name('monitoring.index');
Route::view('/perbaikan', 'pages.perbaikan')->name('perbaikan.index');
Route::view('/anggaran', 'pages.anggaran')->name('anggaran.index');
Route::view('/laporan', 'pages.laporan')->name('laporan.index');
Route::view('/pengaturan', 'pages.pengaturan')->name('pengaturan.index');

// Auth Pages
Route::view('/login', 'pages.login')->name('login');
Route::view('/register', 'pages.register')->name('register');
Route::view('/forgot-password', 'pages.forgot-password')->name('password.request');
Route::view('/reset-password', 'pages.reset-password')->name('password.reset');

// Role-Specific Portals
Route::view('/teknisi/dashboard', 'pages.teknisi-dashboard')->name('teknisi.dashboard');
Route::view('/pimpinan/dashboard', 'pages.pimpinan-dashboard')->name('pimpinan.dashboard');
Route::view('/pelaporan', 'pages.pelaporan')->name('pelaporan');

// Supporting Utility Pages
Route::view('/scan', 'pages.scan')->name('scan');
Route::view('/aset/cetak-qr', 'pages.cetak-qr')->name('aset.cetak-qr');
Route::view('/perbaikan/detail', 'pages.perbaikan-detail')->name('perbaikan.detail');
Route::view('/audit-log', 'pages.audit-log')->name('audit-log');
Route::view('/profil', 'pages.profil')->name('profil');
