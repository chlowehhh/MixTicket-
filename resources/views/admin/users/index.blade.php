@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Manage Users</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-red-400 hover:text-red-300">
            &larr; Back to Dashboard
        </a>
    </div>

    <div class="bg-gray-900 rounded-xl border border-gray-800 overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-800 text-left text-gray-400">
                <tr>
                    <th class="px-5 py-3 font-medium">Name</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Role</th>
                    <th class="px-5 py-3 font-medium">Joined</th>
                    <th class="px-5 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($users as $user)
                    <tr>
                        <td class="px-5 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-5 py-3 text-gray-400">{{ $user->email }}</td>
                        <td class="px-5 py-3">
                            @if($user->role === 'admin')
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-red-900/30 text-red-400">Admin</span>
                            @else
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">User</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-gray-400">{{ $user->created_at->format('M j, Y') }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-red-400 hover:text-red-300">
                                Edit
                            </a>

                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete {{ $user->name }}? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-400 hover:text-red-300">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

@endsection