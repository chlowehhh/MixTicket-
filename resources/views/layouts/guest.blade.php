<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MixTicket') | MixTicket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex flex-col">

    <nav class="bg-gray-900 border-b border-gray-800">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-red-500">
                    MixTicket
                </a>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-red-500">Log In</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md bg-gray-900 rounded-2xl border border-gray-800 shadow-sm p-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-gray-900 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} MixTicket. Mico Carandang.
        </div>
    </footer>

</body>
</html>
