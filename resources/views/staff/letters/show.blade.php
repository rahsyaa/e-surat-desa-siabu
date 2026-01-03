@extends('layouts.dashboard')

@section('title', 'Detail Surat')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('staff.letters.index') }}" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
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
                            {!! get_status_badge($submission->status) !!}
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pengajuan</p>
                                <p class="font-semibold">{{ $submission->created_at->format('d F Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Waktu Proses</p>
                                <p class="font-semibold">{{ $submission->letterType->processing_days }} hari kerja</p>
                            </div>
                            @if($submission->verified_by)
                                <div>
                                    <p class="text-sm text-gray-600">Diverifikasi Oleh</p>
                                    <p class="font-semibold">{{ $submission->verifier->name }}</p>
                                </div>
                            @endif
                            @if($submission->approved_by)
                                <div>
                                    <p class="text-sm text-gray-600">Disetujui Oleh</p>
                                    <p class="font-semibold">{{ $submission->approver->name }}</p>
                                </div>
                            @endif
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

                {{-- Applicant Info --}}
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-bold text-gray-800">Data Pemohon</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start mb-4">
                            <img src="{{ $submission->user->avatar ? Storage::url($submission->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($submission->user->name) . '&size=100' }}"
                                alt="Avatar" class="h-20 w-20 rounded-full mr-4 border-2 border-gray-200">
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-800">{{ $submission->user->name }}</h4>
                                <p class="text-sm text-gray-600">NIK: {{ $submission->user->nik }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-phone mr-1"></i> {{ $submission->user->phone }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-envelope mr-1"></i> {{ $submission->user->email }}
                                </p>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4 pt-4 border-t">
                            <div>
                                <p class="text-sm text-gray-600">Jenis Kelamin</p>
                                <p class="font-semibold">{{ $submission->user->gender }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tempat/Tgl Lahir</p>
                                <p class="font-semibold">{{ $submission->user->place_of_birth }},
                                    {{ $submission->user->date_of_birth->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Usia</p>
                                <p class="font-semibold">{{ $submission->user->age }} Tahun</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Agama</p>
                                <p class="font-semibold">{{ $submission->user->religion }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Pekerjaan</p>
                                <p class="font-semibold">{{ $submission->user->occupation ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status Perkawinan</p>
                                <p class="font-semibold">{{ $submission->user->marital_status }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600">Alamat Lengkap</p>
                                <p class="font-semibold">{{ $submission->user->full_address }}</p>
                            </div>
                        </div>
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
                            <i class="fas fa-history mr-2"></i> Riwayat Aktivitas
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
                                        <p class="text-xs text-gray-600">Oleh: {{ $log->user->name }}</p>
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

                        @if($submission->status == 'pending')
                            {{-- Verify Button --}}
                            <form action="{{ route('staff.letters.verify', $submission->id) }}" method="POST" class="mb-3">
                                @csrf
                                <button type="submit" onclick="return confirm('Yakin ingin verifikasi surat ini?')"
                                    class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                                    <i class="fas fa-check-circle mr-2"></i> Verifikasi Surat
                                </button>
                            </form>

                            {{-- Reject Button --}}
                            <button onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 font-semibold">
                                <i class="fas fa-times-circle mr-2"></i> Tolak Surat
                            </button>

                        @elseif($submission->status == 'verified')
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <p class="text-sm text-blue-800">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Surat sudah diverifikasi dan menunggu persetujuan Kepala Desa.
                                </p>
                            </div>

                        @elseif($submission->status == 'approved')
                            {{-- Print Button --}}
                            <form action="{{ route('staff.letters.print', $submission->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Generate & Cetak surat sekarang?')"
                                    class="w-full bg-purple-600 text-white py-3 rounded-lg hover:bg-purple-700 font-semibold mb-3">
                                    <i class="fas fa-print mr-2"></i> Generate & Cetak PDF
                                </button>
                            </form>

                        @elseif($submission->status == 'completed')
                            {{-- Download Button --}}
                            @if($submission->generated_file)
                                <a href="{{ Storage::url($submission->generated_file) }}" target="_blank"
                                    class="block w-full bg-indigo-600 text-white text-center py-3 rounded-lg hover:bg-indigo-700 font-semibold mb-3">
                                    <i class="fas fa-download mr-2"></i> Download Surat
                                </a>
                            @endif

                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <p class="text-sm text-green-800">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Surat sudah selesai dan dapat diunduh.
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

                    {{-- Requirements --}}
                    @if($submission->letterType->requirements)
                        <div class="bg-white rounded-lg shadow p-6">
                            <h4 class="font-bold text-gray-800 mb-3">
                                <i class="fas fa-clipboard-list mr-2"></i> Persyaratan
                            </h4>
                            <div class="text-sm text-gray-600 space-y-1">
                                {!! nl2br($submission->letterType->requirements) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Tolak Surat</h3>
                <button onclick="document.getElementById('rejectModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form action="{{ route('staff.letters.reject', $submission->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                    <textarea name="rejection_reason" rows="4" required placeholder="Jelaskan alasan penolakan surat ini..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Tolak Surat
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection