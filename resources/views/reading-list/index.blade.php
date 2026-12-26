@extends('layouts.app')

@section('title', 'Daftar Baca — Bukulodon')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-5">
            <div>
                <h1 class="font-serif text-3xl font-bold text-ink sm:text-4xl">Daftar Baca</h1>
                <p class="mt-1.5 text-sm text-ink-muted">
                    {{ $items->count() }} buku tersimpan di database lokal.
                </p>
            </div>
            <a
                href="{{ route('home') }}"
                class="inline-flex min-h-[44px] items-center rounded-md border border-rule bg-surface px-4 text-sm font-semibold text-ink hover:border-accent hover:text-accent transition-colors"
            >
                Cari Buku Lain
            </a>
        </div>

        @if ($items->isEmpty())
            <div class="py-16 text-center">
                <h2 class="font-serif text-2xl font-bold text-ink">Daftar baca masih kosong</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-muted">
                    Cari buku favorit Anda lalu tekan <strong>Simpan ke Daftar Baca</strong> di halaman detail buku.
                </p>
                <a
                    href="{{ route('home') }}"
                    class="mt-6 inline-flex min-h-[44px] items-center rounded-md bg-accent px-5 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
                >
                    Mulai Mencari Buku
                </a>
            </div>
        @else
            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-10">
                @foreach ($items as $item)
                    <x-book-card
                        :work-id="$item->open_library_key"
                        :title="$item->title"
                        :authors-label="$item->authors ?: 'Penulis tidak diketahui'"
                        :year="$item->first_publish_year"
                        :cover-url="$item->coverUrl('M')"
                        :is-saved="true"
                        :saved-item-id="$item->id"
                    />
                @endforeach
            </div>
        @endif
    </section>
@endsection
