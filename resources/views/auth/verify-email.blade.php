@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Verify your email</h1>
    <p class="text-sm text-gray-400 mb-6">
        Thanks for signing up! Before getting started, please verify your email address by clicking the link
        we just emailed you. If you didn't receive it, we'll gladly send another.
    </p>

    @if(session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-lg bg-green-900/20 border border-green-800 px-4 py-3 text-sm text-green-300">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="flex items-center justify-between">

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="bg-red-600 text-white font-medium px-4 py-2.5 rounded-lg hover:bg-red-700 text-sm">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-gray-400 hover:text-red-400">
                Log Out
            </button>
        </form>

    </div>

@endsection