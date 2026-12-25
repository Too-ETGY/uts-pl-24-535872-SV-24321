# Project Plan and Generalist Agent Handoff

## Purpose

Build a small, deliberately satirical note-taking app: users sign in, write and manage their own notes expressing criticism of the government, and see a playful “government complaints notebook” presentation. The app stores text written by users; it does not generate insults or publish notes to a public feed.

This document is the cross-role source of truth and coordination plan. Role-specific execution details are in [backend-plan.md](./backend-plan.md), [frontend-plan.md](./frontend-plan.md), and [devops-plan.md](./devops-plan.md).

## Source and interpretation

- Treat [soal_ujian.md](./soal_ujian.md) as the teacher's authoritative task and scoring rubric. Use [instructions.md](./instructions.md) as a supplementary implementation guide; where it differs from the teacher's task or the user's confirmed choices, the teacher's task and confirmed choices take precedence.
- Treat the book (`Buku`) CRUD in the instructions as the example resource to replace with `Note`; retain its required Laravel API, Sanctum authentication, Vue CRUD, tests, Postman collection, Docker/Compose, CI, and CD requirements.
- Existing instructions do not specify a note schema or visual design. This plan makes the minimum assumptions explicit: a note has a required `title` and `content`; notes belong to their authenticated author; the interface uses a simple satirical notebook presentation. Do not add tags, sharing, comments, AI-generated content, or other unrequested features.
- The user confirmed that the current public repository name is intentional and that this theme differs from their previous assignment. Do not rename the repository or reopen the theme decision.
- Keep the branch/PR workflow required by the teacher's task. Do not edit the source task documents as part of implementation unless the user asks.

## Requirements

These `REQ` identifiers are planning traceability labels derived from the assignment; they are not present in the source instructions.

| ID | Requirement | Plan items | Completion evidence |
|---|---|---|---|
| REQ-001 | Users can log in and log out; protected API operations require Sanctum authentication. | 2.1, 2.2, 3.1 | Laravel auth routes/controller, API tests, Vue login/logout |
| REQ-002 | Authenticated users can create, read, update, and delete their own validated notes using JSON responses and the required status codes. | 2.2, 2.3 | Note model/migration/controller/routes, authorization and CRUD tests |
| REQ-003 | Vue provides a satirical notebook UI for sign-in and note CRUD, calls the configured API, and guards authenticated views. | 3.1, 3.2 | Login and notes views, API client, router guard, production build |
| REQ-004 | Docker Compose runs the frontend, Laravel backend, and MySQL with persistent database data. | 4.1 | Dockerfiles, Compose config, successful CRUD and persistence check |
| REQ-005 | GitHub Actions runs backend tests and frontend build on the required branches and pull requests. | 5.1 | Green `backend-test` and `frontend-build` jobs |
| REQ-006 | A successful push to `main` publishes backend and frontend images to GHCR tagged with the commit SHA; non-main builds do not deploy. | 5.2 | Workflow conditions, GHCR images, branch-run evidence |
| REQ-007 | Work follows the documented branch protection, PR, Postman, and report/evidence requirements. | 1.1, 2.4, 5.3 | Protected `main`/`dev`, exported collection, required screenshots and PDF |
| REQ-008 | FrankenPHP is an optional bonus, not a prerequisite for the core app. | 6.1 | If selected: FrankenPHP container starts and Compose proxy reaches it |

## Shared decisions and interfaces

- Planned stack: Laravel on PHP 8.5.12 or later patched 8.5, Sanctum, MySQL 8.4; Vue 3/Vite, Node 24.22.1 or later patched 24.x LTS, Axios and Vue Router; Docker Compose and GitHub Actions. These patch floors include the [PHP 8.5.12 security release](https://www.php.net/releases/8_5_12.php) and [Node 24.22.1 security release](https://nodejs.org/en/blog/release/v24.22.1) from 2026-10-21 and satisfy the assignment's PHP 8.3+ and Node 20+ minimums.
- If [instructions.md](./instructions.md) shows host-language commands or older sample versions, treat those as assignment examples only; preserve the required deliverables, but follow this plan's container-only rule and patched version floors.
- **Container-only development and validation:** all PHP/Composer/Artisan and Node/npm commands, dependency installs, builds, and tests must run inside the project's running, version-pinned Docker containers. Use the host only for Docker/Compose management, browser access, Git, and documentation. Do not update or use the user's host PHP 8.2.12, Composer 2.8.8, Node 24.11.1, npm, or pnpm for project commands.
- API base path: `/api`. Keep login public; protect logout and note endpoints with `auth:sanctum`.
- Use a consistent JSON shape for note operations and document it in the backend handoff before frontend integration. The frontend must use the actual backend response shape rather than fabricate a second contract.
- Validate `title` and `content` on the server. Return `201` on successful creation and `422` on validation failure; unauthenticated protected requests return `401`. A user must never read, update, or delete another user's notes.
- Keep secrets out of source, Docker images, and committed environment files. Provide `.env.example`; use runtime environment variables and GitHub Actions secrets where needed.
- The satirical framing is presentation and user-authored note content. Do not turn this into a public publishing or automated-insult feature.

## Environment and current state

- This is an existing Laravel/Vue project; `backend/composer.json`, `backend/composer.lock`, `frontend/package.json`, and `frontend/package-lock.json` are present. The old initial-preflight note that these manifests were absent is obsolete.
- Keep PHP, Composer, Node, npm, builds, dependency installation, and tests inside the version-pinned Docker containers. Never use host language runtimes for project commands.
- The last confirmed app containers were the production `backend`, `frontend`, and `db` services. Development containers were removed to save space; recreate them with `docker compose --profile dev up -d --build` when container-based tests are needed.
- The repository root `.env` is ignored by Git. Never read, print, commit, or copy its values into a handoff. Repository Actions secret names `APP_KEY`, `DB_PASSWORD`, `DB_USERNAME`, and `DB_DATABASE` were configured; secret values must remain undisclosed.
- See [session-handoff.md](./session-handoff.md) for the latest verified Git/GitHub state and the remaining report/FrankenPHP decision.

## Execution order and work breakdown

### Phase 1 — Repository and contract

- [x] T001 [Plan:1.1] Create the required backend/frontend repository structure, protect `main` and `dev` with PR rules, and follow the feature-branch PR flow in `instructions.md`.
- [x] T002 [Plan:1.2] Record the note fields, ownership rule, authentication behavior, status codes, and JSON response examples in the backend handoff before implementing the frontend.

### Phase 2 — Backend

- [x] T003 [Plan:2.1] Initialize Laravel and Sanctum inside the version-pinned backend container, implement login/logout, and test auth behavior in `backend/`.
- [x] T004 [Plan:2.2] Implement the owned-note migration, model, validation, CRUD API, and authorization in `backend/`.
- [x] T005 [Plan:2.3] Add feature tests for unauthenticated access, note CRUD, validation, and cross-user isolation in `backend/tests/`.
- [x] T006 [Plan:2.4] Export the verified login/logout and note CRUD requests to `docs/postman_collection.json`.

### Phase 3 — Frontend

- [x] T007 [Plan:3.1] Implement the Axios client, login/logout, token handling, and authenticated route guard in `frontend/src/`.
- [x] T008 [Plan:3.2] Implement the satirical notebook screen and create/list/edit/delete note flows in `frontend/src/`.
- [x] T009 [Plan:3.3] Verify the UI against the running API and produce a successful frontend build inside the running Node container.

### Phase 4 — Containers and delivery

- [x] T010 [Plan:4.1] Add production-appropriate Dockerfiles and Compose services for frontend, backend, and MySQL, including a named database volume.
- [x] T011 [Plan:4.2] Start the Compose development profile, run backend/frontend checks inside its running app containers, and confirm browser CRUD and retained data after container recreation.
- [x] T012 [Plan:5.1] Add container-based CI jobs for Laravel tests and Vue build, then require those checks for protected branches.
- [x] T013 [Plan:5.2] Add the main-only GHCR publish job with least-privilege permissions and immutable SHA tags; verify it is skipped on PR/dev runs.
- [ ] T014 [Plan:5.3] Verify branch protections and collect the assignment screenshots, Postman proof, and PDF report required by `instructions.md`.

### Optional phase — FrankenPHP bonus

- [ ] T015 [Plan:6.1] Only after the core Compose setup passes, replace the backend runtime with FrankenPHP and verify the adjusted port/proxy configuration.

## Agent coordination

1. The generalist owns the shared contract, sequencing, integration decisions, and final end-to-end acceptance. It can take on cross-cutting work or fill in for a blocked/unavailable role, but must coordinate before changing work another agent is actively implementing. It must follow the container-only rule for every project build, dependency installation, and test.
2. Backend agent completes T003–T006 and reports actual API paths, payloads, response examples, environment variables, migration steps, and test results.
3. Frontend agent starts after T002; it may scaffold independently but must confirm the API contract with the backend agent before wiring CRUD.
4. DevOps agent can prepare container/CI scaffolding in parallel, but must use the agreed API path, service names, and environment variable names. Final Compose verification waits for backend and frontend builds.
5. Merge changes through feature branches and PRs into `dev`; promote to `main` only after required checks and review. Configure branch protection for both `main` and `dev`, then enable main-only publishing after CI is green.
6. Raise conflicts, missing assignment details, or failed validation explicitly. Do not silently change the stack, branch policy, API shape, or core scope.

## Generalist acceptance checklist

- [ ] Backend and frontend agents have delivered their handoff notes; tests/builds pass inside running containers using the pinned PHP/Composer/Node security floors.
- [x] `docker compose up -d --build` starts the production services for browser-based sign-in and note CRUD; start `docker compose --profile dev up -d --build` before any project checks, and execute them only via `docker compose exec backend-dev ...` / `docker compose exec frontend-dev ...`.
- [x] Notes are scoped to their author; no access token or secret is committed.
- [x] A `docker compose down` followed by `docker compose up -d` retains database records through the named volume.
- [x] CI is green on PR/dev; GHCR publish runs only for `main` and uses commit-SHA tags.
- [ ] Postman collection, assignment screenshots, and PDF report are prepared.
- [ ] FrankenPHP is explicitly marked skipped or verified as a bonus.

## Applied guidelines and limitations

No migration-specific guidelines apply. This is a new implementation based on the assignment instructions, not a source-code rewrite. The source instructions prescribe commands and outcomes but do not fully define validation limits, exact API envelopes, UI layout, or deployment target; agents should use framework defaults and record any consequential choice in their handoff.

## Project structure

```text
backend/                       Laravel API, Sanctum, notes, migrations, tests
frontend/                      Vue/Vite SPA, API client, router, views
.github/workflows/ci.yml       backend/frontend CI and main-only GHCR publish
docker-compose.yml             frontend, backend, MySQL, named data volume
.env.example                   placeholders only; real .env is ignored
docs/postman_collection.json   exported API requests
agent-docs/                       source instructions and these agent handoffs
```
