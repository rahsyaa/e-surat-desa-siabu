@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="text-indigo-600 text-9xl font-bold mb-4">404</div>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Halaman Tidak Ditemukan</h1>
        <p class="text-gray-600 mb-8">Maaf, halaman yang Anda cari tidak dapat ditemukan. Mungkin telah dihapus atau alamatnya salah.</p>
        <a href="{{ route('home') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700">
            <i class="fas fa-home mr-2"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
