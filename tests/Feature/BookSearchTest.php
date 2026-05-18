<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    /** @test */
    public function home_page_returns_200(): void
    {
        Http::fake([
            'openlibrary.org/trending/*' => Http::response(['works' => []], 200),
        ]);

        $response = $this->withoutVite()->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('BookFinder');
    }

    /** @test */
    public function search_with_query_returns_results_using_http_fake(): void
    {
        Http::fake([
            'openlibrary.org/search.json*' => Http::response([
                'numFound' => 1,
                'docs' => [[
                    'key'                => '/works/OL45804W',
                    'title'              => 'Harry Potter',
                    'author_name'        => ['J.K. Rowling'],
                    'cover_i'            => 8224956,
                    'first_publish_year' => 1997,
                    'ratings_average'    => 4.5,
                    'ratings_count'      => 5000,
                    'subject'            => ['Fiction', 'Fantasy'],
                    'language'           => ['eng'],
                ]],
            ], 200),
        ]);

        $response = $this->withoutVite()->get(route('books.search', ['q' => 'harry potter']));
        $response->assertStatus(200);
        $response->assertSee('Harry Potter');
        $response->assertSee('J.K. Rowling');
    }

    /** @test */
    public function search_without_query_returns_empty_results(): void
    {
        $response = $this->withoutVite()->get(route('books.search'));
        $response->assertStatus(200);
        $response->assertSee('Buscar');
    }

    /** @test */
    public function book_detail_page_returns_200_using_http_fake(): void
    {
        Http::fake([
            'openlibrary.org/works/OL45804W.json' => Http::response([
                'title'       => 'Harry Potter y la Piedra Filosofal',
                'description' => 'Un libro mágico.',
                'subjects'    => ['Fiction', 'Fantasy'],
                'covers'      => [8224956],
            ], 200),
        ]);

        $response = $this->withoutVite()->get(route('books.show', ['key' => 'OL45804W']));
        $response->assertStatus(200);
        $response->assertSee('Harry Potter y la Piedra Filosofal');
    }

    /** @test */
    public function book_detail_returns_404_for_failed_api_response(): void
    {
        Http::fake([
            'openlibrary.org/works/OL999999W.json' => Http::response([], 404),
        ]);

        $response = $this->withoutVite()->get(route('books.show', ['key' => 'OL999999W']));
        $response->assertStatus(404);
    }
}
