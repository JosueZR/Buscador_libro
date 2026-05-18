<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenLibraryService
{
    protected string $baseUrl = 'https://openlibrary.org';

    /**
     * Search books by query with optional filters.
     *
     * @param  string  $query
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function search(string $query, array $filters = []): array
    {
        $cacheKey = 'ol_search_' . md5($query . serialize($filters));

        return Cache::remember($cacheKey, 1800, function () use ($query, $filters) {
            $params = array_merge([
                'q'       => $query,
                'limit'   => 18,
                'fields'  => 'key,title,author_name,cover_i,first_publish_year,subject,ratings_average,ratings_count,language,availability',
            ], $filters);

            $response = Http::timeout(10)->get("{$this->baseUrl}/search.json", $params);

            if ($response->failed()) {
                Log::warning('OpenLibrary search failed', ['query' => $query, 'status' => $response->status()]);
                return ['docs' => [], 'numFound' => 0];
            }

            return $response->json() ?? ['docs' => [], 'numFound' => 0];
        });
    }

    /**
     * Get a single book by its Open Library works key.
     *
     * @param  string  $key  e.g. "OL45804W"
     * @return array<string, mixed>
     */
    public function getBook(string $key): array
    {
        $cacheKey = 'ol_book_' . $key;

        return Cache::remember($cacheKey, 3600, function () use ($key) {
            $worksKey = str_starts_with($key, '/works/') ? $key : "/works/{$key}";

            $response = Http::timeout(10)->get("{$this->baseUrl}{$worksKey}.json");

            if ($response->failed()) {
                Log::warning('OpenLibrary getBook failed', ['key' => $key, 'status' => $response->status()]);
                return [];
            }

            return $response->json() ?? [];
        });
    }

    /**
     * Get featured / trending books (uses the "trending/daily" endpoint).
     *
     * @return array<string, mixed>
     */
    public function getTrending(): array
    {
        return Cache::remember('ol_trending', 3600, function () {
            $response = Http::timeout(10)->get("{$this->baseUrl}/trending/daily.json", ['limit' => 8]);

            if ($response->failed()) {
                // Fallback to a curated search
                return $this->search('classics', ['limit' => 8]);
            }

            return $response->json() ?? ['works' => []];
        });
    }

    /**
     * Build a cover URL from a cover_i ID.
     *
     * @param  int|null  $coverId
     * @param  string  $size  'S', 'M', 'L'
     */
    public function coverUrl(?int $coverId, string $size = 'M'): string
    {
        if (! $coverId) {
            return '';
        }

        return "https://covers.openlibrary.org/b/id/{$coverId}-{$size}.jpg";
    }

    /**
     * Parse docs array into a normalised book list.
     *
     * @param  array<int, mixed>  $docs
     * @return array<int, array<string, mixed>>
     */
    public function parseDocs(array $docs): array
    {
        return array_map(function ($doc) {
            $coverId = $doc['cover_i'] ?? null;

            return [
                'key'                => $doc['key'] ?? '',
                'short_key'          => str_replace('/works/', '', $doc['key'] ?? ''),
                'title'              => $doc['title'] ?? 'Sin título',
                'author'             => $doc['author_name'][0] ?? 'Autor desconocido',
                'cover_url'          => $this->coverUrl($coverId, 'M'),
                'cover_url_large'    => $this->coverUrl($coverId, 'L'),
                'first_publish_year' => $doc['first_publish_year'] ?? null,
                'rating'             => round($doc['ratings_average'] ?? 0, 1),
                'ratings_count'      => $doc['ratings_count'] ?? 0,
                'subjects'           => array_slice($doc['subject'] ?? [], 0, 4),
                'languages'          => $doc['language'] ?? [],
            ];
        }, $docs);
    }
}
