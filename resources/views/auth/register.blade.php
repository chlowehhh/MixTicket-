@extends('layouts.guest')

@section('title', 'Sign Up')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Create your account</h1>
    <p class="text-sm text-gray-400 mb-6">Sign up to start booking tickets to your favorite events.</p>

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <button type="submit"
                class="w-full bg-red-600 text-white font-medium py-2.5 rounded-lg hover:bg-red-700">
            Sign Up
        </button>

    </form>

    <p class="text-sm text-gray-500 text-center mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="text-red-400 font-medium hover:text-red-300">Log in</a>
    </p>

@endsection