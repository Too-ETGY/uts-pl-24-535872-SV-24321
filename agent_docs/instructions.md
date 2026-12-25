# 📘 Panduan UTS P1 — `uts-p1-NIM`

> **Repo:** `https://github.com/<username>/uts-p1-NIM`
> **Struktur:** `backend/` (Laravel) · `frontend/` (Vue) · `.github/workflows/ci.yml` · `docker-compose.yml`
> **Konvensi commit:** [Conventional Commits](https://www.conventionalcommits.org/) → `feat:`, `fix:`, `chore:`, `docs:`, `test:`, `ci:`, `build:`, `refactor:`.
> Format: `<type>(<scope>): <subject>` — contoh: `feat(backend): add login endpoint`

---

## 🧰 Tahap 0 — Persiapan

**Tools:** PHP 8.3+, Composer, Node 20+, Git, Docker Desktop, Postman, VS Code.

```bash
php -v && composer -V && node -v && npm -v && docker -v && git --version
```

---

## 🗂️ Tahap 1 — Repo & Branch (Soal 3a, 3b)

```bash
# 1. Buat repo publik "uts-p1-NIM" di GitHub (tanpa README)
git clone https://github.com/<username>/uts-p1-NIM.git && cd uts-p1-NIM
mkdir backend frontend

git add . && git commit -m "chore: initial repository structure"
git push origin main

# 2. Buat branch dev & fitur
git checkout -b dev && git push -u origin dev
git checkout -b feature/backend-api && git push -u origin feature/backend-api
```

**Branch protection** (Settings → Rules → New ruleset) untuk `main` & `dev`:
- ✅ Require a pull request before merging
- ✅ Require status checks to pass (isi setelah CI pertama hijau: `backend-test`, `frontend-build`)
- 📸 **Screenshot** halaman ini.

> ⚠️ Jangan pernah `git push` langsung ke `main`/`dev`. Selalu lewat PR.

---

## 🐘 Tahap 2 — Backend Laravel (Soal 1) — `feature/backend-api`

```bash
composer create-project laravel/laravel backend && cd backend
composer require laravel/sanctum
php artisan install:api
```

**Tema (contoh): Buku** (`judul, penulis, tahun, stok`).

```bash
php artisan make:model Buku -m
php artisan make:controller Api/BukuController --api
php artisan make:controller Api/AuthController
php artisan make:test Api/BukuApiTest
php artisan migrate
```

**File yang harus diselesaikan:**

| File | Isi pokok |
|---|---|
| `app/Models/User.php` | `use HasApiTokens;` |
| `app/Models/Buku.php` | `$fillable` |
| `AuthController` | `login()` → `createToken`, `logout()` → `delete()` |
| `BukuController` | `index, store, show, update, destroy` JSON |
| `routes/api.php` | `POST /login` publik, sisanya `auth:sanctum` |

**Kode status wajib:** `201` create · `422` validasi · `401` tanpa token.

**Test minimum (`BukuApiTest`):**
- `test_endpoint_tanpa_token_menghasilkan_401`
- `test_user_bisa_membuat_buku_dan_mendapat_201`
- `test_validasi_gagal_menghasilkan_422`
- `test_crud_lengkap_berjalan`

```bash
php artisan test   # ✅ hijau
```

**Postman:** buat collection (Login, Logout, List, Show, Store, Update, Destroy).
Di Login → **Tests**: `pm.collectionVariables.set('token', pm.response.json().token)`.
Auth collection: `Bearer {{token}}`. Export → simpan di `docs/postman_collection.json`.

**Commit & push:**

```bash
git add .
git commit -m "feat(backend): add sanctum auth and buku CRUD with tests"
git add docs/postman_collection.json
git commit -m "docs(postman): add postman collection"
git push -u origin feature/backend-api
```

➡️ Buka PR `feature/backend-api` → `dev`. Merge setelah review.

---

## 💚 Tahap 3 — Frontend Vue (Soal 2) — `feature/frontend-crud`

```bash
git checkout dev && git pull
git checkout -b feature/frontend-crud
npm create vite@latest frontend -- --template vue && cd frontend
npm install && npm install axios vue-router
```

**File `.env.development`:**

```env
VITE_API_BASE_URL=http://localhost:8000/api
```

**File `.env.production`:**

```env
VITE_API_BASE_URL=/api
```

**`src/api.js`:**

```js
import axios from 'axios';
const api = axios.create({ baseURL: import.meta.env.VITE_API_BASE_URL });
api.interceptors.request.use((c) => {
  const t = localStorage.getItem('token');
  if (t) c.headers.Authorization = `Bearer ${t}`;
  return c;
});
export default api;
```

**Halaman yang perlu dibuat:** `Login.vue` (simpan token), `Buku.vue` (list/tambah/edit/hapus via Axios), router guard redirect ke login jika tanpa token.

```bash
npm run dev   # uji di browser
```

**Commit & push:**

```bash
git add .
git commit -m "feat(frontend): add login and buku CRUD with axios"
git push -u origin feature/frontend-crud
```

➡️ PR ke `dev`, merge.

---

## 🐳 Tahap 4 — Dockerfile (Soal 5) — `feature/docker`

### `backend/Dockerfile`

```dockerfile
FROM php:8.3-cli-alpine
RUN apk add --no-cache $PHPIZE_DEPS oniguruma-dev libzip-dev curl \
 && docker-php-ext-install pdo pdo_mysql mbstring zip
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
 && composer install --no-dev --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN composer dump-autoload --optimize
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
```

**`backend/.dockerignore`:**

```
vendor
node_modules
.env
.env.*
.git
storage/logs/*
tests
```

### `frontend/Dockerfile` (multi-stage)

```dockerfile
FROM node:20-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM nginx:1.27-alpine
COPY --from=build /app/dist /usr/share/nginx/html
COPY nginx.conf /etc/nginx/conf.d/default.conf
```

**`frontend/nginx.conf`:**

```nginx
server {
  listen 80;
  root /usr/share/nginx/html;
  index index.html;
  location / { try_files $uri $uri/ /index.html; }
  location /api/ { proxy_pass http://backend:8000/api/; proxy_set_header Host $host; }
}
```

**`frontend/.dockerignore`:**

```
node_modules
dist
.env*
.git
```

> 🔒 **Tanpa secrets di Dockerfile.** Semua via env runtime.

**Commit & push:**

```bash
git add .
git commit -m "build(docker): add multi-stage dockerfiles for backend and frontend"
git push -u origin feature/docker
```

➡️ PR ke `dev`, merge.

---

## 🧩 Tahap 5 — Docker Compose (Soal 6) — `feature/compose`

### `.env.example` (di akar)

```env
MYSQL_ROOT_PASSWORD=secret
MYSQL_DATABASE=uts_p1
MYSQL_USER=laravel
MYSQL_PASSWORD=secret
APP_KEY=base64:xxxxx
DB_DATABASE=uts_p1
DB_USERNAME=laravel
DB_PASSWORD=secret
```

> Copy ke `.env` (di `.gitignore`). Isi `APP_KEY` dari `php artisan key:generate --show`.

### `docker-compose.yml`

```yaml
services:
  db:
    image: mysql:8.4
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
      MYSQL_DATABASE: ${MYSQL_DATABASE}
      MYSQL_USER: ${MYSQL_USER}
      MYSQL_PASSWORD: ${MYSQL_PASSWORD}
    volumes: [dbdata:/var/lib/mysql]

  backend:
    build: ./backend
    environment:
      APP_KEY: ${APP_KEY}
      DB_CONNECTION: mysql
      DB_HOST: db
      DB_PORT: 3306
      DB_DATABASE: ${DB_DATABASE}
      DB_USERNAME: ${DB_USERNAME}
      DB_PASSWORD: ${DB_PASSWORD}
    depends_on: [db]
    command: sh -c "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"
    ports: ["8000:8000"]

  frontend:
    build: ./frontend
    depends_on: [backend]
    ports: ["8080:80"]

volumes:
  dbdata:
```

**Uji:**

```bash
docker compose up -d --build
docker compose ps                   # 📸 screenshot
# buka http://localhost:8080 → login → CRUD harus jalan
docker compose down && docker compose up -d   # data harus tetap ada (named volume ✅)
```

**Commit:**

```bash
git add .env.example docker-compose.yml
git commit -m "build(compose): orchestrate mysql, backend, and frontend services"
git push -u origin feature/compose
```

➡️ PR ke `dev`, merge.

---

## ⚙️ Tahap 6 — CI GitHub Actions (Soal 3c) — `feature/ci`

**`.github/workflows/ci.yml`:**

```yaml
name: CI
on:
  push: { branches: [main, dev, 'feature/**'] }
  pull_request: { branches: [main, dev] }

jobs:
  backend-test:
    runs-on: ubuntu-latest
    defaults: { run: { working-directory: backend } }
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with: { php-version: '8.3', extensions: 'pdo,sqlite,pdo_mysql' }
      - run: composer install --no-interaction --prefer-dist
      - run: cp .env.example .env
      - run: php artisan key:generate
      - run: php artisan test

  frontend-build:
    runs-on: ubuntu-latest
    defaults: { run: { working-directory: frontend } }
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with: { node-version: '20', cache: 'npm', cache-dependency-path: frontend/package-lock.json }
      - run: npm ci
      - run: npm run build
```

```bash
git add .github
git commit -m "ci: add backend test and frontend build workflow"
git push -u origin feature/ci
```

➡️ PR ke `dev` → **pastikan CI hijau** (📸 Actions).
Setelah itu kembali ke **branch protection** & tambahkan required checks: `backend-test`, `frontend-build` → 📸.

---

## 🚀 Tahap 7 — CD ke GHCR (Soal 4) — `feature/cd`

**Secrets** (Settings → Secrets and variables → Actions): `APP_KEY`, `DB_PASSWORD`, `DB_USERNAME`, `DB_DATABASE`.

Tambah job di `ci.yml`:

```yaml
  deploy:
    if: github.ref == 'refs/heads/main' && github.event_name == 'push'
    needs: [backend-test, frontend-build]
    runs-on: ubuntu-latest
    permissions: { contents: read, packages: write }
    steps:
      - uses: actions/checkout@v4
      - uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}
      - uses: docker/build-push-action@v6
        with:
          context: ./backend
          push: true
          tags: ghcr.io/${{ github.repository }}/backend:${{ github.sha }}
      - uses: docker/build-push-action@v6
        with:
          context: ./frontend
          push: true
          tags: ghcr.io/${{ github.repository }}/frontend:${{ github.sha }}
```

**Bukti yang harus dikumpulkan (📸):**

1. Run di `main` → job `deploy` ✅ hijau.
2. Run di `dev` / PR → **tidak ada** job `deploy`.
3. Halaman **Packages** → ada 2 image (`backend`, `frontend`) dengan tag `sha`.

```bash
git add .github
git commit -m "ci: add deploy job to ghcr on main branch only"
git push -u origin feature/cd
```

➡️ PR ke `dev` (deploy **tidak** jalan) → merge ke `main` (deploy **jalan**).

---

## 🦅 Tahap 8 — BONUS FrankenPHP (Soal 7) — `feature/frankenphp`

**`backend/Dockerfile` baru:**

```dockerfile
FROM dunglas/frankenphp:1.2-php8.3-alpine
RUN install-php-extensions pdo_mysql
WORKDIR /var/www/html
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN composer dump-autoload --optimize
EXPOSE 80
```

Ubah `docker-compose.yml` backend: hapus `command:`, ganti port ke `"8000:80"`, dan sesuaikan `nginx.conf` proxy ke `http://backend:80/api/`.

**Bukti:**

```bash
docker compose up -d --build
docker compose logs backend | head -20    # 📸 tampilkan log FrankenPHP/Caddy
```

```bash
git add .
git commit -m "feat(backend): serve laravel with frankenphp"
git push -u origin feature/frankenphp
```

➡️ PR ke `dev` → `main`.

---

## 📄 Tahap 9 — Laporan PDF (Soal 8)

**Isi laporan:**

1. Cover + link repo
2. Langkah pengerjaan per soal (ringkas)
3. Screenshot (wajib):
   - [ ] Repo + daftar branch
   - [ ] Branch protection `main` & `dev`
   - [ ] Postman (file + request login & CRUD)
   - [ ] `php artisan test` hijau
   - [ ] Actions: CI hijau (PR/dev)
   - [ ] Actions: `main` dengan job `deploy` hijau
   - [ ] Actions: `dev`/PR **tanpa** deploy
   - [ ] Packages (2 image, tag `sha`)
   - [ ] `docker compose ps`
   - [ ] UI Vue: login, list, tambah, edit, hapus
   - [ ] Log container backend = FrankenPHP *(jika bonus)*
4. **Alur data:**
   `Browser (Vue :8080)` → Axios (`VITE_API_BASE_URL=/api`) → Nginx frontend → `http://backend:8000` (Laravel + Sanctum) → service `db` (MySQL volume) → JSON balik ke Vue.
5. Kendala & solusi
6. Tautan Postman Collection

Export PDF → **unggah ke Google Classroom**. ⚠️ Tanpa laporan = tidak dinilai.

---

## 🌳 Ringkasan Alur Branch & PR

```
main ─────────────●─────────●─────────●────────►
                  ╱ PR      ╱ PR      ╱ PR
dev  ──●───●───●─●───●─────●───●─────●
       ╱   ╱   ╱       ╱
    backend  frontend  docker  ci  cd  frankenphp
```

| Branch | Isi | Merge ke |
|---|---|---|
| `feature/backend-api` | Soal 1 | `dev` |
| `feature/frontend-crud` | Soal 2 | `dev` |
| `feature/docker` | Soal 5 | `dev` |
| `feature/compose` | Soal 6 | `dev` |
| `feature/ci` | Soal 3c | `dev` |
| `feature/cd` | Soal 4 | `dev` → `main` |
| `feature/frankenphp` *(bonus)* | Soal 7 | `dev` → `main` |

---

## ✅ Checklist Akhir

- [ ] `main` & `dev` terproteksi (PR + status check)
- [ ] `php artisan test` hijau di lokal & di CI
- [ ] `npm run build` hijau di CI
- [ ] Deploy hanya jalan di `main`
- [ ] Image GHCR ber-tag `sha` (bukan `latest`)
- [ ] `docker compose up -d --build` → CRUD jalan di browser
- [ ] `docker compose down && up -d` → data tetap (named volume)
- [ ] Tidak ada secret di repo / Dockerfile
- [ ] `.env.example` tersedia, `.env` di-`.gitignore`
- [ ] Postman Collection ter-export di repo
- [ ] Laporan PDF diunggah ke Google Classroom

---

**Semoga sukses — kerjakan berurutan, jangan lompat tahap.** 🚀