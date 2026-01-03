<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Desa Siabu</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>

<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-800 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex items-center justify-between h-16 px-6 bg-gray-900">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-8"
                        onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'32\' height=\'32\'%3E%3Crect width=\'32\' height=\'32\' fill=\'%234F46E5\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' font-family=\'Arial\' font-size=\'16\' fill=\'white\'%3ED%3C/text%3E%3C/svg%3E'">
                    <span class="text-white font-bold">Desa Siabu</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="px-4 py-4 space-y-2 overflow-y-auto h-[calc(100vh-4rem)]">
                @php
                $role = auth()->user()->role;
                $currentRoute = request()->route()->getName();
                @endphp

                {{-- Dashboard --}}
                <a href="{{ route(str_replace('_', '-', $role) . '.dashboard') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, '.dashboard') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-home w-6"></i>
                    <span>Dashboard</span>
                </a>

                @if($role == 'warga')
                <a href="{{ route('warga.letters.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'letters.index') || str_contains($currentRoute, 'letters.create') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-plus-circle w-6"></i>
                    <span>Ajukan Surat</span>
                </a>
                <a href="{{ route('warga.letters.history') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'letters.history') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-history w-6"></i>
                    <span>Riwayat Surat</span>
                </a>

                @elseif($role == 'staff')
                <a href="{{ route('staff.letters.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'staff.letters') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-file-alt w-6"></i>
                    <span>Kelola Surat</span>
                </a>
                <a href="{{ route('staff.reports.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'reports') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-chart-bar w-6"></i>
                    <span>Laporan</span>
                </a>

                @elseif($role == 'kepala_desa')
                <a href="{{ route('kepala-desa.approvals.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'approvals') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-check-circle w-6"></i>
                    <span>Persetujuan</span>
                </a>

                @elseif($role == 'admin')
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'users') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-users w-6"></i>
                    <span>Kelola User</span>
                </a>
                <a href="{{ route('admin.letter-types.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'letter-types') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-file-invoice w-6"></i>
                    <span>Jenis Surat</span>
                </a>
                <a href="{{ route('admin.village-profile.edit') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'village-profile') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-building w-6"></i>
                    <span>Profil Desa</span>
                </a>
                <a href="{{ route('admin.service-hours.index') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'service-hours') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-clock w-6"></i>
                    <span>Jam Layanan</span>
                </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 {{ str_contains($currentRoute, 'profile') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-user w-6"></i>
                    <span>Profil Saya</span>
                </a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- Top Navigation --}}
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between h-16 px-6">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <div class="flex-1"></div>

                    <div class="flex items-center space-x-4">
                        {{-- User Menu --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                                <img src="{{ auth()->user()->avatar ? Storage::url(auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                    alt="Avatar" class="h-8 w-8 rounded-full">
                                <span class="font-medium hidden md:block">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>

                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                                <div class="px-4 py-2 border-b">
                                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                                        @if(auth()->user()->role === 'admin') bg-red-100 text-red-800
                                        @elseif(auth()->user()->role === 'staff') bg-blue-100 text-blue-800
                                        @elseif(auth()->user()->role === 'kepala_desa') bg-purple-100 text-purple-800
                                        @else bg-green-100 text-green-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                                    </span>
                                </div>
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i> Profil Saya
                                </a>
                                <a href="{{ route('home') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-home mr-2"></i> Ke Beranda
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto">
                @if(session('success'))
                <div class="m-6 bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="m-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
        x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

    @stack('scripts')
</body>

</html>
