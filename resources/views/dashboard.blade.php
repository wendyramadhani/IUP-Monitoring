<x-navbar title="Dashboard - IUP Monitoring">
    <div class="flex">
        <!-- Left Sidebar -->
        <div class="w-[180px] flex-shrink-0">
            <x-sidebar />
        </div>

        <!-- Main Content -->
        <div class="flex-grow">
            <div class="bg-white p-6 m-5 rounded-lg shadow-sm">
                <div class="mb-6">
                    <h2 class="py-5 text-xl font-semibold text-gray-800 mb-1">Dashboard</h2>
                    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}</p>
                </div>

                <!-- Role-based Content -->
                @if (Auth::user()->isSuperAdmin())
                    <!-- Super Admin Dashboard Content -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- User Management Card -->
                        <div
                            class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-blue-100">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-8.5a6 6 0 00-13 0">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Manajemen Pengguna</h3>
                                    <p class="text-sm text-gray-600">Kelola Admin Prodi</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <p class="text-2xl font-bold text-gray-800">
                                    {{ App\Models\User::where('role', 'admin_prodi')->count() }}</p>
                                <p class="text-sm text-gray-600">Admin Prodi Terdaftar</p>
                            </div>
                            <a href="{{ route('users.index') }}"
                                class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                                Kelola Pengguna
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Rekap Data Card -->
                        <div
                            class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-green-100">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Data Rekap</h3>
                                    <p class="text-sm text-gray-600">Monitor semua data</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <p class="text-2xl font-bold text-gray-800">{{ App\Models\RekapData::count() }}</p>
                                <p class="text-sm text-gray-600">Total Data Rekap</p>
                            </div>
                            <a href="{{ route('rekap') }}"
                                class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                                Lihat Data
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Departments Card -->
                        <div
                            class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-purple-100">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Departemen ITS</h3>
                                    <p class="text-sm text-gray-600">Total departemen</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <p class="text-2xl font-bold text-gray-800">{{ App\Models\Department::count() }}</p>
                                <p class="text-sm text-gray-600">Departemen Terdaftar</p>
                            </div>
                            <span class="inline-flex items-center text-purple-600 font-medium">
                                Sistem Terintegrasi
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                @else
                    <!-- Admin Prodi Dashboard Content -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Department Info Card -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-blue-100">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Departemen Anda</h3>
                                    <p class="text-sm text-gray-600">
                                        {{ Auth::user()->department ? Auth::user()->department->name : 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>
                            @if (Auth::user()->department)
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600">Fakultas: <span
                                            class="font-medium">{{ Auth::user()->department->faculty }}</span></p>
                                </div>
                            @endif
                        </div>

                        <!-- Rekap Data Card -->
                        <div
                            class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-green-100">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Data Rekap</h3>
                                    <p class="text-sm text-gray-600">Kelola data departemen</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <p class="text-2xl font-bold text-gray-800">
                                    {{ Auth::user()->department_id ? App\Models\RekapData::where('department_id', Auth::user()->department_id)->count() : 0 }}
                                </p>
                                <p class="text-sm text-gray-600">Data Rekap Departemen</p>
                            </div>
                            <a href="{{ route('rekap') }}"
                                class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                                Kelola Data
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Quick Info -->
                <div class="mt-8 bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-yellow-100">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-700">
                                <span class="font-medium">Role:</span>
                                {{ Auth::user()->getRoleLabel() }}
                                @if (Auth::user()->isAdminProdi() && Auth::user()->department)
                                    - {{ Auth::user()->department->name }}
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">Last login: {{ now()->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-navbar>
