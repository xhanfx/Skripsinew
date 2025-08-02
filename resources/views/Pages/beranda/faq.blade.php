@extends('layouts.master')

@section('title', 'FAQ - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Frequently Asked Question</h1>
                <p class="max-w-2xl text-lg">Pertanyaan yang sering ditanyakan pada kami</p>
            </div>
        </div>
    </div>

    {{-- FAQ Content --}}
    <div class="container mx-auto px-4 py-12">
        <!-- FAQ Navigation -->
        <div class="mb-8">
            <div class="tabs tabs-boxed justify-center">
                <a class="tab tab-active" href="#general">Umum</a>
                <a class="tab" href="#booking">Pemesanan</a>
                <a class="tab" href="#services">Layanan</a>
                <a class="tab" href="#payment">Pembayaran</a>
            </div>
        </div>

        <!-- General FAQ Section -->
        <div id="general" class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Umum</h2>

            <div class="space-y-4">
                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="general-accordion" checked="checked" />
                    <div class="collapse-title font-semibold">Dimana kantor Nuansa Decoration?</div>
                    <div class="collapse-content text-sm">
                        Kunjungi halaman konsultasi untuk memesan tanggal acara anda,
                        beri tau kami tentang budget, referensi, venue anda agar kami dapat mempertimbangkan acara anda.
                        Sebelumnya anda harus login terlebih dahulu agar mempermudah kami meberikan kabar.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="general-accordion" />
                    <div class="collapse-title font-semibold">Apakah bisa langsung datang ke kantor?</div>
                    <div class="collapse-content text-sm">
                        Tentu, namun kami lebih merekomendasikan untuk melakukan booking jadwal konsultasi terlebih
                        dahulu supaya kami sudah punya gambaran tentang project yang akan dibuat.
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking FAQ Section -->
        <div id="booking" class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Pemesanan</h2>

            <div class="space-y-4">
                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="booking-accordion" checked="checked" />
                    <div class="collapse-title font-semibold">Bagaimana cara memesan dekorasi?</div>
                    <div class="collapse-content text-sm">
                        Kunjungi halaman konsultasi untuk memesan tanggal acara anda,
                        beri tau kami tentang budget, referensi, venue anda agar kami dapat mempertimbangkan acara anda.
                        Sebelumnya anda harus login terlebih dahulu agar mempermudah kami meberikan kabar.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="booking-accordion" />
                    <div class="collapse-title font-semibold">Berapa lama waktu yang dibutuhkan untuk booking?</div>
                    <div class="collapse-content text-sm">
                        Kami menyarankan untuk melakukan booking minimal 3 bulan sebelum acara untuk memastikan ketersediaan
                        jadwal.
                        Namun, tergantung pada musim dan jenis acara, kami kadang dapat mengakomodasi pesanan dengan jangka
                        waktu lebih pendek.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="booking-accordion" />
                    <div class="collapse-title font-semibold">Apa yang perlu disiapkan sebelum konsultasi?</div>
                    <div class="collapse-content text-sm">
                        Sebaiknya anda menyiapkan: detail tanggal acara, lokasi/venue, estimasi budget, jumlah tamu, tema
                        atau warna yang diinginkan,
                        dan referensi dekorasi jika ada. Semakin detail informasi yang anda berikan, semakin baik kami dapat
                        memenuhi keinginan anda.
                    </div>
                </div>
            </div>
        </div>

        <!-- Services FAQ Section -->
        <div id="services" class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Layanan</h2>

            <div class="space-y-4">
                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="services-accordion" checked="checked" />
                    <div class="collapse-title font-semibold">Apa saja jenis dekorasi yang ditawarkan?</div>
                    <div class="collapse-content text-sm">
                        Kami menawarkan berbagai jenis dekorasi termasuk dekorasi pernikahan, ulang tahun, lamaran,
                        bridal shower, baby shower, acara korporat, dan acara khusus lainnya sesuai kebutuhan klien.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="services-accordion" />
                    <div class="collapse-title font-semibold">Apakah layanan mencakup seluruh Indonesia?</div>
                    <div class="collapse-content text-sm">
                        Saat ini kami melayani area Yogyakarta dan sekitarnya. Untuk lokasi di luar Yogyakarta,
                        akan dikenakan biaya tambahan untuk transportasi dan akomodasi tim kami.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="services-accordion" />
                    <div class="collapse-title font-semibold">Berapa lama proses dekorasi berlangsung?</div>
                    <div class="collapse-content text-sm">
                        Waktu pemasangan dekorasi bervariasi tergantung pada kompleksitas dan skala proyek.
                        Untuk acara menengah hingga besar, biasanya kami membutuhkan waktu 1-2 hari sebelum acara.
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment FAQ Section -->
        <div id="payment" class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Pembayaran</h2>

            <div class="space-y-4">
                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="payment-accordion" checked="checked" />
                    <div class="collapse-title font-semibold">Bagaimana sistem pembayaran yang berlaku?</div>
                    <div class="collapse-content text-sm">
                        Kami menganut metode akad, jadi semua pembayaran akan dilakukan di akhir setelah acara selesai.
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="payment-accordion" />
                    <div class="collapse-title font-semibold">Metode pembayaran apa yang tersedia?</div>
                    <div class="collapse-content text-sm">
                        Kami menerima pembayaran melalui transfer bank ke rekening perusahaan (BCA, Mandiri, BNI)
                        atau melalui cek
                    </div>
                </div>

                <div class="collapse collapse-arrow bg-base-300 border border-base-300">
                    <input type="radio" name="payment-accordion" />
                    <div class="collapse-title font-semibold">Apakah ada biaya tambahan yang perlu diketahui?</div>
                    <div class="collapse-content text-sm">
                        Biaya tambahan dapat muncul untuk lokasi di luar area layanan standar, permintaan dekorasi khusus,
                        atau perubahan mendadak pada rencana yang telah disepakati. Semua biaya tambahan akan didiskusikan
                        dan disepakati sebelumnya.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
