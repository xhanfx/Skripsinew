@extends('layouts.admin')

@section('title', 'Project Management')

@section('content')
    <div class="container mx-auto">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <div class="flex flex-col gap-2 sm:flex-row sm:justify-between sm:items-center mb-4">
                    <h1 class="text-2xl font-bold">Project Management</h1>
                    <a href="{{ route('admin.projects.create') }}"
                        class="btn btn-sm lg:btn lg:btn-md btn-info flex items-center gap-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Project
                    </a>
                </div>

                {{-- Accordion Filter/Search Section --}}
                <div class="collapse collapse-arrow bg-base-200 mb-6">
                    <input type="checkbox" class="collapse-toggle" />
                    <div class="collapse-title text-lg font-medium">
                        Filter & Pencarian
                        @if (request()->hasAny(['search', 'status', 'tipe_acara', 'sort_by', 'sort_direction']))
                            <span class="badge badge-primary ml-2">Filter Aktif</span>
                        @endif
                    </div>
                    <div class="collapse-content">
                        <form method="GET" class="flex flex-col gap-4 pt-4">
                            {{-- Search --}}
                            <input type="text" name="search" placeholder="Cari nama project"
                                value="{{ request('search') }}" class="input input-bordered w-full" />

                            {{-- Status Filter --}}
                            <select name="status" class="select select-bordered w-full">
                                <option value="">Semua status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published
                                </option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived
                                </option>
                            </select>

                            {{-- Tipe Acara Filter --}}
                            <select name="tipe_acara" class="select select-bordered w-full">
                                <option value="">Semua tipe acara</option>
                                <option value="wedding" {{ request('tipe_acara') == 'wedding' ? 'selected' : '' }}>Wedding
                                </option>
                                <option value="seminar" {{ request('tipe_acara') == 'seminar' ? 'selected' : '' }}>Seminar
                                </option>
                                <option value="pesta" {{ request('tipe_acara') == 'pesta' ? 'selected' : '' }}>Pesta
                                </option>
                                <option value="fashion_show"
                                    {{ request('tipe_acara') == 'fashion_show' ? 'selected' : '' }}>
                                    Fashion show</option>
                                <option value="formal" {{ request('tipe_acara') == 'formal' ? 'selected' : '' }}>Formal
                                </option>
                                <option value="exhibition" {{ request('tipe_acara') == 'exhibition' ? 'selected' : '' }}>
                                    Exhibition</option>
                                <option value="lainnya" {{ request('tipe_acara') == 'lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>

                            {{-- Sort By --}}
                            <select name="sort_by" class="select select-bordered w-full">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Waktu
                                    submit</option>
                                <option value="nama_project" {{ request('sort_by') == 'nama_project' ? 'selected' : '' }}>
                                    Nama
                                    Project</option>
                                <option value="tanggal_acara"
                                    {{ request('tanggal_acara') == 'tanggal_acara' ? 'selected' : '' }}>
                                    Tanggal Acara</option>
                            </select>

                            {{-- Sort Direction --}}
                            <select name="sort_direction" class="select select-bordered w-full">
                                <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>
                                    Descending
                                </option>
                                <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Ascending
                                </option>
                            </select>

                            <div class="flex gap-2">
                                <button type="submit" class="btn btn-primary flex-1 font-bold">Filter</button>
                                @if (request()->hasAny(['search', 'status', 'tipe_acara', 'sort_by', 'sort_direction']))
                                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline flex-1">Reset
                                        Filters</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Project</th>
                                <th>Tipe Acara</th>
                                <th>Tanggal Acara</th>
                                <th>Deskripsi</th>
                                <th>Foto Project</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($projects as $project)
                                <tr class="hover:bg-base-300 items-center align-middle">
                                    <td>{{ $project->id }}</td>
                                    <td>{{ $project->nama_project }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $project->tipe_acara)) }}</td>
                                    <td>{{ $project->tanggal_acara->format('d M Y') }}</td>
                                    <td class="min-w-[300px] max-w-[400px]">{{ $project->deskripsi }}</td>
                                    <td class="w-40">
                                        @if ($project->images && count($project->images) > 0)
                                            <label for="modal-toggle-{{ $project->id }}"
                                                class="cursor-pointer flex items-center gap-2">
                                                <img src="{{ Storage::url($project->images[0]->image_path) }}"
                                                    alt="Project Image" class="w-16 h-16 rounded flex-shrink-0" />
                                                @if (count($project->images) > 1)
                                                    <span
                                                        class="badge badge-primary whitespace-nowrap">+{{ count($project->images) - 1 }}</span>
                                                @endif
                                            </label>

                                            <!-- Hidden checkbox for modal toggle -->
                                            <input type="checkbox" id="modal-toggle-{{ $project->id }}"
                                                class="modal-toggle" />

                                            <!-- Modal -->
                                            <div class="modal" role="dialog">
                                                <div class="modal-box relative">
                                                    <label for="modal-toggle-{{ $project->id }}"
                                                        class="btn btn-sm btn-circle absolute right-2 top-2">✕</label>
                                                    <h3 class="font-bold text-lg mb-4">Foto Project</h3>
                                                    <div class="grid grid-cols-3 gap-2">
                                                        @foreach ($project->images as $foto)
                                                            <img src="{{ Storage::url($foto->image_path) }}"
                                                                alt="Foto project" class="rounded w-full" />
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <label class="modal-backdrop"
                                                    for="modal-toggle-{{ $project->id }}">Close</label>
                                            </div>
                                        @else
                                            <span>N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'badge-warning',
                                                'published' => 'badge-primary',
                                            ];
                                        @endphp
                                        <span
                                            class="badge badge-fixed {{ $statusColors[$project->status] ?? 'badge-secondary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="flex gap-2 justify-center items-center">
                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                class="btn btn-sm btn-outline btn-primary">Edit</a>
                                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline btn-error"
                                                    onclick="return confirm('Yakin hapus project ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada project.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
