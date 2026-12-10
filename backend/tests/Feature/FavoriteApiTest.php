<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ac1_add_finished_book_returns_201(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $book = Book::factory()->create(['status' => 'finished']);

        $this->postJson("/api/books/{$book->id}/favorite")
            ->assertStatus(201)
            ->assertJson(['book_id' => $book->id]);

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_ac2_duplicate_favorite_returns_409(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $book = Book::factory()->create(['status' => 'finished']);
        Favorite::create(['user_id' => $user->id, 'book_id' => $book->id]);

        $this->postJson("/api/books/{$book->id}/favorite")
            ->assertStatus(409);

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_ac4_unfinished_book_returns_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        foreach (['reading', 'to_read'] as $status) {
            $book = Book::factory()->create(['status' => $status]);

            $this->postJson("/api/books/{$book->id}/favorite")
                ->assertStatus(422)
                ->assertJson(['code' => 'book_not_finished']);
        }

        $this->assertDatabaseCount('favorites', 0);
    }
}