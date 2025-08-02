@extends('layouts.master')

@section('title', 'Cerita kami - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Cerita Kami</h1>
                <p class="max-w-2xl text-lg">Perjalanan kami dalam menciptakan momen-momen indah dan tak terlupakan</p>
            </div>
        </div>
    </div>

    {{-- sejarah dan spesialisasi --}}
    <div class="bg-base-100 py-8 md:py-16">
        <div class="container mx-auto px-4 gap-12 flex flex-col">
            <div class="flex flex-col gap-12">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-full md:w-1/2">
                        <img src="{{ asset('assets/img/Sejarah.jpg') }}" alt="Nuansa Decoration sign"
                            class="w-full md:w-[600px] h-[300px] md:h-[400px] rounded-lg shadow-lg object-cover">
                    </div>
                    <div class="w-full md:w-1/2">
                        <h3 class="text-2xl font-bold mb-4">Sejarah</h3>
                        <p class="text-lg text-justify">
                            Nuansa Decoration didirikan pada tahun 2000. Pada awalnya pendiri mendirikan Nuansa Decoration
                            bersama kawannya, namun memutuskan untuk mendirikan
                            perusahaan dekorasinya sendiri. Nuansa Decoration berlandaskan hukum akad, jadi pelanggan tidak
                            perlu membayarkan DP, namun saling percaya satu sama lain. Nuansa Decoration berkomitmen untuk
                            memberikan pelayanan yang semaksimal mungkindemi mewujudkan mimpi dekorasi pelanggan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-12">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-full md:w-1/2">
                        <h3 class="text-2xl font-bold mb-4">Spesialisasi</h3>
                        <p class="text-lg text-justify">
                            Nuansa Decoration selama beroperasi sudah banyak menggarap berbagai project mulai dari hajatan
                            dengan skala kecil hingga besar. Kami juga sudah banyak menggarap project di luar
                            kota, bahkan pernah di luar pulau. Kami adalah spesiualisasi dalam pembuatan karya berbahan baku
                            styrofoam
                        </p>
                    </div>
                    <div class="w-full md:w-1/2">
                        <img src="{{ asset('assets/img/Styrofoam.jpg') }}" alt="Nuansa Decoration sign"
                            class="w-full md:w-[600px] h-[300px] md:h-[400px] rounded-lg shadow-lg object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Owner Profile --}}
    <div class="bg-base-300 py-12 md:py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Profil Pemilik</h2>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- Owner Image Section -->
                <div class="w-full md:w-1/3">
                    <div class="relative z-0">
                        <img src="{{ asset('assets/img/Owner.jpg') }}" alt="Abdillah Anwar - Pemilik Nuansa Decoration"
                            class="w-full h-auto rounded-lg shadow-md object-cover relative z-10">
                    </div>
                    <div class="bg-base-100 shadow-md rounded-lg p-4 mt-6 text-center">
                        <h3 class="text-xl font-bold">Abdillah Anwar</h3>
                        <p class="text-sm text-gray-600">Founder & Creative Director</p>
                    </div>
                </div>
                <!-- Text Section -->
                <div class="w-full md:w-2/3">
                    <div class="bg-base-100 p-6 rounded-lg shadow-lg">
                        <div class="flex items-center mb-4">
                            <div class="text-4xl mr-3 text-primary">"</div>
                            <h3 class="text-2xl font-semibold">Kreativitas Tanpa Batas</h3>
                        </div>
                        <p class="text-lg leading-relaxed mb-4">
                            Abdillah Anwar merupakan pemilik Nuansa Decoration, beliau telah berpengalaman lebih dari 20
                            tahun dalam bidang dekorasi. Latar belakangnya sebagai pengusaha sekaligus seniman telah membawa
                            Nuansa Decoration sudah sampai pada titik ini.
                        </p>
                        <p class="text-lg leading-relaxed mb-4">
                            Sudah berbagai macam project beliau tangani mulai acara kecil-kecilan bahkan hingga kenegaraan.
                            Dengan visi yang kuat dan semangat inovasi, beliau terus berusaha memberikan pengalaman
                            dekorasi yang tak terlupakan bagi setiap pelanggan.
                        </p>
                        <p class="text-lg leading-relaxed">
                            Setiap detail dikerjakan dengan penuh perhatian untuk menciptakan momen yang sempurna.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Maps --}}
    <div class="bg-base-200 py-12 md:py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Lokasi Kami</h2>
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="w-full lg:w-1/2">
                    <div class="w-full h-[400px] rounded-lg shadow-lg overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247.04736824229738!2d110.3479566!3d-7.8154328!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57e99b3a11af%3A0x15c219c5ce1b9105!2sNuansa%20Dekorasi!5e0!3m2!1sen!2sid!4v1753075195164!5m2!1sen!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="w-full lg:w-1/2">
                    <div class="card bg-base-100 shadow-lg h-full">
                        <div class="card-body">
                            <h3 class="text-2xl font-bold card-title mb-4">Kantor Nuansa Decoration</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="text-primary mr-3">
                                        <i class="fas fa-map-marker-alt text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold">Alamat</h4>
                                        <p>Jl. Bugisan rt09 no 358B, Jomegatan, Ngestiharjo, Kec. Kasihan, Kabupaten Bantul,
                                            Daerah Istimewa</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="text-primary mr-3">
                                        <i class="fas fa-clock text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold">Jam Operasional</h4>
                                        <p>Senin - Sabtu: 09.00 - 17.00 WIB</p>
                                        <p>Minggu: Tutup</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="https://maps.app.goo.gl/BPZf8HUAs42xR27s5" target="_blank"
                                    class="btn btn-primary btn-block">
                                    Lihat di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
