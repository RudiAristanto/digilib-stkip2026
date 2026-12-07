@extends('layouts.app')

@section('title', 'DIGILIB STKIP PGRI Ponorogo')

@section('content')

{{-- HERO --}}
<section
    x-data="{
        active: 0,
        total: {{ max(1, $banners->count()) }},
        timer: null,
        start() { if (this.total > 1) this.timer = setInterval(() => this.next(), 6000) },
        stop() { clearInterval(this.timer) },
        next() { this.active = (this.active + 1) % this.total },
        prev() { this.active = (this.active - 1 + this.total) % this.total },
    }"
    x-init="start()"
    @mouseenter="stop()"
    @mouseleave="start()"
    class="relative overflow-hidden bg-gradient-to-b from-teal-50 via-white to-white"
>
    {{-- soft decoration --}}
    <div class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-teal-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute top-40 -left-32 h-80 w-80 rounded-full bg-emerald-100/60 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" style="padding-top: clamp(3rem, 6vw, 5.5rem); padding-bottom: clamp(4rem, 7vw, 6.5rem);">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-14">

            {{-- LEFT --}}
            <div class="lg:col-span-7 text-center lg:text-left">

                {{-- Sliding text (fixed height, cross-fade, no layout jump) --}}
                <div class="grid">
                    @forelse($banners as $i => $banner)
                        <div
                            class="col-start-1 row-start-1 transition-opacity duration-700 ease-in-out"
                            :class="active === {{ $i }} ? 'opacity-100 visible' : 'opacity-0 invisible'"
                        >
                            <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-[3.2rem]">
                                {{ $banner->judul }}
                                @if($banner->judul_sorot)
                                    <span class="block text-teal-600">{{ $banner->judul_sorot }}</span>
                                @endif
                            </h1>

                            @if($banner->deskripsi)
                                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg lg:max-w-xl">
                                    {{ $banner->deskripsi }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="col-start-1 row-start-1">
                            <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-[3.2rem]">
                                Temukan Karya Ilmiah
                                <span class="block text-teal-600">STKIP PGRI Ponorogo</span>
                            </h1>
                            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg lg:max-w-xl">
                                Akses skripsi, jurnal, dan publikasi penelitian sivitas akademika dalam satu tempat.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Search (static) --}}
                <form action="{{ route('documents.index') }}" method="GET" class="mt-8">
                    <div class="flex flex-col gap-2 rounded-2xl bg-white p-2 shadow-lg shadow-teal-900/5 ring-1 ring-slate-200 focus-within:ring-2 focus-within:ring-teal-500 sm:flex-row">
                        <div class="relative flex flex-1 items-center">
                            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-4 h-5 w-5 text-slate-400" />
                            <input
                                type="text"
                                name="search"
                                placeholder="Cari judul, penulis, atau kata kunci..."
                                class="w-full border-0 bg-transparent py-3.5 pl-12 pr-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-0"
                            >
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-7 py-3 font-bold text-white transition hover:bg-teal-700">
                            Cari
                            <x-heroicon-o-arrow-right class="h-4 w-4" />
                        </button>
                    </div>
                </form>

                {{-- Quick links --}}
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-sm lg:justify-start">
                    <span class="text-slate-500">Jelajahi:</span>
                    <a href="{{ route('documents.index') }}" class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-teal-50 hover:text-teal-700 hover:ring-teal-200">Semua Dokumen</a>
                    <a href="{{ route('categories.index') }}" class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-teal-50 hover:text-teal-700 hover:ring-teal-200">Kategori</a>
                </div>

                {{-- User guide (static) --}}
                @if($userGuides->count())
                    @php $guide = $userGuides->first(); @endphp
                    <div class="mt-6 flex flex-col gap-3 rounded-2xl bg-white p-4 text-left ring-1 ring-slate-200 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                                <x-heroicon-o-book-open class="h-5 w-5" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $guide->judul }}</p>
                                <p class="text-xs text-slate-500">Panduan penggunaan repositori</p>
                            </div>
                        </div>
                        <div class="flex gap-2 self-end sm:self-center">
                            <a href="{{ asset('storage/' . $guide->file) }}" target="_blank" class="inline-flex items-center gap-1 rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                <x-heroicon-o-eye class="h-3.5 w-3.5" /> Baca
                            </a>
                            <a href="{{ asset('storage/' . $guide->file) }}" download class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">
                                <x-heroicon-o-arrow-down-tray class="h-3.5 w-3.5" /> Unduh
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT: sliding photo --}}
            <div class="hidden lg:col-span-5 lg:block">
                <div class="relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-teal-100/70 rotate-2"></div>
                    <div class="relative grid aspect-[4/3] overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">
                        @forelse($banners as $i => $banner)
                            <img
                                src="{{ $banner->gambar_url }}"
                                alt="{{ $banner->judul }}"
                                class="col-start-1 row-start-1 h-full w-full object-cover transition-opacity duration-700 ease-in-out"
                                :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0'"
                            >
                        @empty
                            <img src="{{ asset('images/hero-library.png') }}" alt="DIGILIB" class="col-start-1 row-start-1 h-full w-full object-cover">
                        @endforelse
                    </div>

                    @if($banners->count() > 1)
                        <div class="mt-5 flex items-center justify-center gap-3">
                            <button @click="prev()" type="button" aria-label="Sebelumnya" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-600 ring-1 ring-slate-200 transition hover:bg-teal-600 hover:text-white">
                                <x-heroicon-o-chevron-left class="h-4 w-4" />
                            </button>
                            @foreach($banners as $i => $banner)
                                <button @click="active = {{ $i }}" type="button" aria-label="Slide {{ $i + 1 }}"
                                    class="h-2 rounded-full transition-all duration-300"
                                    :class="active === {{ $i }} ? 'w-8 bg-teal-600' : 'w-2 bg-slate-300 hover:bg-teal-300'"></button>
                            @endforeach
                            <button @click="next()" type="button" aria-label="Berikutnya" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-600 ring-1 ring-slate-200 transition hover:bg-teal-600 hover:text-white">
                                <x-heroicon-o-chevron-right class="h-4 w-4" />
                            </button>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

{{-- STATS SECTION (Clean margin with no overlap issue) --}}
<section class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

        <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-sm hover:shadow-md transition-all duration-200 flex items-center gap-4">
            <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-teal-600 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-200">
                <x-heroicon-o-document-text class="h-6 w-6 sm:h-7 sm:w-7" />
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($stats['documents']) }}
                </p>
                <p class="text-xs sm:text-sm font-medium text-slate-500">
                    Dokumen Ilmiah
                </p>
            </div>
        </div>

        <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-sm hover:shadow-md transition-all duration-200 flex items-center gap-4">
            <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors duration-200">
                <x-heroicon-o-users class="h-6 w-6 sm:h-7 sm:w-7" />
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($stats['authors']) }}
                </p>
                <p class="text-xs sm:text-sm font-medium text-slate-500">
                    Penulis & Sivitas
                </p>
            </div>
        </div>

        <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-sm hover:shadow-md transition-all duration-200 flex items-center gap-4">
            <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-200">
                <x-heroicon-o-folder-open class="h-6 w-6 sm:h-7 sm:w-7" />
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($stats['categories']) }}
                </p>
                <p class="text-xs sm:text-sm font-medium text-slate-500">
                    Kategori Repositori
                </p>
            </div>
        </div>

        <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-sm hover:shadow-md transition-all duration-200 flex items-center gap-4">
            <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-200">
                <x-heroicon-o-arrow-down-tray class="h-6 w-6 sm:h-7 sm:w-7" />
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($stats['downloads']) }}
                </p>
                <p class="text-xs sm:text-sm font-medium text-slate-500">
                    Total Diunduh
                </p>
            </div>
        </div>

    </div>

</section>

{{-- LATEST DOCUMENTS SECTION --}}
<section class="py-16 sm:py-20">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">

            <div>
                <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-600"></span>
                    Publikasi Terbaru
                </div>

                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Dokumen & Riset Terkini
                </h2>

                <p class="text-sm sm:text-base text-slate-500 mt-1">
                    Koleksi karya ilmiah paling baru yang telah diverifikasi dan dipublikasikan.
                </p>
            </div>

            <a
                href="{{ route('documents.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-teal-600 hover:text-teal-800 transition group self-start sm:self-auto"
            >
                <span>Lihat Semua Koleksi</span>
                <x-heroicon-o-arrow-right class="w-4 h-4 transition-transform group-hover:translate-x-1" />
            </a>

        </div>

        <div class="grid gap-5">

            @forelse($latestDocuments as $document)
                <x-document-list-item :document="$document" />
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 p-12 text-center bg-white">
                    <x-heroicon-o-document-magnifying-glass class="mx-auto h-12 w-12 text-slate-400" />
                    <h3 class="mt-2 text-sm font-bold text-slate-900">Belum ada dokumen</h3>
                    <p class="mt-1 text-sm text-slate-500">Silakan periksa kembali nanti.</p>
                </div>
            @endforelse

        </div>

    </div>

</section>

@endsection
