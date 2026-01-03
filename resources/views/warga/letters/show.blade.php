{{-- File: resources/views/warga/letters/show.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('warga.letters.history') }}" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Letter Info --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $submission->letterType->name }}</h2>
                            <p class="text-sm text-gray-500 mt-1">{{ $submission->submission_number }}</p>
                        </div>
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
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pengajuan</p>
                            <p class="font-semibold">{{ $submission->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Estimasi Waktu Proses</p>
                            <p class="font-semibold">{{ $submission->letterType->processing_days }} hari kerja</p>
                        </div>
                        @if($submission->letter_number)
                        <div>
                            <p class="text-sm text-gray-600">Nomor Surat</p>
                            <p class="font-semibold">{{ $submission->letter_number }}</p>
                        </div>
                        @endif
                    </div>

                    @if($submission->status == 'rejected')
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm font-medium text-red-800 mb-1">Alasan Penolakan:</p>
                        <p class="text-sm text-red-600">{{ $submission->rejection_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Form Data --}}
            @if(!empty($submission->form_data))
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800">Detail Pengajuan</h3>
                </div>
                <div class="p-6">
                    <dl class="grid md:grid-cols-2 gap-4">
                        @foreach($submission->form_data as $key => $value)
                        @if(!empty($value))
                        <div class="bg-gray-50 p-3 rounded">
                            <dt class="text-xs text-gray-600 uppercase mb-1">{{ ucwords(str_replace('_', ' ', $key)) }}
                            </dt>
                            <dd class="font-semibold text-gray-900">{{ $value }}</dd>
                        </div>
                        @endif
                        @endforeach
                    </dl>
                </div>
            </div>
            @endif

            {{-- Attachments --}}
            @if(!empty($submission->attachments))
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fas fa-paperclip mr-2"></i> Dokumen Pendukung
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-4">
                        @foreach($submission->attachments as $attachment)
                        <a href="{{ Storage::url($attachment['path']) }}" target="_blank"
                            class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-indigo-500 hover:bg-indigo-50 transition group">
                            <div class="flex-shrink-0 mr-3">
                                <div
                                    class="h-12 w-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition">
                                    <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment['name'] }}</p>
                                <p class="text-xs text-gray-500">Klik untuk melihat</p>
                            </div>
                            <i
                                class="fas fa-external-link-alt text-gray-400 group-hover:text-indigo-600 transition"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Timeline / Logs --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fas fa-history mr-2"></i> Riwayat Status
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($submission->logs()->orderBy('created_at', 'desc')->get() as $log)
                        <div class="flex">
                            <div class="flex-shrink-0 mr-4">
                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <i class="fas fa-circle text-indigo-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="flex-1 bg-gray-50 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ $log->action }}</p>
                                    <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-gray-600">Oleh: {{ $log->user->name }} - {{ $log->user->role }}
                                </p>
                                @if($log->description)
                                <p class="text-sm text-gray-700 mt-2">{{ $log->description }}</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-1">{{ $log->created_at->format('d F Y H:i:s') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Actions --}}
        <div class="lg:col-span-1">
            <div class="space-y-6 sticky top-6">
                {{-- Action Buttons --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi</h3>

                    @if($submission->status == 'completed' && $submission->generated_file)
                    <a href="{{ route('warga.letters.download', $submission->id) }}"
                        class="block w-full bg-green-600 text-white text-center py-3 rounded-lg hover:bg-green-700 font-semibold mb-3">
                        <i class="fas fa-download mr-2"></i> Download Surat
                    </a>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>
                            Surat Anda telah selesai diproses. Silakan unduh dokumen.
                        </p>
                    </div>
                    @elseif($submission->status == 'rejected')
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-sm text-red-800">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Maaf, pengajuan Anda ditolak. Silakan ajukan ulang dengan memperbaiki data/dokumen yang
                            diminta.
                        </p>
                    </div>
                    @else
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            Pengajuan sedang diproses. Mohon menunggu update status selanjutnya.
                        </p>
                    </div>
                    @endif
                </div>

                {{-- Info Card --}}
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow p-6 text-white">
                    <h4 class="font-bold mb-3">Informasi Status</h4>
                    <div class="space-y-2 text-sm">
                        @if($submission->status == 'pending')
                        <p><i class="fas fa-circle text-yellow-300 mr-2"></i> Menunggu verifikasi staff</p>
                        @elseif($submission->status == 'verified')
                        <p><i class="fas fa-circle text-blue-300 mr-2"></i> Menunggu approval kepala desa</p>
                        @elseif($submission->status == 'approved')
                        <p><i class="fas fa-circle text-purple-300 mr-2"></i> Siap untuk dicetak</p>
                        @elseif($submission->status == 'completed')
                        <p><i class="fas fa-circle text-green-300 mr-2"></i> Proses selesai</p>
                        @else
                        <p><i class="fas fa-circle text-red-300 mr-2"></i> Surat ditolak</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection