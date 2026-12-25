# Frontend Agent Plan — Satirical Notes Notebook

## Mission

Build the Vue interface for the authenticated notes API: login, view and manage notes, and log out. Give it a light, clearly satirical “government complaints notebook” identity without distracting from CRUD or generating/publishing note text.

## Read first and coordination

- Source rubric and stack: [instructions.md](./instructions.md)
- Shared requirements and task order: [generalist-plan.md](./generalist-plan.md)
- API implementation/handoff: [backend-plan.md](./backend-plan.md)
- This plan owns `frontend/`. Do not change Laravel API behavior or CI/CD configuration.
- Use Vue 3/Vite, Node 24.22.1 or later patched 24.x LTS, Axios, and Vue Router. This satisfies the assignment’s Node 20+ minimum and includes the October 21, 2026 Node security fixes. Confirm the backend’s actual response shape and endpoint paths before implementing API-dependent UI.
- **Container-only rule:** do not run host `node`, `npm`, or `pnpm` commands for project setup, install, build, or tests. Start the Compose development profile and run project commands with `docker compose exec frontend-dev ...` inside the running container. Do not update the user's host Node/npm/pnpm.

## User experience and behavior

- Unauthenticated visitor sees a login form and cannot open the notes screen.
- Successful login stores the returned token and navigates to the notes notebook.
- Authenticated user can list notes, create a note with title/content, edit it, delete it with a clear confirmation, and log out.
- API errors are visible and actionable; do not show success when the API request failed.
- Keep note content user-authored. Do not add a public feed, automated insult generation, or unsupported features.
- Use a small, responsive layout with satirical labels/copy; keep controls and form labels clear and accessible.

## Work breakdown

### Plan 3.1 — Client and authentication

- [x] T025 [Plan:3.1] Create the Axios API client in `frontend/src/api.js` using `VITE_API_BASE_URL` and attach the stored bearer token to authenticated requests.
- [x] T026 [Plan:3.1] Implement login, token persistence, logout, and explicit API error handling in `frontend/src/`.
- [x] T027 [Plan:3.1] Add Vue Router routes and a navigation guard that sends unauthenticated users to `Login.vue` and authenticated users to the notebook.

### Plan 3.2 — Notebook and CRUD

- [x] T028 [Plan:3.2] Implement the login view in `frontend/src/views/Login.vue` with labeled inputs, submission state, and visible authentication errors.
- [x] T029 [Plan:3.2] Implement the notes list and create/edit/delete flows in `frontend/src/views/Notes.vue`, using the backend API contract and showing loading, empty, validation, and failure states.
- [x] T030 [Plan:3.2] Add the satirical notebook styling and responsive layout in the existing frontend styles without weakening readability or keyboard access.

### Plan 3.3 — Validation and handoff

- [x] T031 [Plan:3.3] Configure development and production API base URLs in `frontend/.env.development` and `frontend/.env.production` without committing secrets.
- [x] T032 [Plan:3.3] With the Compose development profile running, execute frontend install/build and any tests using `docker compose exec frontend-dev ...` inside the Node 24.22.1+ container, then verify sign-in and note CRUD in a browser against the Laravel API.

## Integration contract

- Development API URL follows the source instructions (`http://localhost:8000/api`); production uses the same-origin `/api` path behind the frontend web server.
- Use backend-confirmed login response/token field and note response shape. Do not guess or silently normalize a mismatched contract; report discrepancies to the generalist.
- Attach bearer auth only when a token exists. On expired/invalid authentication, return the user to login and show a useful message.
- Keep client credentials out of source. Token persistence must match the current assignment’s local-storage pattern unless the backend/generalist identifies a concrete incompatibility.

## Acceptance criteria

- Login succeeds with valid credentials, and failure is clearly displayed.
- Router protection prevents access to the notebook without a token.
- Create/list/show/edit/delete work against the authenticated API and reflect the latest server data.
- API validation and network errors are surfaced; failed operations do not appear successful.
- Logout clears the local token and returns to login.
- The UI works at the Compose-served production path and the containerized production build passes using Node 24.22.1 or a later patched 24.x release.
- Layout remains usable on narrow screens and all inputs/actions have accessible names.
