@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="text-red-600 text-9xl font-bold mb-4">403</div>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Akses Ditolak</h1>
        <p class="text-gray-600 mb-8">Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ route('home') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700">
            <i class="fas fa-home mr-2"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
