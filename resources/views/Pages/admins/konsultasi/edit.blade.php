@extends('layouts.admin')

@section('title', 'Edit Konsultasi')

@section('content')
    <div class="max-w-4xl mx-auto p-4 bg-base-100 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Konsultasi</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="list-disc list-inside">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.konsultasi.update', $konsultasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama_project" class="block font-semibold mb-1">Nama Project</label>
                <input type="text" name="nama_project" id="nama_project"
                    value="{{ old('nama_project', $konsultasi->nama_project) }}" class="input input-bordered w-full"
                    required>
            </div>

            <div class="mb-4">
                <label for="tipe_acara" class="block font-semibold mb-1">Tipe Acara</label>
                <select name="tipe_acara" id="tipe_acara" class="input input-bordered w-full" required>
                    <option value="">Pilih tipe acara</option>
                    <option value="wedding" {{ old('tipe_acara', $konsultasi->tipe_acara) == 'wedding' ? 'selected' : '' }}>
                        Wedding</option>
                    <option value="seminar" {{ old('tipe_acara', $konsultasi->tipe_acara) == 'seminar' ? 'selected' : '' }}>
                        Seminar</option>
                    <option value="pesta" {{ old('tipe_acara', $konsultasi->tipe_acara) == 'pesta' ? 'selected' : '' }}>
                        Pesta</option>
                    <option value="formal" {{ old('tipe_acara', $konsultasi->tipe_acara) == 'formal' ? 'selected' : '' }}>
                        Formal</option>
                    <option value="exhibition"
                        {{ old('tipe_acara', $konsultasi->tipe_acara) == 'exhibition' ? 'selected' : '' }}>Exhibition
                    </option>
                    <option value="lainnya" {{ old('tipe_acara', $konsultasi->tipe_acara) == 'lainnya' ? 'selected' : '' }}>
                        Lainnya</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="budget" class="block font-semibold mb-1">Budget (rupiah)</label>
                <input type="text" id="budget_display"
                    class="input input-bordered w-full @error('budget') input-error @enderror"
                    value="{{ old('budget', $konsultasi->budget) ? number_format(old('budget', $konsultasi->budget), 0, ',', '.') : '' }}"
                    placeholder="Contoh: 30.000.000" autocomplete="off" />
                <input type="hidden" name="budget" id="budget" value="{{ old('budget', $konsultasi->budget) }}">
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="textarea textarea-bordered w-full" disabled>{{ old('deskripsi', $konsultasi->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="tanggal_acara" class="block font-semibold mb-1">Tanggal Acara</label>
                <input type="date" name="tanggal_acara" id="tanggal_acara"
                    value="{{ old('tanggal_acara', $konsultasi->tanggal_acara->format('Y-m-d')) }}"
                    class="input input-bordered w-full" required>
            </div>

            <div class="mb-4">
                <label for="ukuran_venue" class="block font-semibold mb-1">Ukuran Venue</label>
                <input type="text" name="ukuran_venue" id="ukuran_venue"
                    value="{{ old('ukuran_venur', $konsultasi->ukuran_venue) }}" class="input input-bordered w-full"
                    required>
            </div>

            <div class="mb-4">
                <label for="tipe_konsultasi" class="block font-semibold mb-1">Tipe Konsultasi</label>
                <select name="tipe_konsultasi" id="tipe_konsultasi" class="select select-bordered w-full" required>
                    <option value="online"
                        {{ old('tipe_konsultasi', $konsultasi->tipe_konsultasi) == 'online' ? 'selected' : '' }}>Online
                    </option>
                    <option value="offline"
                        {{ old('tipe_konsultasi', $konsultasi->tipe_konsultasi) == 'offline' ? 'selected' : '' }}>Offline
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label for="status" class="block font-semibold mb-1">Status</label>
                <select name="status" id="status" class="select select-bordered w-full" required>
                    <option value="pending" {{ old('status', $konsultasi->status) == 'pending' ? 'selected' : '' }}>Pending
                    </option>
                    <option value="approved" {{ old('status', $konsultasi->status) == 'approved' ? 'selected' : '' }}>
                        Approved</option>
                    <option value="rejected" {{ old('status', $konsultasi->status) == 'rejected' ? 'selected' : '' }}>
                        Rejected</option>
                    <option value="on_progress"
                        {{ old('status', $konsultasi->status) == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                    <option value="completed" {{ old('status', $konsultasi->status) == 'completed' ? 'selected' : '' }}>
                        Completed</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
