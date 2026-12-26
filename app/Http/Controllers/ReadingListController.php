<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReadingListRequest;
use App\Models\ReadingListItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReadingListController extends Controller
{
    public function index(): View
    {
        $items = ReadingListItem::query()
            ->latest()
            ->get();

        return view('reading-list.index', [
            'items' => $items,
            'readingListCount' => $items->count(),
        ]);
    }

    public function store(StoreReadingListRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $item = ReadingListItem::query()->firstOrCreate(
            ['open_library_key' => $validated['open_library_key']],
            [
                'title' => $validated['title'],
                'authors' => $validated['authors'] ?? null,
                'first_publish_year' => $validated['first_publish_year'] ?? null,
                'cover_id' => $validated['cover_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ],
        );

        $message = $item->wasRecentlyCreated
            ? "\"{$item->title}\" ditambahkan ke daftar baca."
            : "\"{$item->title}\" sudah ada di daftar baca.";

        return back()->with('status', $message);
    }

    public function destroy(ReadingListItem $item): RedirectResponse
    {
        $title = $item->title;
        $item->delete();

        return back()->with('status', "\"{$title}\" dihapus dari daftar baca.");
    }
}
