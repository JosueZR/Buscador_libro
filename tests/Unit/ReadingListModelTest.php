<?php

namespace Tests\Unit;

use App\Models\ReadingList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadingListModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_correct_fillable_fields(): void
    {
        $expected = ['user_id', 'book_key', 'title', 'author', 'cover_url', 'first_publish_year', 'status'];
        $model = new ReadingList();
        $this->assertEquals($expected, $model->getFillable());
    }

    /** @test */
    public function it_defaults_status_to_quiero_leer(): void
    {
        $user = User::factory()->create();
        $item = ReadingList::create([
            'user_id'  => $user->id,
            'book_key' => '/works/OL1W',
            'title'    => 'Test Book',
        ]);
        $this->assertEquals('quiero_leer', $item->status);
    }

    /** @test */
    public function scope_by_status_filters_correctly(): void
    {
        $user = User::factory()->create();

        ReadingList::create(['user_id' => $user->id, 'book_key' => '/works/OL1W', 'title' => 'A', 'status' => 'leyendo']);
        ReadingList::create(['user_id' => $user->id, 'book_key' => '/works/OL2W', 'title' => 'B', 'status' => 'leido']);
        ReadingList::create(['user_id' => $user->id, 'book_key' => '/works/OL3W', 'title' => 'C', 'status' => 'leido']);

        $leidos = ReadingList::byStatus('leido')->get();
        $this->assertCount(2, $leidos);
    }

    /** @test */
    public function it_returns_correct_status_label(): void
    {
        $item = new ReadingList(['status' => 'leyendo']);
        $this->assertEquals('Leyendo', $item->status_label);

        $item2 = new ReadingList(['status' => 'leido']);
        $this->assertEquals('Leído', $item2->status_label);
    }
}
