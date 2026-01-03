@extends('layouts.app')

@section('title', 'Beranda - Desa Siabu')

@section('content')
{{-- Hero Section --}}
<div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Selamat Datang di</h1>
            <h2 class="text-3xl md:text-5xl font-bold mb-6">Sistem Informasi Surat Desa Siabu</h2>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                Layanan pengajuan surat administrasi desa secara online. Mudah, cepat, dan efisien.
            </p>
            @guest
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('login') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-indigo-800 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-900 transition">
                        Daftar Sekarang
                    </a>
                </div>
            @else
                <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="inline-block bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Dashboard
                </a>
            @endguest
        </div>
    </div>
</div>

{{-- Features Section --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Layanan Surat Tersedia</h3>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
        $services = [
            ['icon' => 'fa-briefcase', 'name' => 'Surat Keterangan Usaha', 'desc' => 'Untuk keperluan usaha'],
            ['icon' => 'fa-home', 'name' => 'Surat Keterangan Domisili', 'desc' => 'Keterangan tempat tinggal'],
            ['icon' => 'fa-hand-holding-heart', 'name' => 'Surat Keterangan Tidak Mampu', 'desc' => 'Untuk bantuan sosial'],
            ['icon' => 'fa-check-circle', 'name' => 'Surat Berkelakuan Baik', 'desc' => 'Keterangan kelakuan baik'],
            ['icon' => 'fa-calendar', 'name' => 'Surat Lapor Hajatan', 'desc' => 'Pelaporan acara hajatan'],
            ['icon' => 'fa-gem', 'name' => 'Surat Keterangan Perhiasan', 'desc' => 'Keterangan kepemilikan perhiasan'],
            ['icon' => 'fa-file-alt', 'name' => 'Surat Pengantar SKCK', 'desc' => 'Pengantar pembuatan SKCK'],
        ];
        @endphp

        @foreach($services as $service)
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
            <div class="text-indigo-600 text-4xl mb-4">
                <i class="fas {{ $service['icon'] }}"></i>
            </div>
            <h4 class="font-bold text-lg mb-2 text-gray-800">{{ $service['name'] }}</h4>
            <p class="text-gray-600">{{ $service['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- About Section --}}
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:flex lg:items-center lg:space-x-12">
            <div class="lg:w-1/2 mb-8 lg:mb-0">
                <img src="{{ asset('images/siabu.jpg') }}" alt="Desa Siabu" class="rounded-lg shadow-lg">
            </div>
            <div class="lg:w-1/2">
                <h3 class="text-3xl font-bold text-gray-800 mb-4">Tentang Desa Siabu</h3>
                <p class="text-gray-600 mb-4">
                    Desa Siabu merupakan salah satu desa yang terletak di Kecamatan Salo, Kabupaten Bangkinang, Provinsi Riau. 
                    Kami berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat melalui sistem digital yang modern dan efisien.
                </p>
                <p class="text-gray-600 mb-6">
                    Dengan sistem informasi ini, warga dapat mengajukan berbagai surat administrasi secara online tanpa harus datang ke kantor desa.
                </p>
                <a href="{{ route('village.profile') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    Selengkapnya
                </a>
            </div>
        </div>
    </div>
</div>

{{-- How It Works --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Cara Pengajuan Surat</h3>
    
    <div class="grid md:grid-cols-4 gap-8">
        @php
        $steps = [
            ['number' => '1', 'title' => 'Daftar & Login', 'desc' => 'Buat akun dan login ke sistem'],
            ['number' => '2', 'title' => 'Lengkapi Profil', 'desc' => 'Isi data diri dengan lengkap'],
            ['number' => '3', 'title' => 'Ajukan Surat', 'desc' => 'Pilih jenis surat dan isi formulir'],
            ['number' => '4', 'title' => 'Ambil Surat', 'desc' => 'Download atau ambil di kantor desa'],
        ];
        @endphp

        @foreach($steps as $step)
        <div class="text-center">
            <div class="bg-indigo-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                {{ $step['number'] }}
            </div>
            <h4 class="font-bold text-lg mb-2 text-gray-800">{{ $step['title'] }}</h4>
            <p class="text-gray-600">{{ $step['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection