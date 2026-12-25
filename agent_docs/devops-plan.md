# DevOps Agent Plan — Containers, CI, and GHCR

## Mission

Make the Laravel/Vue/MySQL application reproducibly runnable in Docker Compose, validate it in GitHub Actions, and publish images to GHCR only after a successful push to `main`.

## Read first and coordination

- Assignment requirements and command examples: [instructions.md](./instructions.md)
- Overall scope, shared requirements, and sequencing: [generalist-plan.md](./generalist-plan.md)
- Backend environment/API details: [backend-plan.md](./backend-plan.md)
- Frontend build/runtime details: [frontend-plan.md](./frontend-plan.md)
- Own root Compose/CI configuration and container files. Coordinate service names, ports, health/readiness behavior, and environment variable names with the backend/frontend agents before final integration.

## Constraints

- Use the Dockerfile/Compose/Actions approach in the source instructions; do not introduce an unrelated cloud platform or infrastructure-as-code stack.
- Use `php:8.5.12-cli-alpine` or a later patched PHP 8.5 image for backend build/test/runtime. PHP 8.5.12 is the security release available on 2026-10-21 and satisfies the assignment's PHP 8.3+ minimum. Keep the image on the latest patched 8.5 release when updating.
- Use `node:24.22.1-alpine` or a later patched Node 24.x LTS image for frontend build/test. Node 24.22.1 is the 2026-10-21 security release; do not use the older host Node 24.11.1 or the assignment's EOL Node 20 example. Keep the image on the latest patched 24.x release when updating.
- If [instructions.md](./instructions.md) shows host-language commands or older sample versions, treat those as assignment examples only; preserve the required deliverables, but use these containerized version floors and CI approach.
- Run all PHP, Composer, Node, npm, builds, dependency installs, and tests inside the project's version-pinned Docker containers. Do not invoke host `php`, `composer`, `node`, `npm`, or `pnpm` for this project, and do not ask the user to update those host tools. The Docker CLI/engine may be used on the host to manage containers.
- Pin Composer in the backend build/test image to **2.10.3 or later**. Do not use the host Composer 2.8.8, which reported security advisories. This project uses npm; do not use the installed pnpm 10.15.1.
- Never commit real secrets or place them in Docker build arguments, Dockerfiles, image layers, or logs.
- `.env.example` contains placeholders only; the real `.env` remains ignored.
- GHCR tags use `${{ github.sha }}`; do not use `latest` as the release identity.
- Publish only on a push to `main`, and only after both test/build jobs pass. PR and `dev` runs must not publish.
- Keep FrankenPHP optional until the default Compose flow is verified.

## Work breakdown

### Plan 4.1 — Containerization and local orchestration

- [x] T033 [Plan:4.1] Add `backend/Dockerfile` using `php:8.5.12-cli-alpine` or a later patched PHP 8.5 image and Composer 2.10.3+ for production and test targets; add `backend/.dockerignore` and exclude test dependencies and local secrets from production images.
- [x] T034 [Plan:4.1] Add a multi-stage `frontend/Dockerfile` using `node:24.22.1-alpine` or a later patched Node 24.x image, including a running development/test target and production Nginx image; add SPA/API proxy configuration and `.dockerignore`.
- [x] T035 [Plan:4.1] Add root `.env.example` and `docker-compose.yml` with MySQL, production frontend/backend, and opt-in running `backend-dev` and `frontend-dev` test services; use runtime-only configuration and a named MySQL volume.
### Plan 4.2 — Local acceptance and persistence

- [x] T036 [Plan:4.2] Start the development Compose profile and keep its test services running; execute backend tests with `docker compose exec backend-dev php artisan test` and frontend checks with `docker compose exec frontend-dev npm run build`; verify browser CRUD and DB persistence.

### Plan 5.1 — Continuous integration

- [x] T037 [Plan:5.1] Add `.github/workflows/ci.yml` with `backend-test` and `frontend-build` jobs that start containers from the same pinned Docker test/build targets and execute checks inside those running containers; do not use host-runner PHP/Composer/Node/npm setup actions.
- [x] T038 [Plan:5.1] Configure push/PR triggers, confirm both named status checks are green, and require them in the protected-branch rules for `main` and `dev`.

### Plan 5.2 — Image publishing

- [x] T039 [Plan:5.2] Add a `deploy` job in `.github/workflows/ci.yml` gated to successful pushes to `main`, dependent on both CI jobs, with only `contents: read` and `packages: write` permissions.
- [x] T040 [Plan:5.2] Build and push backend and frontend images to GHCR with the repository-qualified commit SHA tag; verify the workflow does not publish on a PR or `dev`.
- [x] T041 [Plan:5.2] Document required GitHub secrets/settings without adding their values to the repository; prefer `GITHUB_TOKEN` for GHCR authentication as shown in the instructions.

### Optional Plan 6.1 — FrankenPHP

- [ ] T042 [Plan:6.1] After default Compose acceptance, optionally switch the backend image/runtime to FrankenPHP and update the backend port and frontend proxy target; rerun the full Compose smoke test.

## Acceptance criteria

- `docker compose up -d --build` starts MySQL, Laravel, and Vue/nginx; the browser can log in and complete note CRUD.
- For project tests/builds, start the development services with `docker compose --profile dev up -d --build`, then run commands with `docker compose exec backend-dev ...` or `docker compose exec frontend-dev ...`. Never run the PHP/Node commands directly on the host.
- MySQL uses a named volume, and data remains after container down/up.
- Backend dependencies are installed reproducibly; frontend uses a multi-stage production build.
- The app's runtime/build/test versions meet the PHP 8.5.12 and Node 24.22.1 security floors; Composer in the container is 2.10.3+.
- Local PHP/Composer/Node/npm/pnpm commands are not used. Local dependency installs, tests, and builds run inside the running `backend-dev` / `frontend-dev` containers; CI runs the same version-pinned checks inside running containers.
- No real secrets are tracked or baked into images; `.env.example` is safe to commit.
- CI runs backend tests and frontend build for required branches/PRs, and reports check names `backend-test` and `frontend-build`.
- The deploy job requires both CI jobs and runs only on push to `main`; GHCR images use commit-SHA tags.
- Provide evidence for green CI, skipped deploy on PR/dev, successful main publish, Compose services, and persistence for the final report.
- Mark FrankenPHP explicitly as either skipped or verified; it is a bonus, never a blocker for the core deliverable.

## Handoff

Report changed configuration paths, required runtime variables, commands to build/start/stop the stack, any setup required in GitHub settings, test evidence, and any unresolved failure to the generalist. Do not claim deployment succeeded without verifying the actual workflow run and GHCR package.
