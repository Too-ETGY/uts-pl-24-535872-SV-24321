# Next Session Handoff — Report and FrankenPHP Decision

Updated: 2026-10-24

## Read first

1. [soal_ujian.md](./soal_ujian.md) is the teacher's authoritative assignment and scoring rubric.
2. [generalist-plan.md](./generalist-plan.md) is the cross-role plan and checklist.
3. Read [instructions.md](./instructions.md) only as a supplementary guide where it does not conflict with the teacher's task or the user's confirmed choices.

The user confirmed that the current public repository name is intentional and the project theme differs from their previous assignment. Do not reopen either decision.

## Verified implementation and release

- Backend Laravel/Sanctum auth and owned Note CRUD are implemented; tests previously passed: 16 tests, 65 assertions.
- Vue login/logout and note CRUD UI are implemented. The user manually checked the UI and confirmed it works; the frontend production build passed in its container.
- Docker Compose runs MySQL, Laravel, and Vue/Nginx. Service-to-service routing uses Compose DNS names (`db` and `backend`); the named database volume is `uts-pl-24-535872-sv-24321_dbdata`. The user confirmed data persistence.
- CI workflow: `.github/workflows/ci.yml`; required checks are `backend-test` and `frontend-build`.
- PRs #1–#6 are merged. PR #6 promoted `dev` to `main`.
- Main workflow run [40081474328](https://github.com/Too-ETGY/uts-pl-24-535872-SV-24321/actions/runs/40081474328) succeeded: `backend-test`, `frontend-build`, and `deploy` all passed. Deploy logs show successful backend and frontend GHCR push steps using commit-SHA tags. A `dev` workflow showed deploy skipped.
- The four repository Actions secret names `APP_KEY`, `DB_PASSWORD`, `DB_USERNAME`, and `DB_DATABASE` were configured from the local environment. Do not reveal or record secret values. GHCR authentication separately uses the automatic `GITHUB_TOKEN`.
- The API has no registration endpoint; the teacher only requires login/logout. The running database previously had no users; the local-only demo seeder account is not a production credential.

## Current local Git state

- This workspace was on `dev`, synced to `origin/dev` at `1ec9157746b70bacf320a912392ca4b15875e6fc`, with `origin/main` at `579e0ab7772f1b2ee2932ac519d0652502846fc5`.
- Local commit `c96b053 docs(devops): document required GitHub Actions secrets` is one commit ahead of `origin/dev`. Its direct push was rejected by the active PR ruleset. It updates `docs/github-settings.md` to distinguish required application secrets from the workflow's automatic `GITHUB_TOKEN`.
- Preserve this commit. If publishing it is desired, create a feature branch from the current local `dev`, push that branch, and open a PR to `dev`; do not force-push or bypass branch rules. The user believes this documentation-only change may not need to be teacher-facing.
- `agent_docs/` is ignored by `.gitignore`; edits in that folder are local handoff/checklist context and will not appear in ordinary Git status or be pushed.
- The local root `.env` is ignored. Do not inspect or expose its contents.

## Tomorrow's remaining work

1. Prepare the assignment PDF report and capture the teacher-required evidence listed in [soal_ujian.md](./soal_ujian.md):
   - public repository and branch list;
   - `main`/`dev` ruleset showing PR and required status checks;
   - Postman collection and exercised API requests;
   - passing backend tests;
   - green CI on PR/dev;
   - successful `main` run with green deploy;
   - PR/dev run with deploy skipped;
   - GitHub Packages page showing both images and their commit-SHA tags;
   - `docker compose ps`;
   - browser screenshots showing login and note list/create/edit/delete.
   The Secrets settings page with names visible (values hidden) can be useful supplementary evidence. Do not include secret values.
2. Include the repository link, Postman collection, concise implementation steps, data flow (`Browser/Vue → frontend Nginx → backend Laravel → MySQL named volume → JSON response`), and encountered issues plus fixes. Export PDF and upload it to Google Classroom.
3. Decide whether to attempt the optional +10 FrankenPHP bonus. No FrankenPHP work has been done; the current backend uses `php artisan serve`.
   - If skipping: record the decision explicitly and leave the optional implementation incomplete.
   - If selecting: implement on a new feature branch from latest `dev`; use a pinned FrankenPHP image, update Compose and proxy configuration, verify API traffic is actually served by FrankenPHP, run CI and browser CRUD, and capture backend logs for the report. Do not destabilize the completed core app or delay the required report without the user's approval.

## Checklist state

- Generalist T001–T013: checked complete.
- Generalist T014 and acceptance items for final evidence/report: remain open until screenshots and PDF are prepared.
- Generalist T015 / DevOps T042: remain open until the user explicitly decides whether to skip or implement FrankenPHP.
- Backend plan T016–T024: checked complete.
- Frontend plan T025–T032: checked complete.
- DevOps plan T033–T041: checked complete.
