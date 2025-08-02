@extends('layouts.master')

@section('title', 'Login - Nuansa Decoration')


@section('content')
    <div class="flex justify-center bg-base-200 py-8">
        <div class="w-full max-w-md px-4">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <fieldset class="fieldset bg-base-100 border-base-300 rounded-box border p-6 shadow-lg">
                    <legend class="fieldset-legend text-xl font-bold px-3">Login</legend>

                    <div class="form-control mb-4">
                        <label class="label">
                            <span class="label-text font-medium">Email</span>
                        </label>
                        <input type="email" name="email"
                            class="input input-bordered w-full @error('email') input-error @enderror"
                            value="{{ old('email') }}" placeholder="Masukkan email Anda" />
                        @error('email')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <div class="form-control mb-4">
                        <label class="label">
                            <span class="label-text font-medium">Password</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                class="input input-bordered w-full pr-10 @error('password') input-error @enderror"
                                placeholder="Masukkan password Anda" />
                            <button type="button" id="togglePassword"
                                class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 bg-transparent border-none p-0 focus:outline-none">
                                {{-- Eye (show) --}}
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                {{-- Eye-off (hide) --}}
                                <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95M6.634 6.634A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.293 5.95M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>
                    {{-- <a href="#" class="text-sm text-primary hover:underline">Lupa password?</a> --}}

                    <button class="btn btn-primary w-full">Login</button>

                    <div class="divider my-4">atau</div>

                    <div class="text-center">
                        <p class="mb-4">Belum punya akun?</p>
                        <a href="/register" class="btn btn-outline w-full">Daftar</a>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
@endsection
