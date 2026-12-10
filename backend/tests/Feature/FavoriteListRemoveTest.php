<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteListRemoveTest extends TestCase
{
    use RefreshDatabase;

    public function test_ac5_list_returns_only_own_favorites(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $books = Book::factory()->count(3)->create(['status' => 'finished']);

        Favorite::create(['user_id' => $a->id, 'book_id' => $books[0]->id]);
        Favorite::create(['user_id' => $a->id, 'book_id' => $books[1]->id]);
        Favorite::create(['user_id' => $b->id, 'book_id' => $books[2]->id]);

        Sanctum::actingAs($a);

        $response = $this->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonStructure(['*' => ['book_id', 'title', 'author', 'year', 'status', 'favorited_at']]);

        $ids = collect($response->json())->pluck('book_id')->sort()->values()->all();
        $this->assertSame([$books[0]->id, $books[1]->id], $ids);
    }

    public function test_ac6_delete_favorite_returns_200_and_unfavorited_returns_404(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $x = Book::factory()->create(['status' => 'finished']);
        $w = Book::factory()->create(['status' => 'finished']);

        Favorite::create(['user_id' => $user->id, 'book_id' => $x->id]);
        Favorite::create(['user_id' => $other->id, 'book_id' => $x->id]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/books/{$x->id}/favorite")
            ->assertOk()
            ->assertJson(['message' => 'Favorit dihapus.']);

        $this->getJson('/api/favorites')->assertOk()->assertJsonCount(0);

        // favorit milik pengguna lain tidak ikut terhapus
        $this->assertDatabaseHas('favorites', ['user_id' => $other->id, 'book_id' => $x->id]);

        $this->deleteJson("/api/books/{$w->id}/favorite")->assertStatus(404);
    }

    public function test_ac7_endpoints_without_token_return_401(): void
    {
        $book = Book::factory()->create(['status' => 'finished']);

        $this->getJson('/api/favorites')->assertStatus(401);
        $this->postJson("/api/books/{$book->id}/favorite")->assertStatus(401);
        $this->deleteJson("/api/books/{$book->id}/favorite")->assertStatus(401);
    }

    public function test_ac8_favorite_stays_when_book_status_changes(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $book = Book::factory()->create(['status' => 'finished']);
        Favorite::create(['user_id' => $user->id, 'book_id' => $book->id]);

        $book->update(['status' => 'reading']);

        $this->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.book_id', $book->id)
            ->assertJsonPath('0.status', 'reading');
    }
}