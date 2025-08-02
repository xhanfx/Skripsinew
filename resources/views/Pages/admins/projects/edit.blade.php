@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
    <div class="max-w-4xl mx-auto p-4 bg-base-100 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Project</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="list-disc list-inside">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama_project" class="block font-semibold mb-1">Nama Project</label>
                <input type="text" name="nama_project" id="nama_project"
                    value="{{ old('nama_project', $project->nama_project) }}" class="input input-bordered w-full" required>
            </div>

            <div class="mb-4">
                <label for="tipe_acara" class="block font-semibold mb-1">Tipe Acara</label>
                <select name="tipe_acara" id="tipe_acara" class="select select-bordered w-full" required>
                    <option value="wedding" {{ old('tipe_acara', $project->tipe_acara) == 'wedding' ? 'selected' : '' }}>
                        Wedding</option>
                    <option value="seminar" {{ old('tipe_acara', $project->tipe_acara) == 'seminar' ? 'selected' : '' }}>
                        Seminar</option>
                    <option value="pesta" {{ old('tipe_acara', $project->tipe_acara) == 'pesta' ? 'selected' : '' }}>Pesta
                    </option>
                    <option value="formal" {{ old('tipe_acara', $project->tipe_acara) == 'formal' ? 'selected' : '' }}>
                        Formal</option>
                    <option value="exhibition"
                        {{ old('tipe_acara', $project->tipe_acara) == 'exhibition' ? 'selected' : '' }}>Exhibition</option>
                    <option value="fashion_show"
                        {{ old('tipe_acara', $project->tipe_acara) == 'fashion_show' ? 'selected' : '' }}>Fashion Show
                    </option>
                    <option value="other" {{ old('tipe_acara', $project->tipe_acara) == 'other' ? 'selected' : '' }}>Other
                    </option>
                </select>
            </div>

            <div class="mb-4 ">
                <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="textarea textarea-bordered w-full">{{ old('deskripsi', $project->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="tanggal_acara" class="block font-semibold mb-1">Tanggal Acara</label>
                <input type="date" name="tanggal_acara" id="tanggal_acara"
                    value="{{ old('tanggal_acara', $project->tanggal_acara ? \Carbon\Carbon::parse($project->tanggal_acara)->format('Y-m-d') : '') }}"
                    class="input input-bordered w-full" required>
            </div>

            <div class="mb-4">
                <label for="status" class="block font-semibold mb-1">Status</label>
                <select name="status" id="status" class="select select-bordered w-full" required>
                    <option value="pending" {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>Pending
                    </option>
                    <option value="published" {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>
                        Published</option>
                    <option value="archived" {{ old('status', $project->status) == 'archived' ? 'selected' : '' }}>Archived
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label for="images" class="block font-semibold mb-1">Edit Foto (opsional)</label>
                <input type="file" name="images[]" id="images" class="file-input file-input-bordered w-full" multiple>
                <label class="label text-sm">centang jika ingin menghapus foto</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($project->images as $image)
                        <div class="relative inline-block">
                            <img src="{{ Storage::url($image->image_path) }}" alt="Project Image"
                                class="w-24 h-24 object-cover rounded">
                            <label class="absolute top-0 left-0 bg-base-100 bg-opacity-40 px-1 rounded">
                                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                <span class="text-xs">Hapus</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
