# PRD: Favorit Buku

## Masalah
Daftar buku di Books Tracker adalah satu daftar panjang. Pembaca yang sudah menamatkan banyak buku tidak bisa menandai beberapa yang paling berkesan, sehingga sulit menemukannya lagi.

Definisi yang dipakai di seluruh dokumen ini:
- **Favorit** = pasangan (pengguna, buku). Satu pengguna dan satu buku hanya bisa membentuk satu favorit.
- Hanya buku berstatus `finished` yang boleh difavoritkan.
- Setiap pengguna boleh punya **maksimal 5** favorit.

## Penggunanya siapa
Pembaca yang sudah login (memegang token) dan memakai halaman Books. Daftar favorit bersifat pribadi: tiap pengguna hanya melihat dan mengubah favoritnya sendiri.

## Out of scope
- Rating, ulasan, catatan, atau urutan favorit.
- Melihat atau membagikan favorit pengguna lain.
- Memfavoritkan buku yang belum berstatus `finished`.
- Pagination (daftar favorit paling banyak 5 item).
- Mengubah atau menghapus data buku lewat fitur ini.

## Acceptance criteria
Urutan pemeriksaan pada POST (pemeriksaan pertama yang gagal menentukan respons): buku tidak ada (404), buku belum `finished` (422), sudah difavoritkan (409), batas penuh (422).

| ID | Kondisi awal | Aksi | Hasil yang diharapkan |
|---|---|---|---|
| AC-1 | Pengguna punya 0 favorit; buku X berstatus `finished` | `POST /api/books/X/favorite` | 201; body memuat `book_id` = X; jumlah favorit menjadi 1 |
| AC-2 | Buku X sudah difavoritkan pengguna yang sama | `POST /api/books/X/favorite` lagi | 409; jumlah favorit tetap |
| AC-3 | Pengguna sudah punya 5 favorit; buku Y berstatus `finished` dan belum difavoritkan | `POST /api/books/Y/favorite` | 422 dengan `code` = `favorite_limit_reached`; jumlah favorit tetap 5 |
| AC-4 | Buku Z berstatus `reading` atau `to_read` | `POST /api/books/Z/favorite` | 422 dengan `code` = `book_not_finished`; tidak ada favorit baru |
| AC-5 | Pengguna A punya 2 favorit, pengguna B punya 1 | A memanggil `GET /api/favorites` | 200; berisi tepat 2 buku, semuanya milik A |
| AC-6 | Buku X sudah difavoritkan; buku W belum | `DELETE /api/books/X/favorite`, lalu `DELETE /api/books/W/favorite` | X: 200 dan hilang dari daftar; W: 404 |
| AC-7 | Tanpa token | Semua endpoint di atas | 401 |
| AC-8 | Buku X sudah difavoritkan pengguna; status X lalu diubah jadi `reading` | `GET /api/favorites` | 200; X tetap ada di daftar dengan `status` = `reading` |