@extends('layouts.dashboard')

@section('title', 'Persetujuan Surat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Persetujuan Surat</h1>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('kepala-desa.approvals.index') }}" class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Surat</label>
                <select name="letter_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Jenis</option>
                    @foreach(\App\Models\LetterType::all() as $type)
                        <option value="{{ $type->id }}" {{ request('letter_type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
                <a href="{{ route('kepala-desa.approvals.index') }}" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Submissions Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pengajuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Ajukan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diverifikasi Oleh</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $submission->submission_number }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="{{ $submission->user->avatar ? Storage::url($submission->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($submission->user->name) }}" 
                                     alt="Avatar" class="h-8 w-8 rounded-full mr-2">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $submission->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $submission->user->nik }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $submission->letterType->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $submission->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $submission->verifier->name ?? '-' }}
                            @if($submission->verified_at)
                                <div class="text-xs text-gray-500">{{ $submission->verified_at->format('d M Y H:i') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('kepala-desa.approvals.show', $submission->id) }}" 
                               class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-inbox text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Tidak ada surat yang menunggu persetujuan</p>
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
