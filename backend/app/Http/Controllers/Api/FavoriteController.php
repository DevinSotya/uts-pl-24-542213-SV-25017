<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    public const MAX_FAVORITES = 5;

    /**
     * POST /api/books/{book}/favorite
     * Urutan cek: 404 (binding) -> 422 belum finished -> 409 duplikat -> 422 batas penuh -> 201.
     */
    public function store(Request $request, Book $book): JsonResponse
    {
        $userId = $request->user()->id;

        if ($book->status !== 'finished') {
            return response()->json([
                'message' => 'Hanya buku berstatus finished yang bisa difavoritkan.',
                'code' => 'book_not_finished',
            ], 422);
        }

        try {
            return DB::transaction(function () use ($userId, $book) {
                // Kunci baris user: dua request paralel dari user yang sama jadi antri,
                // jadi hitung + insert tidak bisa sama-sama lolos di angka 4.
                User::whereKey($userId)->lockForUpdate()->first();

                if (Favorite::where('user_id', $userId)->where('book_id', $book->id)->exists()) {
                    return $this->alreadyFavorited();
                }

                if (Favorite::where('user_id', $userId)->count() >= self::MAX_FAVORITES) {
                    return response()->json([
                        'message' => 'Batas favorit tercapai (maksimal 5).',
                        'code' => 'favorite_limit_reached',
                    ], 422);
                }

                $favorite = Favorite::create(['user_id' => $userId, 'book_id' => $book->id]);

                Log::info('Favorite added', [
                    'event' => 'favorite.created',
                    'actor' => 'user:'.$userId,
                    'action' => 'add_favorite',
                    'reason' => 'user_request',
                    'book_id' => $book->id,
                ]);

                return response()->json([
                    'book_id' => $favorite->book_id,
                    'created_at' => $favorite->created_at,
                ], 201);
            });
        } catch (UniqueConstraintViolationException) {
            // Pengaman terakhir dari UNIQUE (user_id, book_id) di database.
            return $this->alreadyFavorited();
        }
    }

        /**
     * GET /api/favorites -> 200 + daftar favorit milik pengguna yang login.
     */
    public function index(Request $request): JsonResponse
    {
        $items = DB::table('favorites')
            ->join('books', 'books.id', '=', 'favorites.book_id')
            ->where('favorites.user_id', $request->user()->id)
            ->orderBy('favorites.created_at')
            ->orderBy('favorites.id')
            ->get([
                'books.id as book_id',
                'books.title',
                'books.author',
                'books.year',
                'books.status',
                'favorites.created_at as favorited_at',
            ]);

        return response()->json($items);
    }

    /**
     * DELETE /api/books/{book}/favorite -> 200 (404 bila buku tidak ada atau belum difavoritkan).
     */
    public function destroy(Request $request, Book $book): JsonResponse
    {
        $userId = $request->user()->id;

        $deleted = Favorite::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->delete();

        if ($deleted === 0) {
            return response()->json(['message' => 'Favorit tidak ditemukan.'], 404);
        }

        Log::info('Favorite removed', [
            'event' => 'favorite.deleted',
            'actor' => 'user:'.$userId,
            'action' => 'remove_favorite',
            'reason' => 'user_request',
            'book_id' => $book->id,
        ]);

        return response()->json(['message' => 'Favorit dihapus.']);
    }

    private function alreadyFavorited(): JsonResponse
    {
        return response()->json(['message' => 'Buku sudah ada di favorit.'], 409);
    }
}