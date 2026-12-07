<footer class="mt-20 bg-teal-800 text-teal-50">

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-8 md:grid-cols-12 lg:gap-12">

            <div class="md:col-span-5 lg:col-span-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white p-2">
                        <img src="{{ asset('images/logo.png') }}" alt="DIGILIB STKIP" class="h-7 w-auto object-contain">
                    </div>
                    <div>
                        <span class="block text-lg font-extrabold tracking-tight text-white">DIGILIB STKIP</span>
                        <span class="block text-xs text-teal-200">PGRI Ponorogo</span>
                    </div>
                </div>

                <p class="mt-4 max-w-md text-sm text-teal-100/80 leading-relaxed">
                    Repositori digital resmi STKIP PGRI Ponorogo. Akses skripsi, jurnal, dan karya ilmiah sivitas akademika dengan mudah.
                </p>
            </div>

            <div class="md:col-span-3 lg:col-span-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Navigasi</h4>
                <ul class="mt-3 space-y-2 text-sm text-teal-100/80">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('documents.index') }}" class="hover:text-white transition">Koleksi Dokumen</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Kategori</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 lg:col-span-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Layanan Perpustakaan</h4>
                <p class="mt-3 text-sm text-teal-100/80 leading-relaxed">
                    Pendaftaran anggota dan bantuan akun dilayani langsung oleh petugas perpustakaan STKIP PGRI Ponorogo.
                </p>
            </div>

        </div>

        <div class="mt-10 border-t border-white/15 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-teal-200">
            <p>© {{ date('Y') }} DIGILIB STKIP PGRI Ponorogo</p>
            <p>Perpustakaan STKIP PGRI Ponorogo</p>
        </div>

    </div>

</footer>
