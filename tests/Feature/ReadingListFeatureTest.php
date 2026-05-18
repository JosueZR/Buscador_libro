<?php

namespace Tests\Feature;

use App\Models\ReadingList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadingListFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        return User::factory()->create();
    }

    /** @test */
    public function reading_list_page_requires_auth(): void
    {
        $response = $this->withoutVite()->get(route('reading-list.index'));
        $response->assertRedirect(route('auth.login'));
    }

    /** @test */
    public function authenticated_user_can_view_reading_list(): void
    {
        $user = $this->makeUser();
        $response = $this->withoutVite()->actingAs($user)->get(route('reading-list.index'));
        $response->assertStatus(200);
        $response->assertSee('Mi lista de lectura');
    }

    /** @test */
    public function user_can_add_book_to_list(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->post(route('reading-list.store'), [
            'book_key' => '/works/OL45804W',
            'title'    => 'Harry Potter',
            'author'   => 'J.K. Rowling',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reading_lists', [
            'user_id'  => $user->id,
            'book_key' => '/works/OL45804W',
            'title'    => 'Harry Potter',
        ]);
    }

    /** @test */
    public function adding_duplicate_book_does_not_create_two_records(): void
    {
        $user = $this->makeUser();
        $data = ['book_key' => '/works/OL1W', 'title' => 'Duplicate Book'];

        $this->actingAs($user)->post(route('reading-list.store'), $data);
        $this->actingAs($user)->post(route('reading-list.store'), $data);

        $this->assertCount(1, ReadingList::where('user_id', $user->id)->get());
    }

    /** @test */
    public function user_can_update_book_status(): void
    {
        $user = $this->makeUser();
        $item = ReadingList::create([
            'user_id'  => $user->id,
            'book_key' => '/works/OL2W',
            'title'    => 'Test',
            'status'   => 'quiero_leer',
        ]);

        $this->actingAs($user)
             ->patch(route('reading-list.update', $item->id), ['status' => 'leyendo'])
             ->assertRedirect();

        $this->assertDatabaseHas('reading_lists', ['id' => $item->id, 'status' => 'leyendo']);
    }

    /** @test */
    public function user_can_delete_book_from_list(): void
    {
        $user = $this->makeUser();
        $item = ReadingList::create([
            'user_id'  => $user->id,
            'book_key' => '/works/OL3W',
            'title'    => 'To Delete',
        ]);

        $this->actingAs($user)
             ->delete(route('reading-list.destroy', $item->id))
             ->assertRedirect();

        $this->assertDatabaseMissing('reading_lists', ['id' => $item->id]);
    }
}
