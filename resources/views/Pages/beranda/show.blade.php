@extends('layouts.master')

@section('title', 'Beranda - Nuansa Decoration')


@section('content')
    <!-- Hero Section -->
    <div class="bg-base-200 self-stretch py-2 md:py-6 items-start gap-6 md:gap-9">
        <div class="hero-content mx-auto w-full flex-col">
            <div class="w-full flex flex-col md:flex-row justify-between items-start md:items-end gap-4 md:gap-0">
                <div class="text-3xl lg:text-5xl font-bold">
                    Jadikan pesta impianmu nyata bersama kami
                </div>
                <div class="flex flex-col sm:flex-row justify-start items-start gap-2 mt-4 md:mt-0">
                    <div
                        class="p-3 md:p-4 bg-base-300 rounded-[100px] outline-1 outline-offset-[-1px] outline-base-content/20 flex justify-center items-center gap-1">
                        <div>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="arrow_outward">
                                    <mask id="mask0_274_84" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                        width="14" height="14">
                                        <rect id="Bounding box" width="14" height="14" fill="#D9D9D9" />
                                    </mask>
                                    <g mask="url(#mask0_274_84)">
                                        <path id="arrow_outward_2"
                                            d="M1.50769 14L0 12.4923L10.3385 2.15385H1.07692V0H14V12.9231H11.8462V3.66154L1.50769 14Z"
                                            fill="currentColor" />
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>
                    <div class="text-sm justify-start max-w-xs md:max-w-md">
                        Tim profesional kami siap membantu mewujudkan impian Anda. Booking
                        <a href='/konsultasi' class="link">konsultasi</a>
                    </div>
                </div>
            </div>
            <img class="w-full h-48 sm:h-64 md:h-96 rounded-2xl object-cover mt-4" src="{{ asset('assets/img/Hero.jpg') }}"
                alt="Hero image" />
        </div>
    </div>

    <!-- Latest Projects -->
    <div class="bg-base-300 self-stretch py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-between items-start gap-6">
                <div class="w-full lg:w-80 flex flex-col justify-start items-start gap-3.5">
                    <h2 class="text-2xl md:text-3xl font-bold">
                        Jelajahi project terbaru kami
                    </h2>
                    <p class="text-xl font-medium">
                        {{ $latestProject->nama_project ?? 'Tidak ada project terbaru' }}
                    </p>
                    <p>
                        {{ \Illuminate\Support\Str::limit($latestProject->deskripsi ?? 'Kami belum memiliki project terbaru saat ini.', 100) }}
                    </p>
                    <a class="text-sm link mt-6" href="/projects/{{ $latestProject->id ?? '#' }}">Jelajahi lebih lanjut</a>
                </div>
                <div class="carousel w-full rounded-md">
                    @if ($latestProject && $latestProject->images->count() > 0)
                        @foreach ($latestProject->images as $index => $image)
                            <div id="slide{{ $index + 1 }}" class="carousel-item relative w-full">
                                <div
                                    class="aspect-w-4 aspect-h-3 w-full max-h-[400px] bg-base-200 rounded-lg overflow-hidden flex items-center justify-center">
                                    <img src="{{ Storage::url($image->image_path) }}" class="w-full h-full object-cover" />
                                </div>
                                <div
                                    class="absolute left-5 right-5 top-1/2 flex -translate-y-1/2 transform justify-between">
                                    <a href="#slide{{ $index == 0 ? $latestProject->images->count() : $index }}"
                                        class="btn btn-circle">❮</a>
                                    <a href="#slide{{ $index == $latestProject->images->count() - 1 ? 1 : $index + 2 }}"
                                        class="btn btn-circle">❯</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item relative w-full">
                            <img src="{{ asset('assets/img/default-image.png') }}" class="w-full" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Enhanced Pengalaman Section --}}
    <div class="bg-gradient-to-br from-primary/10 to-secondary/10 py-16 md:py-24 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-10 left-10 w-32 h-32 bg-primary rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-40 h-40 bg-secondary rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12">
                <div class="badge badge-primary badge-lg mb-4">Pengalaman Kami</div>
                <h2
                    class="text-3xl md:text-5xl font-bold mb-4 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                    Kami Sudah Sangat Berpengalaman
                </h2>
                <p class="text-lg opacity-70 max-w-2xl mx-auto">
                    Dengan pengalaman bertahun-tahun, kami telah dipercaya oleh ratusan klien untuk mewujudkan acara impian
                    mereka
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Project Stats -->
                <div class="group">
                    <div
                        class="bg-base-100/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-base-300/50">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-primary to-primary/60 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-primary-content" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl md:text-5xl font-bold text-primary mb-2 counter" data-target="700">700+</div>
                        <div class="font-semibold text-lg mb-2">Project Selesai</div>
                        <div class="text-sm opacity-70">Berbagai jenis acara dan dekorasi telah kami tangani dengan sempurna
                        </div>
                    </div>
                </div>

                <!-- Client Stats -->
                <div class="group">
                    <div
                        class="bg-base-100/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-base-300/50">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary/60 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-secondary-content" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl md:text-5xl font-bold text-secondary mb-2 counter" data-target="250">250+</div>
                        <div class="font-semibold text-lg mb-2">Klien Puas</div>
                        <div class="text-sm opacity-70">Kepercayaan klien adalah prioritas utama dalam setiap project kami
                        </div>
                    </div>
                </div>

                <!-- Years Stats -->
                <div class="group">
                    <div
                        class="bg-base-100/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-base-300/50">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-accent to-accent/60 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-accent-content" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl md:text-5xl font-bold text-accent mb-2 counter" data-target="20">20+</div>
                        <div class="font-semibold text-lg mb-2">Tahun Berpengalaman</div>
                        <div class="text-sm opacity-70">Dua dekade menghadirkan dekorasi terbaik untuk setiap moment
                            spesial</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Enhanced Services Section - Consistent with Layanan Page --}}
    <div class="bg-base-100 py-8 md:py-16">
        <div class="container mx-auto px-4 flex flex-col lg:flex-col items-center">
            <h2 class="text-2xl md:text-3xl font-bold text-left lg:text-left w-full mb-3">
                Layanan Dekorasi kami
            </h2>
            <div class="text-left lg:text-left w-full">
                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4 w-full">
                    <!-- Dekorasi Pesta -->
                    <div class="card shadow-xl rounded-md group hover:shadow-2xl transition-all duration-300">
                        <figure class="relative overflow-hidden">
                            <img src="{{ asset('assets/img/party.png') }}" alt="Dekorasi Pesta"
                                class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
                            </div>
                        </figure>
                        <div class="card-body bg-base-100 rounded-md">
                            <h3 class="card-title text-xl font-bold">Dekorasi Pesta</h3>
                            <p class="text-sm leading-relaxed mb-4">
                                Layanan dekorasi untuk berbagai acara pesta seperti ulang tahun, anniversary, bridal shower,
                                baby shower, dan pesta tematik lainnya dengan sentuhan personal sesuai keinginan Anda.
                            </p>

                            <div class="mb-4">
                                <h4 class="font-semibold text-base mb-2">Termasuk:</h4>
                                <ul class="space-y-1 text-sm">
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Dekorasi backdrop & area foto
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Balon & aksesori pesta
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Table setting & centerpiece
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Lighting & ambience
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        dsb
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Dekorasi Formal -->
                    <div class="card shadow-xl rounded-md group hover:shadow-2xl transition-all duration-300">
                        <figure class="relative overflow-hidden">
                            <img src="{{ asset('assets/img/formal.png') }}" alt="Dekorasi Formal"
                                class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
                            </div>
                        </figure>
                        <div class="card-body bg-base-100 rounded-md">
                            <h3 class="card-title text-xl font-bold">Dekorasi Formal</h3>
                            <p class="text-sm leading-relaxed mb-4">
                                Layanan dekorasi untuk acara formal seperti seminar, wisuda, pertemuan perusahaan, dan acara
                                resmi lainnya dengan tampilan elegan dan profesional yang meninggalkan kesan mendalam.
                            </p>

                            <div class="mb-4">
                                <h4 class="font-semibold text-base mb-2">Termasuk:</h4>
                                <ul class="space-y-1 text-sm">
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Lighting & sound system
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        dekorasi panggung
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        dekorasi gerbang masuk
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Karpet & runner
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        dsb
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Dekorasi Exhibition -->
                    <div class="card shadow-xl rounded-md group hover:shadow-2xl transition-all duration-300">
                        <figure class="relative overflow-hidden">
                            <img src="{{ asset('assets/img/exhibition.png') }}" alt="Dekorasi Exhibition"
                                class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
                            </div>
                        </figure>
                        <div class="card-body bg-base-100 rounded-md">
                            <h3 class="card-title text-xl font-bold">Dekorasi Exhibition</h3>
                            <p class="text-sm leading-relaxed mb-4">
                                Layanan dekorasi untuk booth pameran, bazaar, dan event promosi yang menarik perhatian
                                pengunjung dan meningkatkan visibilitas brand Anda dengan desain yang eye-catching.
                            </p>

                            <div class="mb-4">
                                <h4 class="font-semibold text-base mb-2">Termasuk:</h4>
                                <ul class="space-y-1 text-sm">
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Mapping booth
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Desain & pembuatan booth
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Branding & display produk
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Furnitur & props pameran
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        Signage
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-1 h-1 bg-current rounded-full mr-2 mt-2 flex-shrink-0"></span>
                                        dsb
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="bg-base-300 self-stretch py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-between items-start gap-6">
                <div class="w-full lg:w-80 flex flex-col justify-start items-start gap-3.5">
                    <h2 class="text-2xl md:text-3xl font-bold">
                        Review Klien
                    </h2>
                    <p>
                        Apa pendapat mereka tentang hasil kerja kami
                    </p>
                    <a class="text-sm link mt-6" href="{{ route('reviews.index') }}">Lihat review lainnya</a>
                </div>
                <div class="carousel w-full rounded-md">
                    @if ($reviews && $reviews->count() > 0)
                        @foreach ($reviews as $index => $review)
                            <div id="slide-review-{{ $index + 1 }}" class="carousel-item relative w-full">
                                <div
                                    class="aspect-w-4 aspect-h-3 w-full max-h-[400px] bg-base-200 rounded-lg flex items-center justify-center mx-12 overflow-visible">
                                    <div class="card w-full bg-base-100 shadow-xl rounded-lg">
                                        <div class="card-body">
                                            <div class="flex items-center mb-4">
                                                {{-- avatar --}}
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
                                                {{-- username --}}
                                                <div class="ml-4">
                                                    <h4 class="font-bold">{{ $review->username ?? '-' }}</h4>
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
                                            {{-- comment --}}
                                            <p>"{{ $review->comment }}"</p>
                                            <div class="card-actions justify-end mt-4">
                                                <span
                                                    class="text-sm opacity-70">{{ $review->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="absolute flex justify-between transform -translate-y-1/2 left-0 right-0 top-1/2 px-4">
                                    <a href="#slide-review-{{ $index == 0 ? $reviews->count() : $index }}"
                                        class="btn btn-circle">❮</a>
                                    <a href="#slide-review-{{ $index == $reviews->count() - 1 ? 1 : $index + 2 }}"
                                        class="btn btn-circle">❯</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item relative w-full">
                            <div
                                class="aspect-w-4 aspect-h-3 w-full max-h-[400px] bg-base-200 rounded-lg overflow-hidden flex items-center justify-center shadow-xl mx-12 p-6">
                                <p>No reviews available at the moment.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ --}}
    <div class="bg-base-100 self-stretch py-8 md:py-16 ">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-between items-start gap-6">
                <div class="w-full lg:w-80 flex flex-col justify-start items-start gap-3.5">
                    <h2 class="text-2xl md:text-3xl font-bold">
                        FAQ
                    </h2>
                    <p>
                        Pertanyaan yang sering ditanyakan oleh para pelanggan kami
                    </p>
                    <a class="text-sm link mt-6" href="/faq">Jelajahi lebih lanjut</a>
                </div>
                <div class="join join-vertical w-full lg:flex-1 bg-base-100 rounded-md shadow-xl">
                    <div class="collapse collapse-arrow join-item border-base-300 border">
                        <input type="radio" name="my-accordion-4" checked="checked" />
                        <div class="collapse-title font-semibold">Bagaimana cara memesan dekorasi?</div>
                        <div class="collapse-content text-sm">
                            Kunjungi halaman konsultasi untuk memesan tanggal acara anda,
                            beri tau kami tentang budget, referensi, venue anda agar kami dapat mempertimbangkan acara anda.
                            Sebelumnya anda harus login terlebih dahulu agar mempermudah kami meberikan kabar.
                        </div>
                    </div>
                    <div class="collapse collapse-arrow join-item border-base-300 border">
                        <input type="radio" name="my-accordion-4" />
                        <div class="collapse-title font-semibold">Dimana kantor Nuansa Decoration?</div>
                        <div class="collapse-content text-sm">
                            Jl. Bugisan rt09 no 358B, Jomegatan, Ngestiharjo, Kec. Kasihan, Kabupaten Bantul, Daerah
                            Istimewa Yogyakarta 55184, <a class="link" href="https://maps.app.goo.gl/ddndARk1X1GjDGYV9"
                                rel="noopener noreferrer">lihat di map.</a>
                        </div>
                    </div>
                    <div class="collapse
                                collapse-arrow join-item border-base-300 border">
                        <input type="radio" name="my-accordion-4" />
                        <div class="collapse-title font-semibold">Apakah bisa langsung datang ke kantor?</div>
                        <div class="collapse-content text-sm">
                            Tentu, namun kami lebih merekomendasikan untuk melakukan booking jadwal konsultasi terlebih
                            dahulu supaya kami sudah punya gambaran tentang project yang akan dibuat.
                        </div>
                    </div>
                    <div class="collapse collapse-arrow join-item border-base-300 border">
                        <input type="radio" name="my-accordion-4" />
                        <div class="collapse-title font-semibold">Apakah saya bisa memberikan review?</div>
                        <div class="collapse-content text-sm">
                            Tentu saja, kami sangat menghargai setiap feedback dari klien kami. Anda bisa memberikan review
                            pada laman review kami. Namun anda harus login terlebih dahulu untuk memberikan review.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects -->
    <div class="bg-base-200 py-8 md:py-16">
        <div class="container mx-auto px-4 flex flex-col lg:flex-col items-center">
            <h2 class="text-2xl md:text-3xl font-bold text-left lg:text-left w-full mb-3">
                Hasil karya kami
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 w-full">
                @if (isset($projects) && $projects->count() > 0)
                    @foreach ($projects as $project)
                        <div class="overflow-hidden rounded-md aspect-w-4 aspect-h-3 group shadow-md">
                            @if ($project->images && $project->images->count() > 0)
                                <a href="{{ route('pages.projects.detail', ['project' => $project->id]) }}">
                                    <img src="{{ Storage::url($project->images->first()->image_path) }}"
                                        alt="{{ $project->nama_project }}"
                                        class="w-full h-full object-cover rounded-md transition-transform duration-300 group-hover:scale-105" />
                                </a>
                            @else
                                <img src="{{ asset('assets/img/default-image.png') }}" alt="Default Image"
                                    class="w-full object-cover rounded-md" />
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-center w-full">Belum ada project yang ditampilkan.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
