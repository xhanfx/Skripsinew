@extends('layouts.admin')

@section('title', 'Edit Review')

@section('content')
    <div class="max-w-4xl mx-auto p-4 bg-base-100 rounded shadow mt-8">
        <h1 class="text-2xl font-bold mb-4">Edit Review</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="list-disc list-inside">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block font-bold mb-2">Rating</label>
                <input type="number" class="input input-bordered w-full bg-gray-100" value="{{ $review->rating }}" disabled>
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-2">Komentar</label>
                <textarea name="comment" class="textarea textarea-bordered w-full" rows="4" required>{{ old('comment', $review->comment) }}</textarea>
                @error('comment')
                    <div class="text-error text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-2">Status</label>
                <select name="status" class="select select-bordered w-full">
                    <option value="pending" {{ old('status', $review->status) == 'pending' ? 'selected' : '' }}>Pending
                    </option>
                    <option value="approved" {{ old('status', $review->status) == 'approved' ? 'selected' : '' }}>Approved
                    </option>
                    <option value="rejected" {{ old('status', $review->status) == 'rejected' ? 'selected' : '' }}>Rejected
                    </option>
                </select>
                @error('status')
                    <div class="text-error text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
