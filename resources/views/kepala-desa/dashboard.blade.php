@extends('layouts.dashboard')

@section('title', 'Dashboard Kepala Desa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Kepala Desa</h1>

    {{-- Stats Cards --}}
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm mb-1">Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold">{{ $stats['pending_approval'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-hourglass-half text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm mb-1">Disetujui</p>
                    <p class="text-3xl font-bold">{{ $stats['approved'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Selesai</p>
                    <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-check-double text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm mb-1">Total Warga</p>
                    <p class="text-3xl font-bold">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Access --}}
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Akses Cepat</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <a href="{{ route('kepala-desa.approvals.index') }}" class="bg-yellow-500 text-white p-4 rounded-lg hover:bg-yellow-600 transition text-center">
                <i class="fas fa-clipboard-check text-3xl mb-2"></i>
                <p class="font-semibold">Persetujuan Surat</p>
                @if($stats['pending_approval'] > 0)
                <span class="inline-block mt-2 bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-bold">
                    {{ $stats['pending_approval'] }} Menunggu
                </span>
                @endif
            </a>
            <a href="{{ route('profile.edit') }}" class="bg-gray-600 text-white p-4 rounded-lg hover:bg-gray-700 transition text-center">
                <i class="fas fa-user-edit text-3xl mb-2"></i>
                <p class="font-semibold">Edit Profil</p>
            </a>
            <a href="{{ route('village.profile') }}" class="bg-indigo-600 text-white p-4 rounded-lg hover:bg-indigo-700 transition text-center">
                <i class="fas fa-building text-3xl mb-2"></i>
                <p class="font-semibold">Profil Desa</p>
            </a>
        </div>
    </div>

    {{-- Pending Approvals --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">Surat Menunggu Persetujuan</h2>
            <a href="{{ route('kepala-desa.approvals.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pengajuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diverifikasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentApprovals as $submission)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->submission_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $submission->letterType->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $submission->verified_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('kepala-desa.approvals.show', $submission->id) }}" 
                               class="text-indigo-600 hover:text-indigo-900">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-check-circle text-4xl text-green-400 mb-2"></i>
                            <p>Tidak ada surat yang menunggu persetujuan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection