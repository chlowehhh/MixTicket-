@extends('layouts.guest')

@section('title', 'Log In')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Welcome back</h1>
    <p class="text-sm text-gray-400 mb-6">Log in to book tickets and manage your events.</p>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-900/20 border border-green-800 px-4 py-3 text-sm text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center text-sm text-gray-400">
                <input type="checkbox" name="remember"
                       class="rounded border-gray-600 text-red-500 focus:ring-red-500 mr-2 bg-gray-800">
                Remember me
            </label>

            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-red-400 hover:text-red-300">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full bg-red-600 text-white font-medium py-2.5 rounded-lg hover:bg-red-700">
            Log In
        </button>

    </form>

    @if(Route::has('register'))
        <p class="text-sm text-gray-500 text-center mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-red-600 font-medium hover:underline">Sign up</a>
        </p>
    @endif

@endsection