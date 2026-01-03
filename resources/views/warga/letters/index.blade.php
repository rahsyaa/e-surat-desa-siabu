{{-- File: resources/views/warga/letters/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Ajukan Surat')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Pilih Jenis Surat</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($letterTypes as $type)
                <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-6">
                    <div class="text-indigo-600 text-4xl mb-4">
                        <i class="fas {{ $type->icon ?? 'fa-file-alt' }}"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $type->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ $type->description }}</p>
                    <p class="text-gray-500 text-xs mb-4">
                        <i class="fas fa-clock"></i> Proses: {{ $type->processing_days }} hari kerja
                    </p>
                    <a href="{{ route('warga.letters.create', $type->id) }}"
                        class="block w-full bg-indigo-600 text-white text-center py-2 rounded-md hover:bg-indigo-700 transition">
                        Ajukan Surat
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection