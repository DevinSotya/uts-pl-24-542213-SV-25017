# Plan: Favorit Buku

Lima langkah, masing-masing satu commit. Setiap langkah dinyatakan selesai atau gagal tanpa membuka langkah lain.

| # | Langkah | Selesai jika | Gagal jika | Pesan commit |
|---|---|---|---|---|
| 1 | Migrasi `favorites` dan model `Favorite` | `php artisan migrate` sukses; `php artisan db:table favorites` menampilkan FK ke `users` dan `books` serta unique `(user_id, book_id)`; skema sama dengan `erd.md` | Salah satu constraint di `erd.md` tidak ada | `feat(db): add favorites migration and model` |
| 2 | Tes merah untuk AC-3 (favorit ke-6 ditolak 422) | `php artisan test --filter=FavoriteLimitTest` **gagal** karena respons 404 (endpoint belum ada); tes lain tidak terganggu | Tes lulus, atau gagal karena error sintaks/fatal, bukan karena 404 | `test: favorite limit of 5 returns 422 (red)` |
| 3 | Endpoint `POST /api/books/{book}/favorite` dengan aturan finished, duplikat, dan batas 5; tes AC-1, AC-2, AC-4 ditulis di commit ini | `php artisan test --filter=FavoriteLimitTest` hijau; tes AC-1, AC-2, AC-4 hijau; seluruh tes lama hijau; `git log --oneline -- tests/Feature/FavoriteLimitTest.php` hanya menampilkan satu commit (tes tidak pernah diubah) | `FavoriteLimitTest` masih merah, atau riwayat file tesnya lebih dari satu commit | `feat(api): add favorite endpoint with limit and finished rules` |
| 4 | Endpoint `GET /api/favorites` dan `DELETE /api/books/{book}/favorite`; tes AC-5, AC-6, AC-7, AC-8 ditulis di commit ini | Tes AC-5, AC-6, AC-7, AC-8 hijau; respons cocok dengan `openapi.yaml` | Respons berbeda dari `openapi.yaml`, pengguna A bisa melihat favorit B, atau favorit hilang saat status buku berubah | `feat(api): add list and remove favorite endpoints` |
| 5 | Tombol favorit dan penghitung di halaman Books | Lewat `docker compose up -d --build`, di `http://localhost:8080`: klik tombol pada buku `finished` menambah favorit dan penghitung naik; klik yang ke-6 menampilkan pesan batas | Tombol tidak muncul, atau klik ke-6 tidak menampilkan pesan | `feat(frontend): add favorite button and counter` |

Urutan commit dokumen sebelum langkah 1: `PRD.md`, `erd.md`, `openapi.yaml`, lalu `plan.md`.