{{-- File: resources/views/warga/letters/create.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Ajukan ' . $letterType->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('warga.letters.index') }}" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $letterType->name }}</h1>
            <p class="text-gray-600 mb-6">{{ $letterType->description }}</p>

            @if($letterType->requirements)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="font-bold text-blue-800 mb-2">Persyaratan:</h3>
                <div class="text-blue-700 text-sm">{!! nl2br($letterType->requirements) !!}</div>
            </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('warga.letters.store', $letterType->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Data Pemohon (Read-only) --}}
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Data Pemohon</h3>
                    <div class="grid md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg">
                        <div>
                            <p class="text-sm text-gray-600">Nama Lengkap</p>
                            <p class="font-semibold">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">NIK</p>
                            <p class="font-semibold">{{ $user->nik }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tempat/Tgl Lahir</p>
                            <p class="font-semibold">{{ $user->place_of_birth }}, {{ $user->date_of_birth->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Alamat</p>
                            <p class="font-semibold">{{ $user->full_address }}</p>
                        </div>
                    </div>
                </div>

                {{-- Dynamic Form Fields Based on Letter Type --}}
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Tambahan</h3>
                    <div class="space-y-4">
                        @if($letterType->code == 'SKU')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Usaha *</label>
                                <input type="text" name="business_name" required value="{{ old('business_name') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Usaha *</label>
                                <input type="text" name="business_type" required value="{{ old('business_type') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Penggunaan *</label>
                                <textarea name="purpose" rows="3" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ old('purpose') }}</textarea>
                            </div>

                        @elseif($letterType->code == 'SKD')
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-blue-800">Surat Keterangan Domisili akan menggunakan data alamat dari profil Anda.</p>
                            </div>

                        @elseif($letterType->code == 'SKTM')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Penggunaan *</label>
                                <select name="purpose" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Pilih Tujuan</option>
                                    <option value="Beasiswa Pendidikan">Beasiswa Pendidikan</option>
                                    <option value="Bantuan Sosial">Bantuan Sosial</option>
                                    <option value="Keringanan Biaya Rumah Sakit">Keringanan Biaya Rumah Sakit</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                        @elseif($letterType->code == 'SKLH')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Acara *</label>
                                <input type="text" name="event_type" required value="{{ old('event_type', 'Pernikahan') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Acara *</label>
                                <input type="date" name="event_date" required value="{{ old('event_date') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hari Acara *</label>
                                <select name="event_day" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Acara *</label>
                                <input type="text" name="event_location" required value="{{ old('event_location') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik Hajatan *</label>
                                <input type="text" name="owner_name" required value="{{ old('owner_name') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Hiburan</label>
                                <input type="text" name="entertainment_type" value="{{ old('entertainment_type', 'Musik Dj') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                        @elseif($letterType->code == 'SKP')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Perhiasan *</label>
                                <input type="text" name="jewelry_type" required value="{{ old('jewelry_type') }}" placeholder="Contoh: Cincin Berlian"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Berat (Gram) *</label>
                                <input type="number" name="jewelry_weight" required value="{{ old('jewelry_weight') }}" step="0.01"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Toko Emas *</label>
                                <input type="text" name="store_name" required value="{{ old('store_name') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                        @elseif($letterType->code == 'SKPS')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Pembuatan SKCK *</label>
                                <textarea name="purpose" rows="3" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ old('purpose') }}</textarea>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- File Upload --}}
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Dokumen Pendukung</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload File (Opsional)</label>
                        <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, JPEG, PNG. Maksimal 5MB per file</p>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('warga.letters.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Ajukan Surat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection