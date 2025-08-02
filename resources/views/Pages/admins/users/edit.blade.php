@extends('layouts.admin')

@section('title', 'Edit Users')

@section('content')
    <div class="max-w-4xl mx-auto p-4 bg-base-100 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit User</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="list-disc list-inside">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="username" class="block font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}"
                    class="input input-bordered w-full" disabled />
            </div>

            <div class="mb-6">
                <label for="email" class="block font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                    class="input input-bordered w-full" disabled />
                <input type="hidden" name="email" value="{{ old('email', $user->email) }}" />
            </div>

            <div class="mb-6">
                <label for="phone" class="block font-bold mb-2">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="input input-bordered w-full" disabled />
                <input type="hidden" name="phone" value="{{ old('phone', $user->phone) }}" />
            </div>

            <div class="mb-6">
                <label for="role" class="block font-bold mb-2">Role</label>
                <select id="role" name="role" class="select select-bordered w-full" required>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
