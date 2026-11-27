# ERD: Favorit Buku

Tabel baru hanya satu: `favorites`. Tabel `users` dan `books` sudah ada dan tidak diubah.

```mermaid
erDiagram
    USERS ||--o{ FAVORITES : "memiliki"
    BOOKS ||--o{ FAVORITES : "difavoritkan lewat"

    USERS {
        bigint id PK
        string name
        string email
    }
    BOOKS {
        bigint id PK
        string title
        string author
        smallint year
        string status
    }
    FAVORITES {
        bigint id PK
        bigint user_id FK
        bigint book_id FK
        timestamp created_at
    }
```

## Tabel `favorites`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned, PK | tidak | |
| `user_id` | bigint unsigned | tidak | FK ke `users.id`, `ON DELETE CASCADE` |
| `book_id` | bigint unsigned | tidak | FK ke `books.id`, `ON DELETE CASCADE` |
| `created_at` | timestamp | tidak | Default waktu saat ini; tidak ada `updated_at` karena favorit tidak pernah diubah |

Constraint: `UNIQUE (user_id, book_id)`.

## Relasi
- Satu pengguna punya banyak favorit (1 : N).
- Satu buku bisa difavoritkan banyak pengguna (1 : N).
- Jadi `favorites` adalah tabel penghubung many-to-many antara `users` dan `books`.

## Aturan yang ditegakkan database
| Aturan | Mekanisme | Alasan |
|---|---|---|
| Satu pengguna tidak bisa memfavoritkan buku yang sama dua kali | `UNIQUE (user_id, book_id)` | Tetap benar walau dua request datang bersamaan; kode aplikasi saja bisa kecolongan |
| Favorit selalu menunjuk pengguna dan buku yang ada | Foreign key | Tidak ada favorit yatim |
| Buku atau pengguna dihapus, favoritnya ikut hilang | `ON DELETE CASCADE` | Tidak ada sisa data |
| Setiap kolom wajib terisi | `NOT NULL` | Tidak ada favorit setengah jadi |

## Aturan yang ditegakkan aplikasi (tidak bisa oleh database)
| Aturan | Alasan |
|---|---|
| Maksimal 5 favorit per pengguna | Pembatasan jumlah baris per pengguna tidak bisa dinyatakan sebagai constraint kolom |
| Hanya buku berstatus `finished` | Bergantung pada nilai di tabel lain (`books.status`) |