@extends('layouts.dashboard')

@section('title', 'Detail User')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Profile Card --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-center mb-6">
                        <img src="{{ $user->avatar ? Storage::url($user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=200' }}"
                            alt="Avatar" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-indigo-100">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                        <p class="text-gray-500 mb-2">{!! get_role_badge($user->role) !!}</p>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>

                    <div class="border-t pt-6 space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase">NIK</p>
                            <p class="font-semibold">{{ $user->nik }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Telepon</p>
                            <p class="font-semibold">{{ $user->phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Terdaftar</p>
                            <p class="font-semibold">{{ $user->created_at->format('d F Y') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="block w-full bg-indigo-600 text-white text-center py-2 rounded-md hover:bg-indigo-700">
                            <i class="fas fa-edit mr-2"></i> Edit User
                        </a>
                    </div>
                </div>
            </div>

            {{-- Details --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Personal Info --}}
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-bold text-gray-800">Informasi Pribadi</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Jenis Kelamin</p>
                                <p class="font-semibold">{{ $user->gender }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tempat/Tgl Lahir</p>
                                <p class="font-semibold">{{ $user->place_of_birth }},
                                    {{ $user->date_of_birth->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Usia</p>
                                <p class="font-semibold">{{ $user->age }} Tahun</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Agama</p>
                                <p class="font-semibold">{{ $user->religion }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Pekerjaan</p>
                                <p class="font-semibold">{{ $user->occupation ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status Perkawinan</p>
                                <p class="font-semibold">{{ $user->marital_status }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Address --}}
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-bold text-gray-800">Alamat</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-2">{{ $user->full_address }}</p>
                    </div>
                </div>

                {{-- Letter Submissions --}}
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-bold text-gray-800">Riwayat Pengajuan Surat</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No.
                                        Pengajuan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($user->letterSubmissions()->latest()->limit(10)->get() as $submission)
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->submission_number }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $submission->letterType->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $submission->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-sm">{!! get_status_badge($submission->status) !!}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada pengajuan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection