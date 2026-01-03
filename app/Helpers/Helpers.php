<?php


if (!function_exists('format_currency')) {
    function format_currency($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = 'd F Y')
    {
        return \Carbon\Carbon::parse($date)->locale('id')->isoFormat($format);
    }
}

if (!function_exists('get_status_badge')) {
    function get_status_badge($status)
    {
        $badges = [
            'pending' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800"><i class="fas fa-clock"></i> Menunggu</span>',
            'verified' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"><i class="fas fa-check"></i> Diverifikasi</span>',
            'approved' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800"><i class="fas fa-check-double"></i> Disetujui</span>',
            'completed' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"><i class="fas fa-check-circle"></i> Selesai</span>',
            'rejected' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800"><i class="fas fa-times-circle"></i> Ditolak</span>',
        ];

        return $badges[$status] ?? $status;
    }
}

if (!function_exists('get_role_badge')) {
    function get_role_badge($role)
    {
        $badges = [
            'admin' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Admin</span>',
            'staff' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Staff</span>',
            'kepala_desa' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Kepala Desa</span>',
            'warga' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Warga</span>',
        ];

        return $badges[$role] ?? $role;
    }
}