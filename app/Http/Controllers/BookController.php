<?php

namespace App\Http\Controllers;

use App\Services\OpenLibraryService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(protected OpenLibraryService $library) {}

    /**
     * Home screen: trending + featured books.
     */
    public function index()
    {
        $trending = $this->library->getTrending();

        // getTrending may return { works: [...] } or { docs: [...] }
        $rawDocs = $trending['works'] ?? $trending['docs'] ?? [];
        $featured = $this->library->parseDocs($rawDocs);

        $genres = [
            'Ficción', 'Ciencia', 'Historia', 'Artes',
            'Poesía', 'Ciencia Ficción', 'Romance', 'Filosofía',
        ];

        return view('books.index', compact('featured', 'genres'));
    }

    /**
     * Search results screen.
     */
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (empty($query)) {
            return view('books.search', [
                'books'    => [],
                'query'    => '',
                'total'    => 0,
                'filters'  => [],
            ]);
        }

        $filters = [];
        if ($request->filled('language')) {
            $filters['language'] = $request->get('language');
        }
        if ($request->filled('year_start') && $request->filled('year_end')) {
            $filters['publish_year'] = $request->get('year_start') . '-' . $request->get('year_end');
        }
        if ($request->filled('subject')) {
            $filters['subject'] = $request->get('subject');
        }

        $results = $this->library->search($query, $filters);
        $books   = $this->library->parseDocs($results['docs'] ?? []);
        $total   = $results['numFound'] ?? 0;

        return view('books.search', compact('books', 'query', 'total', 'filters'));
    }

    /**
     * Book detail screen.
     */
    public function show(string $key)
    {
        $bookData = $this->library->getBook($key);

        if (empty($bookData)) {
            abort(404, 'Libro no encontrado.');
        }

        // Resolve cover
        $coverId = null;
        if (isset($bookData['covers'][0])) {
            $coverId = $bookData['covers'][0];
        }

        // Description can be a string or object
        $description = '';
        if (isset($bookData['description'])) {
            $description = is_array($bookData['description'])
                ? ($bookData['description']['value'] ?? '')
                : $bookData['description'];
        }

        $book = [
            'key'         => "/works/{$key}",
            'short_key'   => $key,
            'title'       => $bookData['title'] ?? 'Sin título',
            'description' => $description,
            'cover_url'   => $this->library->coverUrl($coverId, 'L'),
            'subjects'    => array_slice($bookData['subjects'] ?? [], 0, 6),
            'links'       => $bookData['links'] ?? [],
        ];

        return view('books.show', compact('book'));
    }
}
