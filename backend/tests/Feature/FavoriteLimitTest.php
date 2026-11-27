<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_sixth_favorite_is_rejected_with_422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // 5 buku finished, semuanya sudah difavoritkan (dibuat langsung, bukan lewat endpoint)
        Book::factory()->count(5)->create(['status' => 'finished'])
            ->each(fn ($book) => Favorite::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]));

        // buku ke-6: finished, belum difavoritkan
        $sixth = Book::factory()->create(['status' => 'finished']);

        $this->postJson("/api/books/{$sixth->id}/favorite")
            ->assertStatus(422)
            ->assertJson(['code' => 'favorite_limit_reached']);

        $this->assertDatabaseCount('favorites', 5);
    }
}