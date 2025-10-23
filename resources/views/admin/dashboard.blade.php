@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('header')
<h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
@endsection

@section('content')
<div class="bg-white p-6 rounded-lg shadow-lg">
    <p class="font-bold text-lg text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</p>
    <p class="mt-2 text-gray-600">Anda telah berhasil masuk ke Panel Admin. Dari sini, Anda bisa mengelola modul, materi, dan aktivitas pembelajaran untuk para siswa.</p>
</div>
@endsection