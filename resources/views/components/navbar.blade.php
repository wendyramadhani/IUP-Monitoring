<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IUP Monitoring' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50 text-gray-800">
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="flex justify-between items-center px-5 py-3">
            <a href="{{ route('rekap') }}" class="text-xl font-semibold text-gray-800">IUP Monitoring</a>
            
            @auth
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-semibold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="flex flex-col md:block hidden">
                            <span class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</span>
                            <!-- <span class="text-xs text-gray-500">{{ Auth::user()->id }}{{ str_pad(Auth::user()->id, 8, '0', STR_PAD_LEFT) }}@student.its.ac.id</span> -->
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('profile') }}" class="text-sm text-blue-500 px-3 py-2 rounded-md hover:bg-gray-50 transition">Kelola Akun</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-500 px-3 py-2 rounded-md hover:bg-red-50 transition">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login.show') }}" class="text-sm text-blue-500 px-3 py-2 rounded-md hover:bg-gray-50 transition">Login</a>
                </div>
            @endauth
        </div>
    </nav>
    
    <main>
        {{ $slot }}
    </main>
</body>
</html>
