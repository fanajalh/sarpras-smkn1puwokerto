@php
    $statusCode = isset($exception) && method_exists($exception, 'getStatusCode')
        ? (string) $exception->getStatusCode()
        : '500';
@endphp
@extends('errors.layout')

@section('code', $statusCode)
@section('tone', 'danger')
@section('action', 'reload')
@section('title', 'Gangguan Layanan Server')
@section('message', 'Terjadi kendala pada server saat memproses permintaan Anda. Silakan coba kembali beberapa saat lagi.')
