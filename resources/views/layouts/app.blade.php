<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MixTicket') | MixTicket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex flex-col">

    <nav class="bg-gray-900 border-b border-gray-800">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-red-500">
                    MixTicket
                </a>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('events.index') }}" class="text-sm font-medium text-gray-300 hover:text-red-500">Events</a>
                    @auth
                        <a href="{{ route('bookings.index') }}" class="text-sm font-medium text-gray-300 hover:text-red-500">My Tickets</a>
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-300 hover:text-red-500">Dashboard</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-red-500 hover:text-red-400">Admin</a>
                        @endif

                        {{-- Account dropdown --}}
                        <div class="relative" x-data="{ open: false }" @click.away="open = false" @keydown.escape.window="open = false">
                            <button @click="open = !open" class="flex items-center gap-1.5 text-sm font-medium text-gray-300 hover:text-red-500 focus:outline-none" aria-haspopup="true" :aria-expanded="open">
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                                     class="w-7 h-7 rounded-full object-cover border border-gray-700">
                                <svg class="w-4 h-4 transition-transform duration-150" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-gray-900 rounded-lg border border-gray-800 shadow-lg z-50 origin-top-right"
                                 style="display: none;">

                                {{-- Role badge --}}
                                <div class="px-4 py-2.5">
                                    <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ auth()->user()->isAdmin() ? 'bg-red-900/30 text-red-400' : 'bg-gray-800 text-gray-400' }}">
                                        {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                                    </span>
                                </div>

                                <hr class="border-gray-800">

                                {{-- Profile settings --}}
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-gray-100">Profile settings</a>

                                {{-- Log out --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-900/20 hover:text-red-300 border-t border-gray-800">Log out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-red-500">Log In</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1">
        <div class="max-w-6xl mx-auto px-4 py-8">
            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-900/20 border border-green-800 px-4 py-3 text-sm text-green-300">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
                    {{ session('error') }}
                </div>
            @endif
            @isset($slot)
                {{ $slot }}
            @endisset
            @yield('content')
        </div>
    </main>

    <footer class="bg-gray-900 border-t border-gray-800 mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} MixTicket. Mico Carandang.
        </div>
    </footer>

</body>
</html>
