# Entity Relationship Diagram (ERD) - Fitur Pencarian & Pengurutan
Catatan: Struktur tabel `notes` dan `users` tetap dipertahankan sesuai arsitektur yang ada. Fitur ini memanfaatkan query parameter pada endpoint API dan tidak memerlukan tabel baru.

## Tables

### 1. `users` (Existing)
- `id` (BIGINT, Primary Key)
- `name`, `email`, `password`, timestamps

### 2. `notes` (Existing)
- `id` (BIGINT, Primary Key)
- `user_id` (BIGINT, Foreign Key)
- `title` (VARCHAR)
- `content` (TEXT)
- `created_at`, `updated_at` (TIMESTAMP)
