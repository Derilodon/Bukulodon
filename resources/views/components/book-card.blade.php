@props([
    'workId',
    'title',
    'authorsLabel' => 'Penulis tidak diketahui',
    'year' => null,
    'coverUrl' => null,
    'isSaved' => false,
    'savedItemId' => null,
])

<article class="group flex h-full flex-col">
    <a href="{{ route('books.show', $workId) }}" class="block flex-1">
        <div class="relative aspect-[2/3] w-full overflow-hidden rounded-sm border border-rule bg-paper-deep transition-colors group-hover:border-accent/60">
            @if ($coverUrl)
                <img
                    src="{{ $coverUrl }}"
                    alt="Sampul {{ $title }}"
                    loading="lazy"
                    class="h-full w-full object-cover"
                    onerror="this.classList.add('hidden'); if (this.nextElementSibling) { this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex'); }"
                >
                <div class="cover-placeholder hidden h-full w-full flex-col justify-between p-4 text-left">
                    <span class="text-[11px] font-medium uppercase tracking-widest text-ink-muted">Sampul tidak tersedia</span>
                    <span class="font-serif text-lg font-bold leading-snug text-ink line-clamp-4">{{ $title }}</span>
                </div>
            @else
                <div class="cover-placeholder flex h-full w-full flex-col justify-between p-4 text-left">
                    <span class="text-[11px] font-medium uppercase tracking-widest text-ink-muted">Tanpa sampul</span>
                    <span class="font-serif text-lg font-bold leading-snug text-ink line-clamp-4">{{ $title }}</span>
                </div>
            @endif

            @if ($isSaved)
                <span class="absolute right-2 top-2 inline-flex items-center gap-1 rounded-sm bg-saved px-2 py-1 text-[11px] font-semibold text-white">
                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.33a1 1 0 0 1-1.423.005L3.296 9.3a1 1 0 0 1 1.408-1.42l4.027 4 6.55-6.59a1 1 0 0 1 1.423 0Z" clip-rule="evenodd" />
                    </svg>
                    Disimpan
                </span>
            @endif
        </div>

        <div class="mt-3 space-y-1">
            <h3 class="font-serif text-base font-bold leading-snug text-ink line-clamp-2 group-hover:text-accent transition-colors">
                {{ $title }}
            </h3>
            <p class="text-sm text-ink-muted line-clamp-1">
                {{ $authorsLabel }}
            </p>
            @if ($year)
                <p class="text-xs font-medium text-ink-muted">
                    Terbit pertama {{ $year }}
                </p>
            @endif
        </div>
    </a>

    @if ($savedItemId !== null)
        <form action="{{ route('reading-list.destroy', $savedItemId) }}" method="POST" class="mt-3 pt-3 border-t border-rule/80">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="min-h-[44px] w-full cursor-pointer rounded-md border border-rule bg-surface px-3 text-xs font-semibold text-ink transition-colors hover:border-accent hover:text-accent"
            >
                Hapus dari Daftar Baca
            </button>
        </form>
    @endif
</article>
