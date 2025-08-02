@extends('layouts.master')

@section('title', 'Layanan - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Layanan</h1>
                <p class="max-w-2xl text-lg">Layanan dekorasi yang kami sediakan</p>
            </div>
        </div>
    </div>
    {{-- Service Cards --}}
    <div class="py-16 md:py-8 px-4 grid grid-cols-1 lg:grid-cols-3 gap-4 w-full">
        <!-- Dekorasi Pesta -->
        <div class="card shadow-xl rounded-md group hover:shadow-2xl transition-all duration-300">
            <figure class="relative overflow-hidden">
                <img src="{{ asset('assets/img/party.png') }}" alt="Dekorasi Pesta"
                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" />
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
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
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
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
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300">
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

    {{-- How We Work Section --}}
    <div class="py-16 md:py-8 px-4">
        <h2 class="text-2xl md:text-3xl font-bold mb-12 text-center">Bagaimana Kami Bekerja</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div
                    class="bg-primary text-primary-content rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <span class="text-xl font-bold">1</span>
                </div>
                <h3 class="font-bold mb-2">Konsultasi</h3>
                <p>Diskusi awal untuk memahami kebutuhan dan konsep yang Anda inginkan</p>
            </div>
            <div class="text-center p-6">
                <div
                    class="bg-primary text-primary-content rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <span class="text-xl font-bold">2</span>
                </div>
                <h3 class="font-bold mb-2">Desain</h3>
                <p>Pembuatan proposal desain sesuai dengan tema dan budget</p>
            </div>
            <div class="text-center p-6">
                <div
                    class="bg-primary text-primary-content rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <span class="text-xl font-bold">3</span>
                </div>
                <h3 class="font-bold mb-2">Eksekusi</h3>
                <p>Pembuatan dan peracangan dekorasi</p>
            </div>
            <div class="text-center p-6">
                <div
                    class="bg-primary text-primary-content rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <span class="text-xl font-bold">4</span>
                </div>
                <h3 class="font-bold mb-2">Pembayaran</h3>
                <p>Pembayaran lunas sesuai kesepakatan</p>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="py-16 md:py-8">
        <div class="bg-base-300 rounded-lg p-8 md:p-12 text-center">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Siap Mewujudkan Dekorasi Impian Anda?</h2>
            <p class="mb-6 max-w-2xl mx-auto">Konsultasikan kebutuhan dekorasi acara Anda dengan tim kami dan dapatkan
                penawaran terbaik.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="/konsultasi" class="btn btn-primary btn-lg">Konsultasi Gratis</a>
                <a href="/projects" class="btn btn-outline btn-lg">Lihat Portfolio</a>
            </div>
        </div>
    </div>
@endsection
