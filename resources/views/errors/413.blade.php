@extends('errors.layout')

@section('code', '413')
@section('tone', 'warning')
@section('title', 'Ukuran Berkas Terlalu Besar')
@section('message', 'Data atau foto yang diunggah melebihi batas ukuran maksimum yang diizinkan server.')
@section('hint', 'Perkecil ukuran foto (maks. 4 MB per berkas) lalu coba kirim ulang.')
