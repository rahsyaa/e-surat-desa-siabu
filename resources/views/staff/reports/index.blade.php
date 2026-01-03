@extends('layouts.dashboard')

@section('title', 'Laporan Pengajuan Surat')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Laporan Pengajuan Surat</h1>

        {{-- Stats Cards --}}
        <div class="grid md:grid-cols-5 gap-4 mb-8">
            <div class="bg-blue-500 text-white rounded-lg p-6">
                <p class="text-blue-100 text-sm mb-1">Total</p>
                <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-yellow-500 text-white rounded-lg p-6">
                <p class="text-yellow-100 text-sm mb-1">Pending</p>
                <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-indigo-500 text-white rounded-lg p-6">
                <p class="text-indigo-100 text-sm mb-1">Verified</p>
                <p class="text-3xl font-bold">{{ $stats['verified'] }}</p>
            </div>
            <div class="bg-green-500 text-white rounded-lg p-6">
                <p class="text-green-100 text-sm mb-1">Completed</p>
                <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
            </div>
            <div class="bg-red-500 text-white rounded-lg p-6">
                <p class="text-red-100 text-sm mb-1">Rejected</p>
                <p class="text-3xl font-bold">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        {{-- Filter & Export --}}
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800">Filter Laporan</h2>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('staff.reports.index') }}" class="space-y-4">
                    <div class="grid md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                                </option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Surat</label>
                            <select name="letter_type_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Jenis</option>
                                @foreach($letterTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('letter_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t">
                        <div class="flex space-x-2">
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                                <i class="fas fa-filter mr-2"></i> Terapkan Filter
                            </button>
                            <a href="{{ route('staff.reports.index') }}"
                                class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">
                                <i class="fas fa-redo mr-2"></i> Reset
                            </a>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('staff.reports.export.pdf', request()->all()) }}"
                                class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700" target="_blank">
                                <i class="fas fa-file-pdf mr-2"></i> Export PDF
                            </a>
                            <a href="{{ route('staff.reports.export.excel', request()->all()) }}"
                                class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                                <i class="fas fa-file-excel mr-2"></i> Export Excel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Report Table --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800">Data Laporan</h2>
                @if(request()->hasAny(['status', 'letter_type_id', 'start_date', 'end_date']))
                    <p class="text-sm text-gray-600 mt-1">
                        Menampilkan {{ $submissions->total() }} data dari {{ $stats['total'] }} total pengajuan
                    </p>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pengajuan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Pemohon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Ajukan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diverifikasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Disetujui</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($submissions as $index => $submission)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $submissions->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $submission->submission_number }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $submission->user->nik }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $submission->letterType->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $submission->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-sm">{!! get_status_badge($submission->status) !!}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $submission->verifier ? $submission->verifier->name : '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $submission->approver ? $submission->approver->name : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <i class="fas fa-inbox text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500">Tidak ada data yang sesuai dengan filter</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($submissions->hasPages())
                <div class="px-6 py-4 border-t">
                    {{ $submissions->appends(request()->all())->links() }}
                </div>
            @endif
        </div>

        {{-- Summary Info --}}
        @if($submissions->isNotEmpty())
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 text-xl mr-3 mt-1"></i>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-2">Informasi Laporan:</p>
                        <ul class="space-y-1">
                            <li>• Total data yang ditampilkan: <strong>{{ $submissions->total() }}</strong> pengajuan</li>
                            <li>• Periode:
                                @if(request('start_date') || request('end_date'))
                                    {{ request('start_date') ? date('d/m/Y', strtotime(request('start_date'))) : 'Awal' }} -
                                    {{ request('end_date') ? date('d/m/Y', strtotime(request('end_date'))) : 'Akhir' }}
                                @else
                                    Semua Periode
                                @endif
                            </li>
                            <li>• Status: {{ request('status') ? ucfirst(request('status')) : 'Semua Status' }}</li>
                            <li>• Jenis Surat:
                                @if(request('letter_type_id'))
                                    {{ $letterTypes->find(request('letter_type_id'))->name }}
                                @else
                                    Semua Jenis
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection