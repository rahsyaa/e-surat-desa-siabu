{{-- File: resources/views/warga/letters/history.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Riwayat Pengajuan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Riwayat Pengajuan Surat</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pengajuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Ajukan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($submissions as $submission)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->submission_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->letterType->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $submission->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($submission->status == 'pending')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock"></i> Menunggu
                                </span>
                            @elseif($submission->status == 'verified')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    <i class="fas fa-check"></i> Diverifikasi
                                </span>
                            @elseif($submission->status == 'approved')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    <i class="fas fa-check-double"></i> Disetujui
                                </span>
                            @elseif($submission->status == 'completed')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle"></i> Selesai
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle"></i> Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('warga.letters.show', $submission->id) }}" 
                               class="text-indigo-600 hover:text-indigo-900">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @if($submission->status == 'completed')
                                <a href="{{ route('warga.letters.download', $submission->id) }}" 
                                   class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>Belum ada pengajuan surat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $submissions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection