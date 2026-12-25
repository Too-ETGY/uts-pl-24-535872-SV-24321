# Product Requirements Document (PRD): Pencarian & Pengurutan Catatan

## 1. Masalah
Aplikasi catatan saat ini belum memiliki fitur pencarian kata kunci (`search`) serta pengurutan berdasarkan waktu pembuatan terbaru atau terlama (`sort`), sehingga pengguna kesulitan menemukan catatan spesifik dan melihat riwayat catatan secara kronologis.

## 2. Pengguna
Pengguna terotentikasi yang ingin mencari catatan berdasarkan kata kunci pada judul/konten serta mengurutkan daftar catatan (terbaru ke terlama atau terlama ke terbaru).

## 3. Out of Scope
- Pencarian teks tingkat lanjut dengan operator boolean atau full-text search engine eksternal (Elasticsearch/Algolia).
- Pengurutan berdasarkan kriteria selain tanggal pembuatan (`created_at`).

## 4. Acceptance Criteria (Dapat Gagal)
1. **AC1**: Pengguna dapat mengirim parameter query `search=keyword` pada endpoint `/api/notes`, dan sistem hanya mengembalikan catatan yang judul atau isinya mengandung keyword tersebut (status HTTP 200).
2. **AC2**: Pengguna dapat mengirim parameter query `sort=latest` atau `sort=oldest` pada endpoint `/api/notes`, dan daftar catatan terurut dengan benar secara kronologis.
3. **AC3**: Pengguna mendapatkan status HTTP 401 jika mengakses endpoint catatan tanpa token autentikasi yang valid.
