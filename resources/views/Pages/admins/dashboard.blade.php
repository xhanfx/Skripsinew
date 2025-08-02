@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Dashboard</h1>
                <p class="text-base-content/70 mt-1">Overview of your projects and consultations</p>
            </div>
        </div>

        <!-- Project Statistics -->
        <div class="space-y-4">
            <h2 class="text-xl font-semibold flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                </svg>
                Project Overview
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Published Projects -->
                <a href="{{ route('admin.projects.index', ['status' => 'published']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-primary/20 hover:border-primary/40 group-hover:scale-[1.02]">
                        <div class="card-body">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Published Projects</h3>
                                    <div class="text-3xl font-bold text-primary mt-2">{{ $publishedProjects }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Postingan</p>
                                </div>
                                <div class="text-primary opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Pending Projects -->
                <a href="{{ route('admin.projects.index', ['status' => 'pending']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-warning/20 hover:border-warning/40 group-hover:scale-[1.02]">
                        <div class="card-body">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Pending Projects</h3>
                                    <div class="text-3xl font-bold text-warning mt-2">{{ $pendingProjects }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Postingan</p>
                                </div>
                                <div class="text-warning opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Archived Projects -->
                <a href="{{ route('admin.projects.index', ['status' => 'archived']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-error/20 hover:border-error/40 group-hover:scale-[1.02]">
                        <div class="card-body">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Archived Projects</h3>
                                    <div class="text-3xl font-bold text-error mt-2">{{ $archivedProjects }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Postingan</p>
                                </div>
                                <div class="text-error opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h18v4H3V3zm0 4l9 6 9-6v10H3V7z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="divider"></div>

        <div class="space-y-4">
            <h2 class="text-xl font-semibold flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>

                Consultation Management
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Row 1: Users, Pending, Approved -->
                <!-- Total Users -->
                <a href="{{ route('admin.users.index') }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-warning/20 hover:border-base/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Total Users</h3>
                                    <div class="text-2xl font-bold mt-2">{{ $userCount }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Akun terdaftar</p>
                                </div>
                                <div class="text-base opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Menunggu Persetujuan -->
                <a href="{{ route('admin.konsultasi.index', ['status' => 'pending']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-warning/20 hover:border-warning/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Menunggu Persetujuan</h3>
                                    <div class="text-2xl font-bold text-warning mt-2">{{ $pendingConsultations }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Projek</p>
                                </div>
                                <div class="text-warning opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Menunggu Konsultasi -->
                <a href="{{ route('admin.konsultasi.index', ['status' => 'approved']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-success/20 hover:border-success/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Menunggu Konsultasi</h3>
                                    <div class="text-2xl font-bold text-success mt-2">{{ $approvedConsultations }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Projek</p>
                                </div>
                                <div class="text-success opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Row 2: On Progress, Completed, Rejected -->
                <!-- Sedang Dikerjakan -->
                <a href="{{ route('admin.konsultasi.index', ['status' => 'on_progress']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-info/20 hover:border-info/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Sedang Dikerjakan</h3>
                                    <div class="text-2xl font-bold text-info mt-2">{{ $onProgressConsultations }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Projek</p>
                                </div>
                                <div class="text-info opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Projek Selesai -->
                <a href="{{ route('admin.konsultasi.index', ['status' => 'completed']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-primary/20 hover:border-primary/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Projek Selesai</h3>
                                    <div class="text-2xl font-bold text-primary mt-2">{{ $completedProjects }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Total</p>
                                </div>
                                <div class="text-primary opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Ditolak -->
                <a href="{{ route('admin.konsultasi.index', ['status' => 'rejected']) }}" class="block group">
                    <div
                        class="card bg-base-100 shadow-md hover:shadow-lg transition-all duration-200 border border-error/20 hover:border-error/40 group-hover:scale-[1.02]">
                        <div class="card-body p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-base-content/70 text-sm font-medium">Ditolak</h3>
                                    <div class="text-2xl font-bold text-error mt-2">{{ $rejectedProjects }}</div>
                                    <p class="text-base-content/60 text-xs mt-1">Projek</p>
                                </div>
                                <div class="text-error opacity-60 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Table Konsultasi terbaru -->
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Daftar Konsultasi Terbaru
                </h2>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Konsultasi ID</th>
                                <th>Username</th>
                                <th>Nama Project</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Acara</th>
                                <th>Waktu Submit</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentConsultations as $item)
                                <tr class="hover:bg-base-200 transition-colors">
                                    <td class="font-mono">{{ $item->id }}</td>
                                    <td>{{ $item->username }} - ID: {{ $item->user_id }}</td>
                                    <td class="font-medium">{{ $item->nama_project }}</td>
                                    <td class="max-w-xs truncate">
                                        {{ $item->deskripsi ?? 'N/A' }}
                                    </td>
                                    <td>{{ $item->tanggal_acara->format('d M Y') }}</td>
                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'badge-warning',
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-error',
                                                'on_progress' => 'badge-info',
                                                'completed' => 'badge-primary',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusColors[$item->status] ?? 'badge-neutral' }}">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-8 text-base-content/60">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 opacity-40" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            Belum ada konsultasi.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
