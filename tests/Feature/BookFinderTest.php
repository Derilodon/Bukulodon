<?php

namespace Tests\Feature;

use App\Models\ReadingListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookFinderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_homepage_renders_with_search_bar(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Bukulodon');
        $response->assertSee('Cari Buku');
        $response->assertSee('Daftar Baca');
    }

    public function test_search_validates_minimum_query_length(): void
    {
        $response = $this->from(route('home'))->get(route('books.search', ['q' => 'a']));

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors('q');
    }

    public function test_search_fetches_books_sends_user_agent_and_caches_results(): void
    {
        Http::fake([
            'openlibrary.org/search.json*' => Http::response([
                'numFound' => 1,
                'docs' => [
                    [
                        'key' => '/works/OL45804W',
                        'title' => 'Bumi Manusia',
                        'author_name' => ['Pramoedya Ananta Toer'],
                        'first_publish_year' => 1980,
                        'cover_i' => 123456,
                        'edition_count' => 12,
                    ],
                ],
            ], 200),
        ]);

        $first = $this->get(route('books.search', ['q' => 'Bumi Manusia', 'type' => 'title']));
        $second = $this->get(route('books.search', ['q' => '  bumi   manusia ', 'type' => 'title']));

        $first->assertOk();
        $first->assertSee('Bumi Manusia');
        $first->assertSee('Pramoedya Ananta Toer');
        $first->assertSee('1980');
        $first->assertSee('https://covers.openlibrary.org/b/id/123456-M.jpg');

        $second->assertOk();

        Http::assertSentCount(1);
        Http::assertSent(function (Request $request): bool {
            return str_contains($request->url(), '/search.json')
                && $request->hasHeader('User-Agent')
                && $request['title'] === 'Bumi Manusia'
                && str_contains((string) $request['fields'], 'cover_i');
        });
    }

    public function test_search_displays_friendly_error_when_api_rate_limits(): void
    {
        Http::fake([
            'openlibrary.org/search.json*' => Http::response([], 429),
        ]);

        $response = $this->get(route('books.search', ['q' => 'Dune', 'type' => 'all']));

        $response->assertOk();
        $response->assertSee('Pencarian gagal dimuat');
        $response->assertSee('dibatasi sementara');
    }

    public function test_book_detail_resolves_author_and_normalizes_object_description(): void
    {
        Http::fake([
            'openlibrary.org/works/OL45804W.json' => Http::response([
                'title' => 'Bumi Manusia',
                'description' => [
                    'type' => '/type/text',
                    'value' => "Kisah Minke di Hindia Belanda.\r\n----------\r\nSource citation",
                ],
                'first_publish_date' => 'August 1980',
                'covers' => [-1, 654321],
                'subjects' => ['Indonesian fiction', 'Historical fiction'],
                'authors' => [
                    ['author' => ['key' => '/authors/OL12345A']],
                ],
            ], 200),
            'openlibrary.org/authors/OL12345A.json' => Http::response([
                'name' => 'Pramoedya Ananta Toer',
            ], 200),
        ]);

        $response = $this->get(route('books.show', 'OL45804W'));

        $response->assertOk();
        $response->assertSee('Bumi Manusia');
        $response->assertSee('Pramoedya Ananta Toer');
        $response->assertSee('Kisah Minke di Hindia Belanda.');
        $response->assertDontSee('Source citation');
        $response->assertSee('https://covers.openlibrary.org/b/id/654321-L.jpg');
    }

    public function test_book_detail_returns_404_for_missing_or_invalid_work(): void
    {
        Http::fake([
            'openlibrary.org/works/OL999999W.json' => Http::response([], 404),
        ]);

        $this->get('/books/not-a-valid-id')->assertNotFound();
        $this->get(route('books.show', 'OL999999W'))->assertNotFound();
    }

    public function test_user_can_add_deduplicate_view_and_remove_reading_list_item(): void
    {
        $payload = [
            'open_library_key' => 'OL45804W',
            'title' => 'Bumi Manusia',
            'authors' => 'Pramoedya Ananta Toer',
            'first_publish_year' => 1980,
            'cover_id' => 123456,
        ];

        $this->from(route('home'))->post(route('reading-list.store'), $payload)
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');

        $this->from(route('home'))->post(route('reading-list.store'), $payload)
            ->assertRedirect(route('home'));

        $this->assertDatabaseCount('reading_list_items', 1);

        $item = ReadingListItem::firstOrFail();

        $this->get(route('reading-list.index'))
            ->assertOk()
            ->assertSee('Bumi Manusia')
            ->assertSee('Pramoedya Ananta Toer');

        $this->from(route('reading-list.index'))
            ->delete(route('reading-list.destroy', $item))
            ->assertRedirect(route('reading-list.index'));

        $this->assertDatabaseCount('reading_list_items', 0);
    }
}
