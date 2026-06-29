@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Forgot your password?</h1>
    <p class="text-sm text-gray-400 mb-6">
        No problem. Enter your email and we'll send you a password reset link.
    </p>

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
        </div>

        <button type="submit"
                class="w-full bg-red-600 text-white font-medium py-2.5 rounded-lg hover:bg-red-700">
            Email Password Reset Link
        </button>

    </form>

    <p class="text-sm text-gray-500 text-center mt-6">
        Remembered it after all?
        <a href="{{ route('login') }}" class="text-red-600 font-medium hover:underline">Back to login</a>
    </p>

@endsection