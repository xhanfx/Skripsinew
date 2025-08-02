<footer class="footer p-6 md:p-10 mt-3 bg-slate-400">
    <div class="flex flex-col items-center w-full gap-6">
        <div>
            <a href="/" class="btn btn-ghost">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="h-6 md:h-8 w-auto">
            </a>
        </div>

        <nav class="grid grid-cols-2 sm:grid-flow-col gap-4 md:gap-8 place-items-center md:flex-wrap">
            <a href="/" class="link link-hover text-s">Beranda</a>
            <a href="/projects" class="link link-hover text-s">Projects</a>
            <a href="/layanan" class="link link-hover text-s">Layanan</a>
            <a href="/ceritakami" class="link link-hover text-s">Cerita Kami</a>
            <a href="/konsultasi" class="link link-hover text-s">Konsultasi</a>
        </nav>

        <aside class="text-center">
            <p class="text-s sm:text-sm">Copyright © {{ date('Y') }} - All right reserved by Nuansa Decoration</p>
        </aside>
    </div>
</footer>
