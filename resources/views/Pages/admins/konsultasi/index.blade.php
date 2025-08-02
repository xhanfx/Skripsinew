@extends('layouts.admin')

@section('title', 'Konsultasi Management')

@section('content')
    <div class="container mx-auto">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h1 class="text-2xl font-bold mb-4">Konsultasi Management</h1>

                {{-- Accordion Filter/Search Section --}}
                <div class="collapse collapse-arrow bg-base-200 mb-6 rounded-lg">
                    <input type="checkbox" class="collapse-toggle" />
                    <div class="collapse-title text-lg font-medium">
                        Filter & Pencarian
                        @if (request()->hasAny(['search', 'status', 'tipe_konsultasi', 'sort_by', 'sort_direction']))
                            <span class="badge badge-primary ml-2">Filter Aktif</span>
                        @endif
                    </div>
                    <div class="collapse-content">
                        <form method="GET" class="flex flex-col gap-4 pt-4">
                            {{-- Search --}}
                            <input type="text" name="search" placeholder="Cari nama project atau username"
                                value="{{ request('search') }}" class="input input-bordered w-full" />

                            {{-- Status Filter --}}
                            <select name="status" class="select select-bordered w-full">
                                <option value="">Semua status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                                <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On
                                    Progress</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                                </option>
                            </select>

                            {{-- Tipe Konsultasi Filter --}}
                            <select name="tipe_konsultasi" class="select select-bordered w-full">
                                <option value="">Semua tipe konsul</option>
                                <option value="online" {{ request('tipe_konsultasi') == 'online' ? 'selected' : '' }}>Online
                                </option>
                                <option value="offline" {{ request('tipe_konsultasi') == 'offline' ? 'selected' : '' }}>
                                    Offline
                                </option>
                            </select>

                            {{-- Sort By --}}
                            <select name="sort_by" class="select select-bordered w-full">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Waktu
                                    submit</option>
                                <option value="nama_project" {{ request('sort_by') == 'nama_project' ? 'selected' : '' }}>
                                    Nama project</option>
                                <option value="tanggal_acara"
                                    {{ request('sort_by') == 'tanggal_acara' ? 'selected' : '' }}>
                                    Tanggal acara</option>
                                <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status
                                </option>
                            </select>

                            {{-- Tipe Acara Filter --}}
                            <select name="tipe_acara" class="select select-bordered w-full">
                                <option value="">Semua tipe acara</option>
                                <option value="wedding" {{ request('tipe_acara') == 'wedding' ? 'selected' : '' }}>Wedding
                                </option>
                                <option value="seminar" {{ request('tipe_acara') == 'seminar' ? 'selected' : '' }}>
                                    Seminar</option>
                                <option value="pesta" {{ request('tipe_acara') == 'pesta' ? 'selected' : '' }}>Pesta
                                </option>
                                <option value="formal" {{ request('tipe_acara') == 'formal' ? 'selected' : '' }}>
                                    Formal</option>
                                <option value="exhibition" {{ request('tipe_acara') == 'exhibition' ? 'selected' : '' }}>
                                    Exhibition</option>
                                <option value="lainnya" {{ request('tipe_acara') == 'lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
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
                                @if (request()->hasAny(['search', 'status', 'tipe_konsultasi', 'sort_by', 'sort_direction']))
                                    <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-outline flex-1">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>ID Konsultasi</th>
                                <th>Username</th>
                                <th>Nama Project</th>
                                <th>Tipe Acara</th>
                                <th>Budget</th>
                                <th>Referensi Foto</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Acara</th>
                                <th>Ukuran Venue</th>
                                <th>Tipe Konsultasi</th>
                                <th>Status</th>
                                <th>Waktu Submit</th>
                                <th>Actions</th>
                                <th>WhatsApp</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($konsultasi as $item)
                                <tr class="hover:bg-base-300 items-center align-middle">
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->username }} - ID: {{ $item->user_id }}</td>
                                    <td>{{ $item->nama_project }}</td>
                                    <td>{{ $item->tipe_acara }}</td>
                                    <td>{{ number_format($item->budget, 0, ',', '.') }}</td>
                                    <td class="w-40">
                                        @if ($item->referensiFoto && count($item->referensiFoto) > 0)
                                            <label for="modal-toggle-{{ $item->id }}"
                                                class="cursor-pointer flex items-center gap-2">
                                                <img src="{{ Storage::url($item->referensiFoto[0]->path) }}"
                                                    alt="Reference Image" class="w-16 h-16 rounded flex-shrink-0" />
                                                @if (count($item->referensiFoto) > 1)
                                                    <span
                                                        class="badge badge-primary whitespace-nowrap">+{{ count($item->referensiFoto) - 1 }}</span>
                                                @endif
                                            </label>

                                            <!-- Hidden checkbox for modal toggle -->
                                            <input type="checkbox" id="modal-toggle-{{ $item->id }}"
                                                class="modal-toggle" />

                                            <!-- Modal -->
                                            <div class="modal" role="dialog">
                                                <div class="modal-box relative">
                                                    <label for="modal-toggle-{{ $item->id }}"
                                                        class="btn btn-sm btn-circle absolute right-2 top-2">✕</label>
                                                    <h3 class="font-bold text-lg mb-4">Referensi Foto</h3>
                                                    <div class="grid grid-cols-3 gap-2">
                                                        @foreach ($item->referensiFoto as $foto)
                                                            <img src="{{ Storage::url($foto->path) }}" alt="Referensi Foto"
                                                                class="rounded w-full" />
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <label class="modal-backdrop"
                                                    for="modal-toggle-{{ $item->id }}">Close</label>
                                            </div>
                                        @else
                                            <span>N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $item->deskripsi ?? 'N/A' }}
                                    </td>
                                    <td>{{ $item->tanggal_acara->format('d M Y') }}</td>
                                    <td>{{ $item->ukuran_venue ?? '-' }}</td>
                                    <td>
                                        @if ($item->tipe_konsultasi === 'online')
                                            <span class="badge badge-outline badge-accent">
                                                {{ ucfirst($item->tipe_konsultasi) }}
                                            </span>
                                        @else
                                            <span class="badge badge-dash badge-accent">
                                                {{ ucfirst($item->tipe_konsultasi) }}
                                            </span>
                                        @endif
                                    </td>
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
                                        <span
                                            class="badge badge-fixed {{ $statusColors[$item->status] ?? 'badge-secondary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                    <td class="text-center align-middle">
                                        <div class="flex gap-2 justify-center items-center">
                                            <a href="{{ route('admin.konsultasi.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline btn-primary">Edit</a>
                                            <form action="{{ route('admin.konsultasi.destroy', $item->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline btn-error"
                                                    onclick="return confirm('Hapus konsultasi ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($item->user && $item->user->phone)
                                            @php
                                                $phone = preg_replace('/[^0-9]/', '', $item->user->phone);
                                                if (substr($phone, 0, 1) === '0') {
                                                    $phone = '62' . substr($phone, 1);
                                                }
                                            @endphp
                                            <a href="https://wa.me/{{ $phone }}" target="_blank"
                                                class="btn btn-success btn-sm">
                                                Chat
                                            </a>
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">Belum ada konsultasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $konsultasi->links() }}
    </div>
@endsection
