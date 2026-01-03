@extends('layouts.dashboard')

@section('title', 'Kelola Jenis Surat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Kelola Jenis Surat</h1>
        <a href="{{ route('admin.letter-types.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i> Tambah Jenis Surat
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($letterTypes as $type)
        <div class="bg-white rounded-lg shadow hover:shadow-xl transition">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $type->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="text-indigo-600 text-3xl">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>

                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $type->name }}</h3>
                <p class="text-sm text-gray-600 mb-4">Kode: <span class="font-semibold">{{ $type->code }}</span></p>
                
                @if($type->description)
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($type->description, 100) }}</p>
                @endif

                <div class="text-xs text-gray-500 mb-4">
                    <i class="fas fa-clock mr-1"></i> Proses: {{ $type->processing_days }} hari kerja
                </div>

                <div class="flex space-x-2 pt-4 border-t">
                    <a href="{{ route('admin.letter-types.edit', $type->id) }}" 
                       class="flex-1 text-center bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.letter-types.destroy', $type->id) }}" 
                          method="POST" class="flex-1"
                          onsubmit="return confirm('Yakin ingin menghapus jenis surat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-md hover:bg-red-700">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($letterTypes->isEmpty())
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-inbox text-6xl text-gray-400 mb-4"></i>
        <p class="text-gray-500 mb-4">Belum ada jenis surat</p>
        <a href="{{ route('admin.letter-types.create') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i> Tambah Jenis Surat
        </a>
    </div>
    @endif
</div>
@endsection