@extends('layouts.dashboard')

@section('title', 'Dashboard Staff')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Staff</h1>

        {{-- Stats Cards --}}
        <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-blue-100 text-xs mb-1">Total Pengajuan</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['total_submissions'] }}</p>
                    <i class="fas fa-file-alt text-2xl opacity-50"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-yellow-100 text-xs mb-1">Menunggu</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['pending'] }}</p>
                    <i class="fas fa-clock text-2xl opacity-50"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-indigo-100 text-xs mb-1">Diverifikasi</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['verified'] }}</p>
                    <i class="fas fa-check text-2xl opacity-50"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-purple-100 text-xs mb-1">Disetujui</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['approved'] }}</p>
                    <i class="fas fa-check-double text-2xl opacity-50"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-green-100 text-xs mb-1">Selesai</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['completed'] }}</p>
                    <i class="fas fa-check-circle text-2xl opacity-50"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg shadow-lg p-6 text-white">
                <div class="text-center">
                    <p class="text-red-100 text-xs mb-1">Ditolak</p>
                    <p class="text-3xl font-bold mb-1">{{ $stats['rejected'] }}</p>
                    <i class="fas fa-times-circle text-2xl opacity-50"></i>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Menu Cepat</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <a href="{{ route('staff.letters.index', ['status' => 'pending']) }}"
                    class="bg-yellow-500 text-white p-4 rounded-lg hover:bg-yellow-600 transition text-center group">
                    <i class="fas fa-clipboard-list text-3xl mb-2 group-hover:scale-110 transition"></i>
                    <p class="font-semibold">Verifikasi Surat</p>
                    @if($stats['pending'] > 0)
                        <span class="inline-block mt-2 bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $stats['pending'] }} Baru
                        </span>
                    @endif
                </a>

                <a href="{{ route('staff.letters.index', ['status' => 'approved']) }}"
                    class="bg-purple-500 text-white p-4 rounded-lg hover:bg-purple-600 transition text-center group">
                    <i class="fas fa-print text-3xl mb-2 group-hover:scale-110 transition"></i>
                    <p class="font-semibold">Cetak Surat</p>
                    @if($stats['approved'] > 0)
                        <span class="inline-block mt-2 bg-white text-purple-600 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $stats['approved'] }} Siap
                        </span>
                    @endif
                </a>

                <a href="{{ route('staff.reports.index') }}"
                    class="bg-indigo-600 text-white p-4 rounded-lg hover:bg-indigo-700 transition text-center group">
                    <i class="fas fa-chart-bar text-3xl mb-2 group-hover:scale-110 transition"></i>
                    <p class="font-semibold">Laporan</p>
                </a>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            {{-- Recent Submissions --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800">Pengajuan Terbaru</h2>
                    <a href="{{ route('staff.letters.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentSubmissions as $submission)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $submission->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $submission->letterType->name }}</td>
                                    <td class="px-6 py-4 text-sm">{!! get_status_badge($submission->status) !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Letter Type Statistics --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Statistik Jenis Surat</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($letterTypeStats as $stat)
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-gray-700">{{ $stat->letterType->name }}</span>
                                    <span class="text-sm font-bold text-gray-900">{{ $stat->count }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full"
                                        style="width: {{ ($stat->count / $stats['total_submissions']) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Monthly Chart --}}
        @if($chartData->isNotEmpty())
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Grafik Pengajuan Bulanan ({{ date('Y') }})</h2>
                <canvas id="monthlyChart" height="80"></canvas>
            </div>
        @endif
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            @if($chartData->isNotEmpty())
                const ctx = document.getElementById('monthlyChart');
                const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Oct', 'Nov', 'Des'];

                const chartData = {!! json_encode($chartData) !!};
                const labels = chartData.map(d => monthNames[d.month - 1]);
                const data = chartData.map(d => d.count);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Pengajuan',
                            data: data,
                            borderColor: 'rgb(79, 70, 229)',
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            @endif
        </script>
    @endpush
@endsection