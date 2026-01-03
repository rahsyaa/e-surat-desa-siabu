@extends('layouts.dashboard')

@section('title', 'Detail Persetujuan Surat')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('kepala-desa.approvals.index') }}" class="text-indigo-600 hover:text-indigo-800">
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
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                                <i class="fas fa-hourglass-half"></i> Menunggu Persetujuan
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pengajuan</p>
                                <p class="font-semibold">{{ $submission->created_at->format('d F Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Diverifikasi Oleh</p>
                                <p class="font-semibold">{{ $submission->verifier->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Verifikasi</p>
                                <p class="font-semibold">{{ $submission->verified_at->format('d F Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Estimasi Selesai</p>
                                <p class="font-semibold">
                                    {{ $submission->created_at->addDays($submission->letterType->processing_days)->format('d F Y') }}
                                </p>
                            </div>
                        </div>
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
                                alt="Avatar" class="h-16 w-16 rounded-full mr-4">
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">{{ $submission->user->name }}</h4>
                                <p class="text-sm text-gray-600">NIK: {{ $submission->user->nik }}</p>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4 pt-4 border-t">
                            <div>
                                <p class="text-sm text-gray-600">Tempat/Tgl Lahir</p>
                                <p class="font-semibold">{{ $submission->user->place_of_birth }},
                                    {{ $submission->user->date_of_birth->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Jenis Kelamin</p>
                                <p class="font-semibold">{{ $submission->user->gender }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Agama</p>
                                <p class="font-semibold">{{ $submission->user->religion }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Pekerjaan</p>
                                <p class="font-semibold">{{ $submission->user->occupation ?? '-' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600">Alamat</p>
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
                            <dl class="space-y-3">
                                @foreach($submission->form_data as $key => $value)
                                    @if(!empty($value))
                                        <div>
                                            <dt class="text-sm text-gray-600">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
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
                            <h3 class="text-lg font-bold text-gray-800">Dokumen Pendukung</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($submission->attachments as $attachment)
                                    <a href="{{ Storage::url($attachment['path']) }}" target="_blank"
                                        class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                                        <i class="fas fa-file-pdf text-red-500 text-2xl mr-3"></i>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $attachment['name'] }}</p>
                                            <p class="text-xs text-gray-500">Klik untuk melihat</p>
                                        </div>
                                        <i class="fas fa-external-link-alt text-gray-400"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                {{-- Approval Action --}}
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Persetujuan</h3>

                    <form action="{{ route('kepala-desa.approvals.approve', $submission->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui surat ini?')">
                        @csrf

                        <button type="submit"
                            class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold mb-3">
                            <i class="fas fa-check-circle mr-2"></i> Setujui Surat
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t">
                        <p class="text-sm text-gray-600 mb-3">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            Dengan menyetujui, surat akan:
                        </p>
                        <ul class="text-xs text-gray-600 space-y-1 ml-6">
                            <li>✓ Mendapat nomor surat resmi</li>
                            <li>✓ Siap untuk dicetak oleh staff</li>
                            <li>✓ Dapat diunduh oleh pemohon setelah selesai</li>
                        </ul>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Timeline</h3>

                    <div class="space-y-4">
                        @foreach($submission->logs()->orderBy('created_at', 'desc')->get() as $log)
                            <div class="flex">
                                <div class="flex-shrink-0 mr-3">
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <i class="fas fa-circle text-indigo-600 text-xs"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $log->action }}</p>
                                    <p class="text-xs text-gray-500">{{ $log->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                                    @if($log->description)
                                        <p class="text-xs text-gray-600 mt-1">{{ $log->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection