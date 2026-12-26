@props([
    'query' => '',
    'type' => 'all',
    'compact' => false,
])

<form
    action="{{ route('books.search') }}"
    method="GET"
    role="search"
    class="w-full"
    novalidate
>
    <div class="flex flex-col gap-2.5 sm:flex-row sm:items-stretch">
        <div class="relative flex-1 min-w-0">
            <label for="book-search-input" class="sr-only">Cari judul buku atau nama penulis</label>
            <svg
                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-muted"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input
                id="book-search-input"
                type="search"
                name="q"
                value="{{ old('q', $query) }}"
                placeholder="Contoh: Bumi Manusia, Haruki Murakami, Clean Code"
                required
                minlength="2"
                maxlength="120"
                class="min-h-[48px] w-full rounded-md border border-rule bg-surface pl-11 pr-4 text-base text-ink placeholder:text-ink-muted/75 hover:border-ink-muted focus:border-accent"
            >
        </div>

        <div class="sm:w-40">
            <label for="book-search-type" class="sr-only">Filter pencarian</label>
            <select
                id="book-search-type"
                name="type"
                class="h-12 w-full rounded-md border border-rule bg-surface px-3 py-0 text-sm font-medium leading-normal text-ink hover:border-ink-muted focus:border-accent"
            >
                <option value="all" @selected(old('type', $type) === 'all')>Semua</option>
                <option value="title" @selected(old('type', $type) === 'title')>Judul</option>
                <option value="author" @selected(old('type', $type) === 'author')>Penulis</option>
            </select>
        </div>

        <button
            type="submit"
            class="min-h-[48px] shrink-0 cursor-pointer rounded-md bg-accent px-6 text-sm font-semibold text-white transition-colors hover:bg-accent-hover"
        >
            Cari Buku
        </button>
    </div>

    @if ($errors->has('q') || $errors->has('type') || $errors->has('page'))
        <div role="alert" class="mt-2.5 flex items-center gap-2 text-sm font-medium text-danger">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span>{{ $errors->first('q') ?: $errors->first('type') ?: $errors->first('page') }}</span>
        </div>
    @elseif (! $compact)
        <p class="mt-2 text-xs text-ink-muted">
            Minimal 2 karakter. Filter membantu mempersempit hasil berdasarkan judul atau nama penulis.
        </p>
    @endif
</form>
