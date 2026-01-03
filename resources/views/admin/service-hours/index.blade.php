@extends('layouts.dashboard')

@section('title', 'Jam Layanan')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Jam Layanan Kantor Desa</h1>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hari</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Buka</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Tutup</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($serviceHours as $hour)
                            <tr
                                x-data="{ editing: false, isOpen: {{ $hour->is_open ? 'true' : 'false' }}, openTime: '{{ $hour->open_time ? substr($hour->open_time, 0, 5) : '08:00' }}', closeTime: '{{ $hour->close_time ? substr($hour->close_time, 0, 5) : '16:00' }}' }">
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $hour->day }}</td>
                                <td class="px-6 py-4">
                                    <template x-if="!editing">
                                        <span :class="isOpen ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                            class="px-2 py-1 text-xs font-semibold rounded-full">
                                            <span x-text="isOpen ? 'Buka' : 'Tutup'"></span>
                                        </span>
                                    </template>
                                    <template x-if="editing">
                                        <select x-model="isOpen" class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                                            <option value="true">Buka</option>
                                            <option value="false">Tutup</option>
                                        </select>
                                    </template>
                                </td>
                                <td class="px-6 py-4">
                                    <template x-if="!editing">
                                        <span x-text="isOpen == 'true' ? openTime : '-'" class="text-gray-700"></span>
                                    </template>
                                    <template x-if="editing && isOpen == 'true'">
                                        <input type="time" x-model="openTime"
                                            class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                                    </template>
                                </td>
                                <td class="px-6 py-4">
                                    <template x-if="!editing">
                                        <span x-text="isOpen == 'true' ? closeTime : '-'" class="text-gray-700"></span>
                                    </template>
                                    <template x-if="editing && isOpen == 'true'">
                                        <input type="time" x-model="closeTime"
                                            class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                                    </template>
                                </td>
                                <td class="px-6 py-4">
                                    <template x-if="!editing">
                                        <button @click="editing = true" class="text-indigo-600 hover:text-indigo-900">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </template>
                                    <template x-if="editing">
                                        <form action="{{ route('admin.service-hours.update', $hour->id) }}" method="POST"
                                            class="inline-flex space-x-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="is_open" :value="isOpen == 'true' ? 1 : 0">
                                            <input type="hidden" name="open_time" :value="openTime">
                                            <input type="hidden" name="close_time" :value="closeTime">
                                            <button type="submit" class="text-green-600 hover:text-green-900">
                                                <i class="fas fa-save"></i> Simpan
                                            </button>
                                            <button type="button" @click="editing = false"
                                                class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-times"></i> Batal
                                            </button>
                                        </form>
                                    </template>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <i class="fas fa-info-circle text-blue-600 text-xl mr-3"></i>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-2">Informasi:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Jam layanan akan ditampilkan di halaman publik</li>
                            <li>Hari libur/tutup tidak akan menampilkan jam buka dan tutup</li>
                            <li>Perubahan akan langsung berlaku setelah disimpan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection