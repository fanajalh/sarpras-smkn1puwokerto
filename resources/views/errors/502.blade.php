@extends('errors.layout')

@section('code', '502')
@section('tone', 'danger')
@section('action', 'reload')
@section('title', 'Gangguan Gateway Server')
@section('message', 'Server menerima respons yang tidak valid dari layanan pendukung di belakangnya.')
@section('hint', 'Tunggu beberapa saat lalu muat ulang halaman ini.')
