# Implementation Plan: Pencarian & Pengurutan Catatan

1. **docs: add feature PRD and implementation plan**
   - Buat file `PRD.md`, `erd.md`, dan `openapi.yaml` di folder `docs/`.
2. **test: add automated test for note search and sort (RED)**
   - Buat automated test di Laravel (`backend/tests/Feature/NoteSearchSortTest.php`) untuk menguji parameter `search` dan `sort`, jalankan dan pastikan hasil FAIL (RED).
3. **feat: implement search and sort backend logic**
   - Modifikasi `NoteController@index` di Laravel untuk mendukung query parameter `search` dan `sort`.
4. **feat: implement frontend search and sort controls**
   - Tambahkan input pencarian dan dropdown pengurutan pada komponen frontend Vue.js (`frontend/src/views/Notes.vue`), lalu uji integrasinya.

