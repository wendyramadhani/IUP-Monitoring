<div class="bg-white p-5 shadow-md min-h-[calc(103vh-80px)] h-full border-r border-gray-200">
    <ul class="list-none m-0 p-0">
        @if (Auth::check() && Auth::user()->role === 'super_admin')
            <li class="mb-2">
                <a href="{{ route('dashboard') }}"
                    class="no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500 {{ request()->routeIs('dashboard') ? 'text-black font-bold' : 'text-gray-500' }}">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('users.index') }}"
                    class="no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500 {{ request()->routeIs('users.*') ? 'text-black font-bold' : 'text-gray-500' }}">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                        </path>
                    </svg>
                    Manajemen Pengguna
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('rekap') }}"
                    class="no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500 {{ request()->routeIs('rekap') ? 'text-black font-bold' : 'text-gray-500' }}">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2">
                        </path>
                    </svg>
                    Rekap Data
                </a>
            </li>
        @endif

        @if (Auth::check() && Auth::user()->role === 'admin_prodi')
            <li class="mb-2">
                <a href="{{ route('dashboard') }}"
                    class="no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500 {{ request()->routeIs('dashboard') ? 'text-black font-bold' : 'text-gray-500' }}">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('rekap') }}"
                    class="no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500 {{ request()->routeIs('rekap') ? 'text-black font-bold' : 'text-gray-500' }}">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Rekap Program
                </a>
            </li>
            <li class="mb-2">
                <a href="#"
                    class="text-gray-500 no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Input Data IEO
                </a>
            </li>
        @endif

        @if (Auth::check())
            <li class="mb-2 mt-8 pt-4 border-t border-gray-200">
                <a href="{{ route('profile') }}"
                    class="text-gray-500 no-underline text-sm py-2 block transition-colors duration-200 hover:text-blue-500">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profil Saya
                </a>
            </li>
        @endif
    </ul>
</div>
