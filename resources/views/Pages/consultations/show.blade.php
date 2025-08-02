@extends('layouts.master')

@section('title', 'Konsultasi - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Konsultasi</h1>
                <p class="max-w-2xl text-lg">Isi form dibawah untuk mengajukan konsultasi dengan kami.</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-center">
            <form method="POST" class="w-full max-w-2xl" enctype="multipart/form-data" onsubmit="return checkLogin(event)"
                action="{{ route('konsultasi.store') }}">
                @csrf
                <fieldset class="fieldset bg-base-200 border-base-300 rounded-box border p-6 shadow-lg">
                    <legend class="fieldset-legend text-2xl font-bold px-4">Form Konsultasi</legend>

                    <div class="form-control mb-4">
                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Nama Project*</span>
                            </label>
                            <input type="text"
                                class="input input-bordered w-full @error('nama_project') input-error @enderror"
                                id="nama_project" name="nama_project" value="{{ old('nama_project') }}"
                                placeholder="Contoh: Pesta kelulusan SMA N 1 Surakarta" />
                            @error('nama_project')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>


                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Tipe Acara*</span>
                            </label>
                            <div class="flex flex-col gap-2">
                                <select name="tipe_acara" id="tipe_acara"
                                    class="input input-bordered w-full @error('tipe_acara') input-error @enderror">
                                    <option value="">Pilih tipe acara</option>
                                    <option value="wedding"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'wedding' ? 'selected' : '' }}>
                                        Wedding
                                    </option>
                                    <option value="seminar"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'seminar' ? 'selected' : '' }}>
                                        Seminar
                                    </option>
                                    <option value="pesta"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'pesta' ? 'selected' : '' }}>Pesta
                                    </option>
                                    <option value="formal"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'formal' ? 'selected' : '' }}>
                                        Formal
                                    </option>
                                    <option value="exhibition"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'exhibition' ? 'selected' : '' }}>
                                        Exhibition</option>
                                    <option value="fashion_show"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'fashion_show' ? 'selected' : '' }}>
                                        Fashion Show
                                    </option>
                                    <option value="lainnya"
                                        {{ old('tipe_acara', $item->tipe_acara ?? '') == 'lainnya' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>
                                </select>
                                @error('tipe_acara')
                                    <label class="label">
                                        <span class="label-text-alt text-error">{{ $message }}</span>
                                    </label>
                                @enderror
                            </div>
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Tipe Konsultasi*</span>
                            </label>
                            <div class="flex gap-4">
                                <label class="label cursor-pointer gap-2">
                                    <input type="radio" name="tipe_konsultasi" value="online" class="radio"
                                        {{ old('tipe_konsultasi') == 'online' ? 'checked' : '' }} />
                                    <span class="label-text">Online</span>
                                </label>
                                <label class="label cursor-pointer gap-2">
                                    <input type="radio" name="tipe_konsultasi" value="offline" class="radio"
                                        {{ old('tipe_konsultasi') == 'offline' ? 'checked' : '' }} />
                                    <span class="label-text">Offline</span>
                                </label>
                            </div>
                            @error('tipe_konsultasi')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Budget (rupiah)*</span>
                            </label>
                            <input type="text" id="budget_display"
                                class="input input-bordered w-full @error('budget') input-error @enderror"
                                value="{{ old('budget') ? number_format(old('budget'), 0, ',', '.') : '' }}"
                                placeholder="Contoh: 30.000.000" oninput="formatBudgetInput()" onblur="formatBudgetInput()"
                                autocomplete="off" />

                            <input type="hidden" name="budget" id="budget" value="{{ old('budget') }}">
                            @error('budget')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Referensi Dekorasi (opsional, max 2 MB)</span>
                            </label>
                            <input type="file"
                                class="file-input file-input-bordered w-full @error('referensi_foto') file-input-error @enderror"
                                id="referensi_foto" name="referensi_foto[]" accept="image/*" multiple />
                            @error('referensi_foto')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror

                            @if ($errors->has('referensi_foto.*'))
                                @foreach ($errors->get('referensi_foto.*') as $messages)
                                    @foreach ($messages as $msg)
                                        <label class="label">
                                            <span class="label-text-alt text-error">{{ $msg }}</span>
                                        </label>
                                    @endforeach
                                @endforeach
                            @endif
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Informasi Tambahan (opsional)</span>
                            </label>
                            <textarea class="textarea textarea-bordered w-full h-24 @error('deskripsi') textarea-error @enderror" id="deskripsi"
                                name="deskripsi" placeholder="Contoh: glamour bernuansa putih dengan hiasan bunga bunga">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Tanggal Acara*</span>
                            </label>
                            <input type="date"
                                class="input input-bordered w-full @error('tanggal_acara') input-error @enderror"
                                id="tanggal_acara" name="tanggal_acara" value="{{ old('tanggal_acara') }}"
                                placeholder="Pilih tanggal" min="{{ date('Y-m-d', strtotime('+10 days')) }}"
                                max="{{ date('Y-m-d', strtotime('+3 years')) }}" />

                            @error('tanggal_acara')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-medium">Ukuran Venue* (m2)</span>
                            </label>
                            <input type="text"
                                class="input input-bordered w-full @error('ukuran_venue') input-error @enderror"
                                id="ukuran_venue" name="ukuran_venue" value="{{ old('ukuran_venue') }}"
                                placeholder="Contoh: 10x20 meter indoor" />
                            @error('ukuran_venue')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <div class="form-control">
                            <button type="submit" class="btn btn-primary w-full">Kirim Konsultasi</button>
                        </div>
                </fieldset>
            </form>
        </div>
    </div>

    {{-- Login Modal --}}
    <input type="checkbox" id="login-modal" class="modal-toggle" />
    <div class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg">Login Diperlukan</h3>
            <p class="py-4">Anda harus login terlebih dahulu untuk mengajukan konsultasi.</p>
            <div class="modal-action">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                <label for="login-modal" class="btn">Tutup</label>
            </div>
        </div>
    </div>
@endsection
