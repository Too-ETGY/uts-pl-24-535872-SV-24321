# Backend Agent Plan — Satirical Notes API

## Mission

Implement the Laravel API for a small authenticated note-taking app. Notes are user-authored criticism/satire about the government. The backend stores and returns the supplied text; it does not generate content or expose notes publicly.

## Read first and coordination

- Source rubric and stack: [instructions.md](./instructions.md)
- Shared decisions, requirement IDs, and sequencing: [generalist-plan.md](./generalist-plan.md)
- This plan owns `backend/` and the Postman export at `docs/postman_collection.json`. Do not implement Vue or CI/CD here.
- Preserve Laravel, PHP 8.3+ minimum, Sanctum, MySQL, and the branch/PR workflow from the instructions. Use PHP 8.5.12 or later patched 8.5 and Composer 2.10.3+ in backend build/test containers. Replace the example `Buku` resource with `Note`.
- **Container-only rule:** never run host `php`, `composer`, or `artisan` commands. Start the Compose development profile and run Composer, Artisan, migrations, and tests with `docker compose exec` inside the running `backend-dev` container. Do not update the user's XAMPP/PHP or global Composer.

## Contract to deliver

- Public `POST /api/login`; authenticated `POST /api/logout`.
- Authenticated note endpoints under `/api/notes` for list, create, show, update, and delete.
- A note has `id`, `user_id`, `title`, `content`, and framework-managed timestamps. `title` and `content` are required and validated server-side.
- Every query and mutation is scoped to the authenticated user. Requests for another user's note must not disclose or modify it.
- Return JSON consistently. Successful create returns `201`; validation errors return `422`; requests without a valid token to protected routes return `401`.
- Before frontend implementation depends on the API, report the exact JSON examples and any actual route/model conventions to the generalist and frontend agent.

## Work breakdown

### Plan 2.1 — Authentication

- [x] T016 [Plan:2.1] Start `backend-dev` with the Compose development profile, then initialize Laravel and install/configure Sanctum using Composer inside that running container; implement login/logout using the project’s existing auth conventions.
- [x] T017 [Plan:2.1] Ensure login returns the token and authenticated user data needed by the Vue client; logout revokes the current token.

### Plan 2.2 — Notes API

- [x] T018 [Plan:2.2] Add the notes table migration and `Note` model with user ownership and mass-assignment limited to validated fields in `backend/database/migrations/` and `backend/app/Models/`.
- [x] T019 [Plan:2.2] Implement `Api/NoteController` CRUD in `backend/app/Http/Controllers/Api/NoteController.php`, validating title/content and scoping all operations to the signed-in user.
- [x] T020 [Plan:2.2] Register public auth and protected note routes in `backend/routes/api.php`; keep endpoint naming consistent with the contract.

### Plan 2.3 — Verification

- [x] T021 [Plan:2.3] Add API feature tests in `backend/tests/Feature/Api/` for login/logout, unauthenticated `401`, create `201`, validation `422`, complete CRUD, and user isolation.
- [x] T022 [Plan:2.3] With the backend development container running, run `docker compose exec backend-dev php artisan test`; resolve failures inside the container without invoking host PHP.

### Plan 2.4 — API handoff and Postman

- [x] T023 [Plan:1.2] Publish exact request/response examples, route paths, environment requirements, and ownership/error behavior for frontend and DevOps handoff.
- [x] T024 [Plan:2.4] Create and export a Postman collection covering Login, Logout, List, Show, Store, Update, and Destroy to `docs/postman_collection.json`; use a collection variable for the login token and avoid embedding real credentials.

## Acceptance criteria

- All protected endpoints reject missing/invalid credentials with `401`.
- Users can only list and mutate their own notes; cross-user access cannot reveal note content.
- Create/update validation is enforced by Laravel, with invalid input returning `422`.
- CRUD and auth feature tests pass using the configured test database inside the running, version-pinned backend container (PHP 8.5.12 or later patched 8.5; Composer 2.10.3+).
- `docs/postman_collection.json` can exercise every required route against the local API.
- Handoff includes tested API response examples, container-based migration/startup steps, required environment variable names, and the container test command/result.

## Boundaries and risks

- Do not add public sharing, comments, tags, automatic text generation, or broader moderation/product features.
- Keep secrets out of `.env.example`, tracked files, tests, and the Postman export.
- The instructions do not define exact content length limits or a response envelope. Choose reasonable Laravel validation limits and a consistent JSON shape, document the choices, and coordinate before frontend wiring.
