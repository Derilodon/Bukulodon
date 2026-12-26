<?php

namespace App\Services;

use App\Exceptions\OpenLibraryException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenLibraryService
{
    private const SEARCH_FIELDS = 'key,title,author_name,first_publish_year,cover_i,edition_count';

    private const MAX_RESULTS = 600;

    private const MAX_AUTHORS_PER_WORK = 5;

    private const MAX_SUBJECTS_PER_WORK = 10;

    public function __construct(
        private ?string $baseUrl = null,
        private ?string $coversUrl = null,
        private ?string $userAgent = null,
        private ?int $timeout = null,
        private ?int $retryTimes = null,
        private ?int $retrySleepMs = null,
    ) {
        $this->baseUrl = rtrim($baseUrl ?? config('services.openlibrary.base_url'), '/');
        $this->coversUrl = rtrim($coversUrl ?? config('services.openlibrary.covers_url'), '/');
        $this->userAgent = $userAgent ?? config('services.openlibrary.user_agent');
        $this->timeout = $timeout ?? (int) config('services.openlibrary.timeout', 10);
        $this->retryTimes = $retryTimes ?? (int) config('services.openlibrary.retry_times', 2);
        $this->retrySleepMs = $retrySleepMs ?? (int) config('services.openlibrary.retry_sleep_ms', 300);
    }

    /**
     * @return array{
     *     items: array<int, array<string, mixed>>,
     *     total: int,
     *     capped_total: int,
     *     current_page: int,
     *     per_page: int,
     *     last_page: int
     * }
     *
     * @throws OpenLibraryException
     */
    public function searchBooks(string $query, string $type = 'all', int $page = 1, int $perPage = 12): array
    {
        $normalizedQuery = trim(preg_replace('/\s+/', ' ', $query) ?? '');
        $type = in_array($type, ['all', 'title', 'author'], true) ? $type : 'all';
        $page = max(1, $page);
        $perPage = max(1, min(24, $perPage));

        $cacheKey = 'openlibrary:search:'.md5(strtolower("{$type}|{$normalizedQuery}|{$page}|{$perPage}"));
        $ttl = (int) config('services.openlibrary.cache_ttl.search', 900);

        return Cache::remember($cacheKey, $ttl, function () use ($normalizedQuery, $type, $page, $perPage): array {
            $params = [
                'page' => $page,
                'limit' => $perPage,
                'fields' => self::SEARCH_FIELDS,
            ];

            match ($type) {
                'title' => $params['title'] = $normalizedQuery,
                'author' => $params['author'] = $normalizedQuery,
                default => $params['q'] = $normalizedQuery,
            };

            $payload = $this->getJson('/search.json', $params);

            $docs = is_array($payload['docs'] ?? null) ? $payload['docs'] : [];
            $total = max(0, (int) ($payload['numFound'] ?? 0));
            $cappedTotal = min($total, self::MAX_RESULTS);
            $lastPage = max(1, (int) ceil($cappedTotal / $perPage));

            $items = [];
            foreach ($docs as $doc) {
                $workId = self::extractWorkId($doc['key'] ?? null);
                if ($workId === null) {
                    continue;
                }

                $authors = array_values(array_filter(
                    is_array($doc['author_name'] ?? null) ? $doc['author_name'] : [],
                    fn ($name): bool => is_string($name) && trim($name) !== '',
                ));
                $coverId = isset($doc['cover_i']) && is_numeric($doc['cover_i']) && (int) $doc['cover_i'] > 0
                    ? (int) $doc['cover_i']
                    : null;

                $items[] = [
                    'work_id' => $workId,
                    'title' => trim((string) ($doc['title'] ?? 'Tanpa Judul')),
                    'authors' => $authors,
                    'authors_label' => $authors !== [] ? implode(', ', array_slice($authors, 0, 3)) : 'Penulis tidak diketahui',
                    'first_publish_year' => isset($doc['first_publish_year']) && is_numeric($doc['first_publish_year'])
                        ? (int) $doc['first_publish_year']
                        : null,
                    'cover_id' => $coverId,
                    'cover_url' => $this->coverUrl($coverId, 'M'),
                    'edition_count' => max(0, (int) ($doc['edition_count'] ?? 0)),
                ];
            }

            return [
                'items' => $items,
                'total' => $total,
                'capped_total' => $cappedTotal,
                'current_page' => $page,
                'per_page' => $perPage,
                'last_page' => $lastPage,
            ];
        });
    }

    /**
     * @return array{
     *     work_id: string,
     *     title: string,
     *     subtitle: ?string,
     *     description: ?string,
     *     authors: array<int, string>,
     *     authors_label: string,
     *     first_publish_date: ?string,
     *     first_publish_year: ?int,
     *     cover_id: ?int,
     *     cover_url: ?string,
     *     subjects: array<int, string>,
     *     open_library_url: string
     * }
     *
     * @throws OpenLibraryException
     */
    public function getWorkDetail(string $workId): array
    {
        if (! preg_match('/^OL\d+W$/', $workId)) {
            throw OpenLibraryException::notFound();
        }

        $cacheKey = "openlibrary:work:{$workId}";
        $ttl = (int) config('services.openlibrary.cache_ttl.work', 21600);

        return Cache::remember($cacheKey, $ttl, function () use ($workId): array {
            $payload = $this->getJson("/works/{$workId}.json");

            $coverId = null;
            foreach (is_array($payload['covers'] ?? null) ? $payload['covers'] : [] as $candidate) {
                if (is_numeric($candidate) && (int) $candidate > 0) {
                    $coverId = (int) $candidate;
                    break;
                }
            }

            $authors = $this->resolveAuthors($payload['authors'] ?? []);
            $firstPublishDate = isset($payload['first_publish_date']) && is_string($payload['first_publish_date'])
                ? trim($payload['first_publish_date'])
                : null;
            $firstPublishYear = $this->extractYear($firstPublishDate);

            $subjects = [];
            foreach (is_array($payload['subjects'] ?? null) ? $payload['subjects'] : [] as $subject) {
                if (is_string($subject)) {
                    $clean = trim($subject);
                    if ($clean !== '' && strlen($clean) <= 40) {
                        $subjects[] = $clean;
                    }
                }
                if (count($subjects) >= self::MAX_SUBJECTS_PER_WORK) {
                    break;
                }
            }

            return [
                'work_id' => $workId,
                'title' => trim((string) ($payload['title'] ?? 'Tanpa Judul')),
                'subtitle' => isset($payload['subtitle']) && is_string($payload['subtitle'])
                    ? trim($payload['subtitle'])
                    : null,
                'description' => $this->normalizeDescription($payload['description'] ?? null),
                'authors' => $authors,
                'authors_label' => $authors !== [] ? implode(', ', $authors) : 'Penulis tidak diketahui',
                'first_publish_date' => $firstPublishDate,
                'first_publish_year' => $firstPublishYear,
                'cover_id' => $coverId,
                'cover_url' => $this->coverUrl($coverId, 'L'),
                'subjects' => array_values(array_unique($subjects)),
                'open_library_url' => "{$this->baseUrl}/works/{$workId}",
            ];
        });
    }

    public function getAuthorName(string $authorId): ?string
    {
        if (! preg_match('/^OL\d+A$/', $authorId)) {
            return null;
        }

        $cacheKey = "openlibrary:author:{$authorId}";
        $ttl = (int) config('services.openlibrary.cache_ttl.author', 86400);

        return Cache::remember($cacheKey, $ttl, function () use ($authorId): ?string {
            try {
                $payload = $this->getJson("/authors/{$authorId}.json");
                $name = isset($payload['name']) && is_string($payload['name'])
                    ? trim($payload['name'])
                    : '';

                return $name !== '' ? $name : null;
            } catch (OpenLibraryException $e) {
                Log::warning('Open Library author lookup failed', [
                    'author_id' => $authorId,
                    'status' => $e->statusCode,
                ]);

                return null;
            }
        });
    }

    public function coverUrl(?int $coverId, string $size = 'M'): ?string
    {
        if ($coverId === null || $coverId <= 0) {
            return null;
        }

        $size = in_array($size, ['S', 'M', 'L'], true) ? $size : 'M';

        return "{$this->coversUrl}/b/id/{$coverId}-{$size}.jpg";
    }

    public static function extractWorkId(mixed $key): ?string
    {
        if (! is_string($key)) {
            return null;
        }

        if (preg_match('#^/works/(OL\d+W)$#', trim($key), $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     *
     * @throws OpenLibraryException
     */
    private function getJson(string $path, array $query = []): array
    {
        try {
            $response = $this->client()->get($path, $query);
        } catch (ConnectionException $e) {
            Log::warning('Open Library connection error', [
                'path' => $path,
                'message' => $e->getMessage(),
            ]);

            throw OpenLibraryException::connectionFailed($e);
        } catch (RequestException $e) {
            return $this->handleFailedResponse($path, $e->response);
        }

        if ($response->failed()) {
            return $this->handleFailedResponse($path, $response);
        }

        $json = $response->json();

        return is_array($json) ? $json : [];
    }

    /**
     * @throws OpenLibraryException
     */
    private function handleFailedResponse(string $path, Response $response): never
    {
        $status = $response->status();

        if ($status === 404) {
            throw OpenLibraryException::notFound();
        }

        if ($status === 429) {
            Log::warning('Open Library rate limit hit', ['path' => $path]);
            throw OpenLibraryException::rateLimited();
        }

        Log::error('Open Library request failed', [
            'path' => $path,
            'status' => $status,
        ]);

        throw OpenLibraryException::unexpectedStatus($status);
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->withHeaders([
                'User-Agent' => $this->userAgent,
                'Accept' => 'application/json',
            ])
            ->timeout($this->timeout)
            ->retry(
                $this->retryTimes,
                $this->retrySleepMs,
                fn (\Exception $exception): bool => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException && $exception->response->serverError()),
                throw: false,
            );
    }

    /**
     * @param  mixed  $rawAuthors
     * @return array<int, string>
     */
    private function resolveAuthors(mixed $rawAuthors): array
    {
        if (! is_array($rawAuthors)) {
            return [];
        }

        $names = [];
        foreach (array_slice($rawAuthors, 0, self::MAX_AUTHORS_PER_WORK) as $entry) {
            $authorKey = $entry['author']['key'] ?? $entry['key'] ?? null;
            if (! is_string($authorKey)) {
                continue;
            }

            if (preg_match('#^/authors/(OL\d+A)$#', trim($authorKey), $matches) === 1) {
                $name = $this->getAuthorName($matches[1]);
                if ($name !== null) {
                    $names[] = $name;
                }
            }
        }

        return array_values(array_unique($names));
    }

    private function normalizeDescription(mixed $description): ?string
    {
        $raw = match (true) {
            is_string($description) => $description,
            is_array($description) && is_string($description['value'] ?? null) => $description['value'],
            default => '',
        };

        $clean = trim($raw);
        if ($clean === '') {
            return null;
        }

        // Open Library descriptions sometimes end with citation markers separated by "----------"
        $clean = preg_split('/\r?\n-{5,}\r?\n/', $clean)[0] ?? $clean;

        return trim($clean) !== '' ? trim($clean) : null;
    }

    private function extractYear(?string $date): ?int
    {
        if ($date === null || $date === '') {
            return null;
        }

        if (preg_match('/\b(\d{4})\b/', $date, $matches) === 1) {
            return (int) $matches[1];
        }

        return null;
    }
}
