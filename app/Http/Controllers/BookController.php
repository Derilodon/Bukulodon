<?php

namespace App\Http\Controllers;

use App\Exceptions\OpenLibraryException;
use App\Http\Requests\SearchBooksRequest;
use App\Models\ReadingListItem;
use App\Services\OpenLibraryService;
use Illuminate\Contracts\View\View;

class BookController extends Controller
{
    private const SUGGESTED_SEARCHES = [
        ['label' => 'Bumi Manusia', 'q' => 'Bumi Manusia', 'type' => 'title'],
        ['label' => 'Pramoedya Ananta Toer', 'q' => 'Pramoedya Ananta Toer', 'type' => 'author'],
        ['label' => 'Haruki Murakami', 'q' => 'Haruki Murakami', 'type' => 'author'],
        ['label' => 'Clean Code', 'q' => 'Clean Code', 'type' => 'title'],
        ['label' => 'Dune', 'q' => 'Dune', 'type' => 'title'],
        ['label' => 'Laskar Pelangi', 'q' => 'Laskar Pelangi', 'type' => 'title'],
    ];

    public function __construct(
        private readonly OpenLibraryService $openLibrary,
    ) {}

    public function index(): View
    {
        $recentSaved = ReadingListItem::query()
            ->latest()
            ->limit(4)
            ->get();

        return view('books.index', [
            'suggestedSearches' => self::SUGGESTED_SEARCHES,
            'recentSaved' => $recentSaved,
            'readingListCount' => ReadingListItem::query()->count(),
        ]);
    }

    public function search(SearchBooksRequest $request): View
    {
        $validated = $request->validated();
        $query = $validated['q'];
        $type = $validated['type'];
        $page = (int) $validated['page'];

        $results = null;
        $errorMessage = null;

        try {
            $results = $this->openLibrary->searchBooks($query, $type, $page, 12);
        } catch (OpenLibraryException $e) {
            $errorMessage = $e->getMessage();
        }

        $savedKeys = [];
        if ($results !== null && $results['items'] !== []) {
            $workIds = array_column($results['items'], 'work_id');
            $savedKeys = ReadingListItem::query()
                ->whereIn('open_library_key', $workIds)
                ->pluck('open_library_key')
                ->all();
        }

        return view('books.search', [
            'query' => $query,
            'type' => $type,
            'results' => $results,
            'errorMessage' => $errorMessage,
            'savedKeys' => $savedKeys,
            'readingListCount' => ReadingListItem::query()->count(),
        ]);
    }

    public function show(string $workId): View
    {
        $book = null;
        $errorMessage = null;

        try {
            $book = $this->openLibrary->getWorkDetail($workId);
        } catch (OpenLibraryException $e) {
            if ($e->statusCode === 404) {
                abort(404, $e->getMessage());
            }

            $errorMessage = $e->getMessage();
        }

        $savedItem = ReadingListItem::query()
            ->where('open_library_key', $workId)
            ->first();

        return view('books.show', [
            'workId' => $workId,
            'book' => $book,
            'errorMessage' => $errorMessage,
            'savedItem' => $savedItem,
            'readingListCount' => ReadingListItem::query()->count(),
        ]);
    }
}
