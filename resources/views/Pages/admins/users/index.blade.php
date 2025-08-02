@extends('layouts.admin')

@section('content')
    <div class="container mx-auto">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h1 class="text-2xl font-bold mb-4">User Management</h1>

                {{-- Accordion Filter/Search Section --}}
                <div class="collapse collapse-arrow bg-base-200 mb-6 rounded-lg">
                    <input type="checkbox" class="collapse-toggle" />
                    <div class="collapse-title text-lg font-medium">
                        Filter & Pencarian
                        @if (request()->hasAny(['search', 'role', 'sort_by', 'sort_direction']))
                            <span class="badge badge-primary ml-2">Filter Aktif</span>
                        @endif
                    </div>
                    <div class="collapse-content">
                        <form method="GET" class="flex flex-col gap-4 pt-4">
                            {{-- Search --}}
                            <input type="text" name="search" placeholder="Cari user" value="{{ request('search') }}"
                                class="input input-bordered w-full" />

                            {{-- Role Filter --}}
                            <select name="role" class="select select-bordered w-full">
                                <option value="">All Roles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                            </select>

                            {{-- Sort --}}
                            <select name="sort_by" class="select select-bordered w-full">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date
                                    Created</option>
                                <option value="username" {{ request('sort_by') == 'username' ? 'selected' : '' }}>Username
                                </option>
                                <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Email</option>
                                <option value="role" {{ request('sort_by') == 'role' ? 'selected' : '' }}>Role</option>
                            </select>

                            <select name="sort_direction" class="select select-bordered w-full">
                                <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Ascending
                                </option>
                                <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>
                                    Descending
                                </option>
                            </select>

                            <div class="flex gap-2">
                                <button type="submit" class="btn btn-primary flex-1 font-bold">Filter</button>
                                @if (request()->hasAny(['search', 'role', 'sort_by', 'sort_direction']))
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline flex-1">
                                        Reset Filters
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Table Section --}}
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="hover:bg-base-300">
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>
                                        <span class="badge badge-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-sm btn-outline btn-primary">Edit</a>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline btn-error"
                                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">No users found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $users->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
