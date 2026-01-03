@extends('layouts.dashboard')

@section('title', 'Kelola Surat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Kelola Surat Pengajuan</h1>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('staff.letters.index') }}" class="grid md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Diverifikasi</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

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

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama atau NIK pemohon"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
                <a href="{{ route('staff.letters.index') }}" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Stats Summary --}}
    <div class="grid md:grid-cols-5 gap-4 mb-6">
        <a href="{{ route('staff.letters.index', ['status' => 'pending']) }}" 
           class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-4 hover:shadow-md transition {{ request('status') == 'pending' ? 'ring-2 ring-yellow-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-yellow-600 font-medium">Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-700">{{ \App\Models\LetterSubmission::where('status', 'pending')->count() }}</p>
                </div>
                <i class="fas fa-clock text-yellow-400 text-2xl"></i>
            </div>
        </a>

        <a href="{{ route('staff.letters.index', ['status' => 'verified']) }}" 
           class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 hover:shadow-md transition {{ request('status') == 'verified' ? 'ring-2 ring-blue-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-600 font-medium">Diverifikasi</p>
                    <p class="text-2xl font-bold text-blue-700">{{ \App\Models\LetterSubmission::where('status', 'verified')->count() }}</p>
                </div>
                <i class="fas fa-check text-blue-400 text-2xl"></i>
            </div>
        </a>

        <a href="{{ route('staff.letters.index', ['status' => 'approved']) }}" 
           class="bg-purple-50 border-2 border-purple-200 rounded-lg p-4 hover:shadow-md transition {{ request('status') == 'approved' ? 'ring-2 ring-purple-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-purple-600 font-medium">Disetujui</p>
                    <p class="text-2xl font-bold text-purple-700">{{ \App\Models\LetterSubmission::where('status', 'approved')->count() }}</p>
                </div>
                <i class="fas fa-check-double text-purple-400 text-2xl"></i>
            </div>
        </a>

        <a href="{{ route('staff.letters.index', ['status' => 'completed']) }}" 
           class="bg-green-50 border-2 border-green-200 rounded-lg p-4 hover:shadow-md transition {{ request('status') == 'completed' ? 'ring-2 ring-green-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-green-600 font-medium">Selesai</p>
                    <p class="text-2xl font-bold text-green-700">{{ \App\Models\LetterSubmission::where('status', 'completed')->count() }}</p>
                </div>
                <i class="fas fa-check-circle text-green-400 text-2xl"></i>
            </div>
        </a>

        <a href="{{ route('staff.letters.index', ['status' => 'rejected']) }}" 
           class="bg-red-50 border-2 border-red-200 rounded-lg p-4 hover:shadow-md transition {{ request('status') == 'rejected' ? 'ring-2 ring-red-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-red-600 font-medium">Ditolak</p>
                    <p class="text-2xl font-bold text-red-700">{{ \App\Models\LetterSubmission::where('status', 'rejected')->count() }}</p>
                </div>
                <i class="fas fa-times-circle text-red-400 text-2xl"></i>
            </div>
        </a>
    </div>

    {{-- Letters Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pengajuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $submission->submission_number }}</div>
                            <div class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</div>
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
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $submission->letterType->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $submission->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm">{!! get_status_badge($submission->status) !!}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('staff.letters.show', $submission->id) }}" 
                               class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-inbox text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Tidak ada pengajuan surat</p>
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