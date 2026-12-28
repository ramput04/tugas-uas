<footer class="bg-light-primary text-light-on-primary mt-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-5 flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-md bg-light-primary-container border border-light-outline flex items-center justify-center text-light-on-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                </div>
                <div>
                    <p class="font-headline font-bold text-lg">Kemahasiswaan</p>
                    <p class="text-xs text-light-inverse-primary">Unit Pelayanan &amp; Pembinaan Mahasiswa</p>
                </div>
            </div>
            <p class="text-sm text-light-inverse-primary max-w-prose">
                Pusat layanan informasi Unit Kegiatan Mahasiswa (UKM), agenda kegiatan kampus, berita, dan pengumuman kemahasiswaan.
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
            <h3 class="text-sm font-semibold text-accent-orange">Navigasi Portal</h3>
            <ul class="flex flex-col gap-1.5 text-sm text-light-inverse-primary">
                <li><a href="{{ route('home') }}" class="hover:text-light-on-primary transition-colors">Beranda</a></li>
                <li><a href="{{ route('clubs.index') }}" class="hover:text-light-on-primary transition-colors">Direktori UKM</a></li>
                <li><a href="{{ route('events.index') }}" class="hover:text-light-on-primary transition-colors">Agenda Kegiatan</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-light-on-primary transition-colors">Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('profile') }}" class="hover:text-light-on-primary transition-colors">Profil &amp; Fasilitas</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
            <h3 class="text-sm font-semibold text-accent-orange">Kontak Layanan</h3>
            <ul class="flex flex-col gap-2 text-sm text-light-inverse-primary">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                    <span>kemahasiswaan@kampus.test</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                    <span>Gedung Pusat Layanan Mahasiswa</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">schedule</span>
                    <span>Senin–Jumat, 08.00–16.00</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-light-inverse-primary">
            <span>&copy; {{ date('Y') }} Portal Kemahasiswaan.</span>
            <span>Sistem Informasi Kemahasiswaan</span>
        </div>
    </div>
</footer>
