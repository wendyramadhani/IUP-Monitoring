<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IUP Monitoring')</title>

    @vite('resources/css/app.css')
</head>

<body>
    @if (session('success'))
        <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <header>
        <nav>
            <h1>
                <a href="">IUP Monitoring</a>
            </h1>

            @guest
                <a href="" class="btn">Login</a>
            @endguest

            @auth
                <span class="border-r-2 pr-5">
                    Hi there, {{ Auth::user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn">Logout</button>
                </form>
            @endauth
        </nav>
    </header>

    @auth
        <div class="flex">
            <aside class="w-64">
                @include('components.sidebar')
            </aside>

            <main class="flex-1 bg-gray-50 min-h-screen">
                @yield('content')
            </main>
        </div>
    @else
        <main class="container">
            @yield('content')
        </main>
    @endauth
</body>

</html>
