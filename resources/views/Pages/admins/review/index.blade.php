@extends('layouts.admin')

@section('title', 'Review Management')

@section('content')
    <div class="container mx-auto">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h1 class="text-2xl font-bold mb-4">Review Management</h1>

                {{-- Accordion Filter/Search Section --}}
                <div class="collapse collapse-arrow bg-base-200 mb-6">
                    <input type="checkbox" class="collapse-toggle" />
                    <div class="collapse-title text-lg font-medium">
                        Filter & Pencarian
                        @if (request()->hasAny(['search', 'status', 'sort', 'direction']))
                            <span class="badge badge-primary ml-2">Filter Aktif</span>
                        @endif
                    </div>
                    <div class="collapse-content">
                        <form method="GET" class="flex flex-col gap-4 pt-4">
                            {{-- Search --}}
                            <input type="text" name="search" placeholder="Cari komentar atau username"
                                value="{{ request('search') }}" class="input input-bordered w-full" />

                            {{-- Status Filter --}}
                            <select name="status" class="select select-bordered w-full">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                            </select>

                            {{-- Sort By --}}
                            <select name="sort" class="select select-bordered w-full">
                                <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Tanggal
                                </option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating</option>
                            </select>

                            {{-- Sort Direction --}}
                            <select name="direction" class="select select-bordered w-full">
                                <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descending
                                </option>
                                <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascending
                                </option>
                            </select>

                            <div class="flex gap-2">
                                <button type="submit" class="btn btn-primary flex-1 font-bold">Filter</button>
                                @if (request()->hasAny(['search', 'status', 'sort', 'direction']))
                                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline flex-1">Reset
                                        Filters</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Review List Table --}}
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Rating</th>
                                <th>Komentar</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr class="hover:bg-base-300">
                                    <td>{{ $review->id }}</td>
                                    <td>{{ $review->username }} - ID: {{ $review->user_id }}</td>
                                    <td>{{ $review->rating }}</td>
                                    <td>{{ $review->comment }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'badge-warning',
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-error',
                                            ];
                                        @endphp
                                        <span
                                            class="badge badge-fixed {{ $statusColors[$review->status] ?? 'badge-secondary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $review->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $review->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.reviews.edit', $review) }}"
                                                class="btn btn-sm btn-outline btn-primary">Edit</a>
                                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                                onsubmit="return confirm('Hapus review ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline btn-error"
                                                    type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-gray-500 py-8">Belum ada review.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
