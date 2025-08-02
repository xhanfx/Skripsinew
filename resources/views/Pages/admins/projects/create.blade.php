@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
    <div class="max-w-4xl mx-auto p-4 bg-base-100 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Tambah Project</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="list-disc list-inside">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="nama_project" class="block font-semibold mb-1">Nama Project</label>
                <input type="text" name="nama_project" id="nama_project" value="{{ old('nama_project') }}"
                    class="input input-bordered w-full" required>
            </div>

            <div class="mb-4">
                <label for="tipe_acara" class="block font-semibold mb-1">Tipe Acara</label>
                <select name="tipe_acara" id="tipe_acara" class="input input-bordered w-full" required>
                    <option value="">Pilih tipe acara</option>
                    <option value="wedding" {{ old('tipe_acara') == 'wedding' ? 'selected' : '' }}>Wedding</option>
                    <option value="seminar" {{ old('tipe_acara') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                    <option value="pesta" {{ old('tipe_acara') == 'pesta' ? 'selected' : '' }}>Pesta</option>
                    <option value="formal" {{ old('tipe_acara') == 'formal' ? 'selected' : '' }}>Formal</option>
                    <option value="exhibition" {{ old('tipe_acara') == 'fashion_show' ? 'selected' : '' }}>Fashion show
                    </option>
                    <option value="fashion_show" {{ old('tipe_acara') == 'exhibition' ? 'selected' : '' }}>Exhibition
                    </option>
                    <option value="other" {{ old('tipe_acara') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="form-control mb-4">
                <label for="images" class="block font-semibold mb-1">Upload Images</label>
                <input type="file" name="images[]" id="images" class="file-input file-input-bordered w-full"
                    multiple />
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="textarea textarea-bordered w-full">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="tanggal_acara" class="block font-semibold mb-1">Tanggal Acara</label>
                <input type="date" name="tanggal_acara" id="tanggal_acara" value="{{ old('tanggal_acara') }}"
                    class="input input-bordered w-full" required>
            </div>

            <div class="mb-4">
                <label for="status" class="block font-semibold mb-1">Status</label>
                <select name="status" id="status" class="select select-bordered w-full" required>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
        </form>
    </div>
@endsection
