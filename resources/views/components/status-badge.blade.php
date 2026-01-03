@props(['status'])

@php
    $statuses = [
        'pending' => ['label' => 'Menunggu', 'color' => 'yellow', 'icon' => 'clock'],
        'verified' => ['label' => 'Diverifikasi', 'color' => 'blue', 'icon' => 'check'],
        'approved' => ['label' => 'Disetujui', 'color' => 'purple', 'icon' => 'check-double'],
        'completed' => ['label' => 'Selesai', 'color' => 'green', 'icon' => 'check-circle'],
        'rejected' => ['label' => 'Ditolak', 'color' => 'red', 'icon' => 'times-circle'],
    ];

    $data = $statuses[$status] ?? ['label' => ucfirst($status), 'color' => 'gray', 'icon' => 'circle'];
@endphp

<span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $data['color'] }}-100 text-{{ $data['color'] }}-800">
    <i class="fas fa-{{ $data['icon'] }}"></i> {{ $data['label'] }}
</span>