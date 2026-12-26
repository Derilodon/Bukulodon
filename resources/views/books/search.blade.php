@extends('layouts.app')

@section('title', 'Cari: ' . $query . ' — Bukulodon')

@section('content')
    <section class="border-b border-rule bg-paper-deep/40">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
            <x-search-bar :query="$query" :type="$type" :compact="true" />
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6">
        @if ($errorMessage)
            <div role="alert" class="rounded-md border border-danger/30 bg-error-surface p-6">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-danger" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <div class="space-y-3">
                        <h1 class="font-serif text-xl font-bold text-ink">Pencarian gagal dimuat</h1>
                        <p class="text-sm leading-relaxed text-ink-muted">{{ $errorMessage }}</p>
                        <a
                            href="{{ route('books.search', ['q' => $query, 'type' => $type, 'page' => request('page', 1)]) }}"
                            class="inline-flex min-h-[44px] items-center rounded-md bg-accent px-4 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
                        >
                            Coba Lagi
                        </a>
                    </div>
                </div>
            </div>
        @elseif ($results !== null)
            @php
                $typeLabel = match ($type) {
                    'title' => 'judul',
                    'author' => 'penulis',
                    default => 'judul & penulis',
                };
            @endphp

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-rule pb-4">
                <div>
                    <h1 class="font-serif text-2xl font-bold text-ink sm:text-3xl">
                        Hasil untuk &ldquo;{{ $query }}&rdquo;
                    </h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        Ditemukan {{ number_format($results['total'], 0, ',', '.') }} hasil ({{ $typeLabel }})
                        @if ($results['items'] !== [])
                            &middot; halaman {{ $results['current_page'] }} dari {{ $results['last_page'] }}
                        @endif
                    </p>
                </div>
            </div>

            @if ($results['items'] === [])
                <div class="py-16 text-center">
                    <h2 class="font-serif text-2xl font-bold text-ink">Tidak ada buku yang cocok</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-muted">
                        Coba gunakan kata kunci yang lebih singkat, periksa ejaan, atau ubah filter pencarian ke <strong>Semua</strong>.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        @if ($type !== 'all')
                            <a
                                href="{{ route('books.search', ['q' => $query, 'type' => 'all']) }}"
                                class="inline-flex min-h-[44px] items-center rounded-md bg-accent px-5 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
                            >
                                Cari di Semua Filter
                            </a>
                        @endif
                        <a
                            href="{{ route('home') }}"
                            class="inline-flex min-h-[44px] items-center rounded-md border border-rule bg-surface px-5 text-sm font-semibold text-ink hover:border-ink-muted transition-colors"
                        >
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-10">
                    @foreach ($results['items'] as $book)
                        <x-book-card
                            :work-id="$book['work_id']"
                            :title="$book['title']"
                            :authors-label="$book['authors_label']"
                            :year="$book['first_publish_year']"
                            :cover-url="$book['cover_url']"
                            :is-saved="in_array($book['work_id'], $savedKeys, true)"
                        />
                    @endforeach
                </div>

                @if ($results['last_page'] > 1)
                    <nav aria-label="Paginasi hasil pencarian" class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-6">
                        <div>
                            @if ($results['current_page'] > 1)
                                <a
                                    href="{{ route('books.search', ['q' => $query, 'type' => $type, 'page' => $results['current_page'] - 1]) }}"
                                    class="inline-flex min-h-[44px] items-center rounded-md border border-rule bg-surface px-4 text-sm font-semibold text-ink hover:border-accent hover:text-accent transition-colors"
                                >
                                    &larr; Sebelumnya
                                </a>
                            @endif
                        </div>

                        <p class="text-sm text-ink-muted">
                            Halaman <span class="font-semibold text-ink">{{ $results['current_page'] }}</span> dari <span class="font-semibold text-ink">{{ $results['last_page'] }}</span>
                        </p>

                        <div>
                            @if ($results['current_page'] < $results['last_page'])
                                <a
                                    href="{{ route('books.search', ['q' => $query, 'type' => $type, 'page' => $results['current_page'] + 1]) }}"
                                    class="inline-flex min-h-[44px] items-center rounded-md border border-rule bg-surface px-4 text-sm font-semibold text-ink hover:border-accent hover:text-accent transition-colors"
                                >
                                    Berikutnya &rarr;
                                </a>
                            @endif
                        </div>
                    </nav>
                @endif
            @endif
        @endif
    </section>
@endsection
