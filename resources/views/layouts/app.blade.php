<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel Auth' }}</title>
    @vite('resources/css/app.css')
  <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="font-bold text-lg">HEA</a>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="mr-4">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mr-4">Login</a>
              
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center">
        <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-6">
            @yield('content')
        </div>
    </main>

    <footer class="bg-gray-200 text-center p-3 mt-6">
        <p class="text-sm text-gray-600">© {{ date('Y') }} Monoarul Islam. All rights reserved.</p>
    </footer>
</body>
</html>