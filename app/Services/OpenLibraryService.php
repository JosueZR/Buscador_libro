<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Stichoza\GoogleTranslate\GoogleTranslate;

class OpenLibraryService
{
    protected string $baseUrl = 'https://openlibrary.org';

    public function search(string $query, array $filters = []): array
    {
        // Si estamos en pruebas, no traducimos para no hacerlas lentas ni romperlas
        if (app()->environment('testing')) {
            $searchQuery = $query;
        } else {
            $trToEnglish = new GoogleTranslate('en');
            try {
                $searchQuery = $trToEnglish->translate($query);
            } catch (\Exception $e) {
                Log::error("Error al traducir la búsqueda a inglés: " . $e->getMessage());
                $searchQuery = $query;
            }
        }

        $cacheKey = 'ol_search_' . md5($searchQuery . serialize($filters));

        return Cache::remember($cacheKey, 1800, function () use ($searchQuery, $filters) {
            $params = array_merge([
                'q'       => $searchQuery,
                'limit'   => 18,
                'fields'  => 'key,title,author_name,cover_i,first_publish_year,subject,ratings_average,ratings_count,language,availability',
            ], $filters);

            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->get("{$this->baseUrl}/search.json", $params);

            if ($response->failed()) {
                Log::warning('OpenLibrary search failed', ['query' => $searchQuery, 'status' => $response->status()]);
                return ['docs' => [], 'numFound' => 0];
            }

            return $response->json() ?? ['docs' => [], 'numFound' => 0];
        });
    }

    public function getBook(string $key): array
    {
        $cacheKey = 'ol_book_' . $key;

        return Cache::remember($cacheKey, 3600, function () use ($key) {
            $worksKey = str_starts_with($key, '/works/') ? $key : "/works/{$key}";

            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->get("{$this->baseUrl}{$worksKey}.json");

            if ($response->failed()) {
                Log::warning('OpenLibrary getBook failed', ['key' => $key, 'status' => $response->status()]);
                return [];
            }

            $bookData = $response->json() ?? [];
            
            // Solo traducimos si NO estamos en entorno de pruebas
            if (!app()->environment('testing')) {
                $trToSpanish = new GoogleTranslate('es');

                if (isset($bookData['title'])) {
                    try {
                        $bookData['title'] = $trToSpanish->translate($bookData['title']);
                    } catch (\Exception $e) {}
                }

                if (isset($bookData['description'])) {
                    $descText = is_array($bookData['description']) 
                        ? ($bookData['description']['value'] ?? '') 
                        : $bookData['description'];
                    
                    if (!empty($descText)) {
                        try {
                            $bookData['description'] = $trToSpanish->translate($descText);
                        } catch (\Exception $e) {
                            Log::error("Error al traducir descripción: " . $e->getMessage());
                            $bookData['description'] = $descText;
                        }
                    }
                }
            }

            return $bookData;
        });
    }

    public function getTrending(): array
    {
        return Cache::remember('ol_trending', 3600, function () {
            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->get("{$this->baseUrl}/trending/daily.json", ['limit' => 8]);

            if ($response->failed()) {
                return $this->search('classics', ['limit' => 8]);
            }

            return $response->json() ?? ['works' => []];
        });
    }

    public function coverUrl(?int $coverId, string $size = 'M'): string
    {
        if (! $coverId) {
            return '';
        }
        return "https://covers.openlibrary.org/b/id/{$coverId}-{$size}.jpg";
    }

    public function parseDocs(array $docs): array
    {
        $isTesting = app()->environment('testing');
        $tr = $isTesting ? null : new GoogleTranslate('es');

        return array_map(function ($doc) use ($tr, $isTesting) {
            $coverId = $doc['cover_i'] ?? null;
            
            $subjects = array_slice($doc['subject'] ?? [], 0, 4);
            $translatedSubjects = [];
            
            if ($isTesting) {
                // En pruebas, pasamos los datos tal cual
                $translatedSubjects = $subjects;
                $translatedTitle = $doc['title'] ?? 'Sin título';
            } else {
                // En uso real, traducimos
                foreach($subjects as $subject) {
                    try {
                        $translatedSubjects[] = Cache::remember(
                            'translate_subject_' . md5($subject),
                            86400,
                            fn () => $tr->translate($subject)
                        );
                    } catch (\Exception $e) {
                        $translatedSubjects[] = $subject;
                    }
                }

                $title = $doc['title'] ?? 'Sin título';
                try {
                    $translatedTitle = Cache::remember(
                        'translate_title_' . md5($title),
                        86400,
                        fn () => $tr->translate($title)
                    );
                } catch (\Exception $e) {
                    $translatedTitle = $title;
                }
            }

            return [
                'key'                => $doc['key'] ?? '',
                'short_key'          => str_replace('/works/', '', $doc['key'] ?? ''),
                'title'              => $translatedTitle,
                'author'             => $doc['author_name'][0] ?? 'Autor desconocido',
                'cover_url'          => $this->coverUrl($coverId, 'M'),
                'cover_url_large'    => $this->coverUrl($coverId, 'L'),
                'first_publish_year' => $doc['first_publish_year'] ?? null,
                'rating'             => round($doc['ratings_average'] ?? 0, 1),
                'ratings_count'      => $doc['ratings_count'] ?? 0,
                'subjects'           => $translatedSubjects,
                'languages'          => $doc['language'] ?? [],
            ];
        }, $docs);
    }
}