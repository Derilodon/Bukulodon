@extends('layouts.app')

@section('title', ($book['title'] ?? 'Detail Buku') . ' — Bukulodon')

@section('content')
    <section class="mx-auto max-w-5xl px-4 pt-8 sm:px-6 sm:pt-12">
        <a
            href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
            class="inline-flex min-h-[44px] items-center text-sm font-medium text-ink-muted hover:text-accent transition-colors"
        >
            &larr; Kembali
        </a>

        @if ($errorMessage)
            <div role="alert" class="mt-4 rounded-md border border-danger/30 bg-error-surface p-6">
                <h1 class="font-serif text-xl font-bold text-ink">Detail buku belum dapat dimuat</h1>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $errorMessage }}</p>
                <a
                    href="{{ route('books.show', $workId) }}"
                    class="mt-4 inline-flex min-h-[44px] items-center rounded-md bg-accent px-4 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
                >
                    Muat Ulang
                </a>
            </div>
        @elseif ($book !== null)
            <div class="mt-6 grid gap-8 md:grid-cols-[260px_1fr] md:gap-12">
                <div>
                    <div class="aspect-[2/3] w-full max-w-[260px] overflow-hidden rounded-sm border border-rule bg-paper-deep">
                        @if ($book['cover_url'])
                            <img
                                src="{{ $book['cover_url'] }}"
                                alt="Sampul {{ $book['title'] }}"
                                class="h-full w-full object-cover"
                                onerror="this.classList.add('hidden'); if (this.nextElementSibling) { this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex'); }"
                            >
                            <div class="cover-placeholder hidden h-full w-full flex-col justify-between p-5">
                                <span class="text-xs font-medium uppercase tracking-widest text-ink-muted">Sampul tidak tersedia</span>
                                <span class="font-serif text-xl font-bold leading-snug text-ink">{{ $book['title'] }}</span>
                            </div>
                        @else
                            <div class="cover-placeholder flex h-full w-full flex-col justify-between p-5">
                                <span class="text-xs font-medium uppercase tracking-widest text-ink-muted">Tanpa sampul</span>
                                <span class="font-serif text-xl font-bold leading-snug text-ink">{{ $book['title'] }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-5 max-w-[260px] space-y-2.5">
                        @if ($savedItem)
                            <div class="inline-flex items-center gap-1.5 text-sm font-semibold text-saved">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.33a1 1 0 0 1-1.423.005L3.296 9.3a1 1 0 0 1 1.408-1.42l4.027 4 6.55-6.59a1 1 0 0 1 1.423 0Z" clip-rule="evenodd" />
                                </svg>
                                Sudah di Daftar Baca
                            </div>
                            <form action="{{ route('reading-list.destroy', $savedItem) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="min-h-[44px] w-full cursor-pointer rounded-md border border-rule bg-surface px-4 text-sm font-semibold text-ink hover:border-accent hover:text-accent transition-colors"
                                >
                                    Hapus dari Daftar Baca
                                </button>
                            </form>
                        @else
                            <form action="{{ route('reading-list.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="open_library_key" value="{{ $book['work_id'] }}">
                                <input type="hidden" name="title" value="{{ $book['title'] }}">
                                <input type="hidden" name="authors" value="{{ $book['authors'] !== [] ? implode(', ', $book['authors']) : '' }}">
                                <input type="hidden" name="first_publish_year" value="{{ $book['first_publish_year'] ?? '' }}">
                                <input type="hidden" name="cover_id" value="{{ $book['cover_id'] ?? '' }}">
                                <button
                                    type="submit"
                                    class="min-h-[44px] w-full cursor-pointer rounded-md bg-accent px-4 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
                                >
                                    Simpan ke Daftar Baca
                                </button>
                            </form>
                        @endif

                        <a
                            href="{{ $book['open_library_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-rule bg-surface px-4 text-sm font-medium text-ink hover:border-ink-muted transition-colors"
                        >
                            Lihat di Open Library &nearr;
                        </a>
                    </div>
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-muted">
                        ID Karya: {{ $book['work_id'] }}
                    </p>
                    <h1 class="mt-2 font-serif text-3xl font-bold leading-tight text-ink sm:text-4xl">
                        {{ $book['title'] }}
                    </h1>
                    @if ($book['subtitle'])
                        <p class="mt-2 font-serif text-lg text-ink-muted">{{ $book['subtitle'] }}</p>
                    @endif

                    <dl class="mt-6 grid grid-cols-1 gap-4 border-y border-rule py-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Penulis</dt>
                            <dd class="mt-1 text-base font-medium text-ink">{{ $book['authors_label'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Terbit Pertama</dt>
                            <dd class="mt-1 text-base font-medium text-ink">
                                {{ $book['first_publish_date'] ?: ($book['first_publish_year'] ?: 'Tidak tercatat') }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <h2 class="font-serif text-xl font-bold text-ink">Deskripsi</h2>
                        @if ($book['description'])
                            <p class="mt-3 whitespace-pre-line text-base leading-relaxed text-ink">
                                {{ $book['description'] }}
                            </p>
                        @else
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                                Deskripsi untuk buku ini belum tersedia di arsip Open Library.
                            </p>
                        @endif
                    </div>

                    @if ($book['subjects'] !== [])
                        <div class="mt-8">
                            <h2 class="font-serif text-xl font-bold text-ink">Topik &amp; Subjek</h2>
                            <ul class="mt-3 flex flex-wrap gap-2">
                                @foreach ($book['subjects'] as $subject)
                                    <li class="rounded-sm border border-rule bg-surface px-3 py-1.5 text-xs font-medium text-ink">
                                        {{ $subject }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endsection
