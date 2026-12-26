@extends('layouts.app')

@section('title', 'Bukulodon')

@section('content')
    <section class="border-b border-rule bg-paper-deep/50">
        <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 sm:py-20">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">
                Katalog Open Library
            </p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.15] tracking-tight text-ink sm:text-5xl">
                Temukan buku berikutnya dari jutaan arsip terbuka.
            </h1>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink-muted sm:text-lg">
                Cari berdasarkan judul atau penulis, baca ringkasan dan informasi edisi, lalu simpan buku yang ingin Anda baca ke daftar pribadi.
            </p>

            <div class="mt-8">
                <x-search-bar />
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-2">
                <span class="mr-1 text-xs font-medium text-ink-muted">Coba cari:</span>
                @foreach ($suggestedSearches as $suggestion)
                    <a
                        href="{{ route('books.search', ['q' => $suggestion['q'], 'type' => $suggestion['type']]) }}"
                        class="inline-flex min-h-[36px] items-center rounded-sm border border-rule bg-surface px-3 text-xs font-medium text-ink transition-colors hover:border-accent hover:text-accent"
                    >
                        {{ $suggestion['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6">
        @if ($recentSaved->isNotEmpty())
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-4">
                <div>
                    <h2 class="font-serif text-2xl font-bold text-ink">Baru Disimpan</h2>
                    <p class="mt-1 text-sm text-ink-muted">Buku terakhir yang Anda tambahkan ke daftar baca lokal.</p>
                </div>
                <a href="{{ route('reading-list.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-accent hover:text-accent-hover underline underline-offset-4">
                    Lihat semua ({{ $readingListCount }})
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 md:gap-x-6">
                @foreach ($recentSaved as $item)
                    <x-book-card
                        :work-id="$item->open_library_key"
                        :title="$item->title"
                        :authors-label="$item->authors ?: 'Penulis tidak diketahui'"
                        :year="$item->first_publish_year"
                        :cover-url="$item->coverUrl('M')"
                        :is-saved="true"
                    />
                @endforeach
            </div>
        @else
            <div class="grid gap-8 border-b border-rule pb-12 md:grid-cols-3">
                <div class="space-y-2">
                    <p class="font-serif text-lg font-bold text-ink">Pencarian Langsung ke Sumber</p>
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Setiap pencarian mengambil data terbaru dari Open Library API menggunakan field yang ringkas agar respons cepat dan hemat permintaan.
                    </p>
                </div>
                <div class="space-y-2">
                    <p class="font-serif text-lg font-bold text-ink">Cache Server Otomatis</p>
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Hasil pencarian, detail buku, dan nama penulis disimpan sementara di cache sehingga query yang sama tidak memanggil API berulang kali.
                    </p>
                </div>
                <div class="space-y-2">
                    <p class="font-serif text-lg font-bold text-ink">Daftar Baca Lokal</p>
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Hanya buku yang Anda simpan yang tercatat di database lokal, bukan seluruh katalog Open Library.
                    </p>
                </div>
            </div>
        @endif
    </section>
@endsection
