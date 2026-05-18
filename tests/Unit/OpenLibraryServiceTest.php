<?php

namespace Tests\Unit;

use App\Services\OpenLibraryService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenLibraryServiceTest extends TestCase
{
    protected OpenLibraryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new OpenLibraryService();
        Cache::flush();
    }

    /** @test */
    public function it_returns_empty_result_on_empty_query_docs(): void
    {
        Http::fake([
            'openlibrary.org/*' => Http::response(['docs' => [], 'numFound' => 0], 200),
        ]);

        $result = $this->service->search('');
        $this->assertIsArray($result);
        $this->assertArrayHasKey('docs', $result);
        $this->assertCount(0, $result['docs']);
    }

    /** @test */
    public function it_parses_search_docs_correctly(): void
    {
        $docs = [
            [
                'key'                => '/works/OL1W',
                'title'              => 'Harry Potter',
                'author_name'        => ['J.K. Rowling'],
                'cover_i'            => 12345,
                'first_publish_year' => 1997,
                'ratings_average'    => 4.5,
                'ratings_count'      => 1000,
                'subject'            => ['Fiction', 'Fantasy'],
                'language'           => ['eng'],
            ],
        ];

        $parsed = $this->service->parseDocs($docs);

        $this->assertCount(1, $parsed);
        $this->assertEquals('Harry Potter', $parsed[0]['title']);
        $this->assertEquals('J.K. Rowling', $parsed[0]['author']);
        $this->assertEquals('OL1W', $parsed[0]['short_key']);
        $this->assertEquals(4.5, $parsed[0]['rating']);
    }

    /** @test */
    public function it_generates_cover_url_correctly(): void
    {
        $url = $this->service->coverUrl(12345, 'M');
        $this->assertStringContainsString('12345', $url);
        $this->assertStringContainsString('-M.jpg', $url);
    }

    /** @test */
    public function it_returns_empty_string_for_null_cover(): void
    {
        $url = $this->service->coverUrl(null);
        $this->assertSame('', $url);
    }

    /** @test */
    public function it_handles_missing_author_gracefully(): void
    {
        $docs = [['key' => '/works/OL2W', 'title' => 'No Author Book']];
        $parsed = $this->service->parseDocs($docs);
        $this->assertEquals('Autor desconocido', $parsed[0]['author']);
    }

    /** @test */
    public function it_returns_empty_array_on_failed_http_response(): void
    {
        Http::fake([
            'openlibrary.org/*' => Http::response([], 500),
        ]);

        $result = $this->service->getBook('OL99999W');
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }
}
