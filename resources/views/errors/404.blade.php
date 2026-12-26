@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan — Bukulodon')

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-20 text-center sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">404</p>
        <h1 class="mt-3 font-serif text-3xl font-bold text-ink sm:text-4xl">Halaman atau buku tidak ditemukan</h1>
        <p class="mt-3 text-sm leading-relaxed text-ink-muted">
            Pastikan alamat yang dituju benar, atau cari ulang judul buku dari beranda.
        </p>
        <a
            href="{{ route('home') }}"
            class="mt-6 inline-flex min-h-[44px] items-center rounded-md bg-accent px-5 text-sm font-semibold text-white hover:bg-accent-hover transition-colors"
        >
            Kembali ke Beranda
        </a>
    </section>
@endsection
