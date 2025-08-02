@extends('layouts.master')

@section('title', 'Reviews - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Reviews</h1>
                <p class="max-w-2xl text-lg">Pendapat mereka yang menggunakan jasa kami</p>
            </div>
        </div>
    </div>

    {{-- Reviews Grid --}}
    <div class="bg-base-100 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($reviews as $review)
                    <div class="card bg-base-100 shadow-xl">
                        <div class="card-body">
                            <div class="flex items-center mb-4">
                                <div class="avatar">
                                    <div
                                        class="w-12 h-12 rounded-full overflow-hidden bg-gray-300 flex items-center justify-center text-xl font-bold text-white text-center">
                                        @if ($review->user && $review->user->avatar)
                                            <img src="{{ $review->user->avatar }}" alt="Avatar"
                                                class="object-cover w-full h-full" />
                                        @elseif($review->user)
                                            <span
                                                class="flex items-center justify-center w-full h-full">{{ strtoupper(substr($review->user->username, 0, 1)) }}</span>
                                        @else
                                            ?
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold">{{ $review->user->username ?? '-' }}</h4>
                                    <div class="flex items-center">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-orange-400' : 'text-gray-300' }}"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.38-2.454a1 1 0 00-1.175 0l-3.38 2.454c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p>"{{ $review->comment }}"</p>
                            <div class="card-actions justify-end mt-4">
                                <span class="text-sm opacity-70">{{ $review->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex justify-center items-center w-full h-32">
                        <span class="text-center text-md">Belum ada review.</span>
                    </div>
                @endforelse
            </div>
            {{-- pagination --}}
            <div class="text-center mt-12 mb-16">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>

    {{-- Review Submission Form --}}
    <div class="w-full bg-base-200 py-6">
        <form action="{{ route('reviews.store') }}" method="POST"
            class="bg-base-100 p-6 rounded-lg shadow-md max-w-lg mx-auto" onsubmit="return checkLogin(event)">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-bold">Rating</label>
                <div class="rating rating-lg rating-half">
                    <input type="radio" name="rating" value="0.5" class="mask mask-star-2 mask-half-1 bg-orange-400"
                        aria-label="0.5 star" {{ old('rating') == 0.5 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="1" class="mask mask-star-2 mask-half-2 bg-orange-400"
                        aria-label="1 star" {{ old('rating') == 1 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="1.5" class="mask mask-star-2 mask-half-1 bg-orange-400"
                        aria-label="1.5 star" {{ old('rating') == 1.5 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="2" class="mask mask-star-2 mask-half-2 bg-orange-400"
                        aria-label="2 star" {{ old('rating') == 2 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="2.5" class="mask mask-star-2 mask-half-1 bg-orange-400"
                        aria-label="2.5 star" {{ old('rating') == 2.5 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="3" class="mask mask-star-2 mask-half-2 bg-orange-400"
                        aria-label="3 star" {{ old('rating') == 3 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="3.5" class="mask mask-star-2 mask-half-1 bg-orange-400"
                        aria-label="3.5 star" {{ old('rating') == 3.5 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="4" class="mask mask-star-2 mask-half-2 bg-orange-400"
                        aria-label="4 star" {{ old('rating') == 4 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="4.5" class="mask mask-star-2 mask-half-1 bg-orange-400"
                        aria-label="4.5 star" {{ old('rating') == 4.5 ? 'checked' : '' }} />
                    <input type="radio" name="rating" value="5" class="mask mask-star-2 mask-half-2 bg-orange-400"
                        aria-label="5 star" {{ old('rating') == 5 ? 'checked' : '' }} />
                </div>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-bold">Review</label>
                <textarea name="comment" class="textarea textarea-bordered w-full" required>{{ old('comment') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary w-full">Kirim Review</button>
        </form>
    </div>

    {{-- Login Modal --}}
    <input type="checkbox" id="login-modal" class="modal-toggle" />
    <div class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg">Login Diperlukan</h3>
            <p class="py-4">Anda harus login terlebih dahulu untuk mengirim review.</p>
            <div class="modal-action">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                <label for="login-modal" class="btn">Tutup</label>
            </div>
        </div>
    </div>
@endsection
