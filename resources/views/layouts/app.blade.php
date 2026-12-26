<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bukulodon') — Pencarian &amp; Daftar Baca Buku</title>
    <meta name="description" content="Cari dan jelajahi buku berdasarkan judul atau penulis dari katalog Open Library, lalu simpan buku pilihan ke daftar baca.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-paper text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded focus:bg-accent focus:px-4 focus:py-2 focus:text-white">
        Lompat ke konten utama
    </a>

    <header class="border-b border-rule bg-paper/95">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-2.5 text-ink hover:text-accent transition-colors">
                <svg class="h-6 w-6 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H11a1 1 0 0 1 1 1v16a1 1 0 0 0-1-1H4.5A2.5 2.5 0 0 0 2 21.5z" />
                    <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H13a1 1 0 0 0-1 1v16a1 1 0 0 1 1-1h6.5a2.5 2.5 0 0 1 2.5 2.5z" />
                </svg>
                <span class="font-serif text-xl font-bold tracking-tight">Bukulodon</span>
            </a>

            <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-5">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-[44px] items-center px-2 text-sm font-medium transition-colors {{ request()->routeIs('home', 'books.*') ? 'text-accent underline underline-offset-8 decoration-2' : 'text-ink-muted hover:text-ink' }}"
                >
                    Jelajahi
                </a>
                <a
                    href="{{ route('reading-list.index') }}"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-md border px-3 text-sm font-medium transition-colors {{ request()->routeIs('reading-list.*') ? 'border-accent bg-accent text-white' : 'border-rule bg-surface text-ink hover:border-ink-muted' }}"
                >
                    <span>Daftar Baca</span>
                    <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-sm px-1 text-xs font-semibold {{ request()->routeIs('reading-list.*') ? 'bg-white/20 text-white' : 'bg-paper-deep text-ink' }}">
                        {{ $readingListCount ?? 0 }}
                    </span>
                </a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @if (session('status'))
            <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">
                <div role="status" class="flex items-center gap-2.5 rounded-md border border-saved/30 bg-saved-surface px-4 py-3 text-sm font-medium text-saved">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.33a1 1 0 0 1-1.423.005L3.296 9.3a1 1 0 0 1 1.408-1.42l4.027 4 6.55-6.59a1 1 0 0 1 1.423 0Z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-rule bg-paper-deep/60">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-8 text-sm text-ink-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="font-serif text-ink">Bukulodon</p>
            <p>
                Data buku dan sampul berasal dari
                <a href="https://openlibrary.org/developers/api" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:text-accent">
                    Open Library API
                </a>
                dan disimpan sementara melalui cache server.
            </p>
        </div>
    </footer>
</body>
</html>
