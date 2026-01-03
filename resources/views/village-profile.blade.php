@extends('layouts.app')

@section('title', 'Profil Desa')

@section('content')
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-center">Profil {{ $profile->village_name }}</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="grid md:grid-cols-2 gap-8 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Informasi Desa</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Nama Desa</p>
                        <p class="font-semibold">{{ $profile->village_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kecamatan</p>
                        <p class="font-semibold">{{ $profile->district }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kabupaten</p>
                        <p class="font-semibold">{{ $profile->regency }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Provinsi</p>
                        <p class="font-semibold">{{ $profile->province }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kode Pos</p>
                        <p class="font-semibold">{{ $profile->postal_code }}</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Kontak</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Telepon</p>
                        <p class="font-semibold">{{ $profile->phone }}</p>
                    </div>
                    @if($profile->email)
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-semibold">{{ $profile->email }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="font-semibold">{{ $profile->address }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($profile->vision)
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Visi</h2>
            <p class="text-gray-700">{{ $profile->vision }}</p>
        </div>
        @endif

        @if($profile->mission)
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Misi</h2>
            <p class="text-gray-700">{{ $profile->mission }}</p>
        </div>
        @endif

        @if($profile->description)
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tentang Desa</h2>
            <p class="text-gray-700">{{ $profile->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection