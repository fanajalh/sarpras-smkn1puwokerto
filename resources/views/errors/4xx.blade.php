@php
    $statusCode = isset($exception) && method_exists($exception, 'getStatusCode')
        ? (string) $exception->getStatusCode()
        : '400';
@endphp
@extends('errors.layout')

@section('code', $statusCode)
@section('tone', 'warning')
@section('title', 'Permintaan Tidak Dapat Dipenuhi')
@section('message', 'Permintaan Anda tidak dapat diproses oleh sistem saat ini. Periksa kembali tautan atau izin akses Anda.')
