@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <div class="max-w-lg mx-auto">

        <h1 class="text-2xl font-bold mb-6">Edit User</h1>

        @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6 bg-gray-900 rounded-xl border border-gray-800 p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Role</label>
                <select name="role" required
                        class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500"
                        @if($user->id === auth()->id()) disabled @endif>
                    <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>

                @if($user->id === auth()->id())
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <p class="text-xs text-gray-400 mt-1">You can't change your own role.</p>
                @endif
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Save Changes
                </button>
            </div>

        </form>
    </div>

@endsection