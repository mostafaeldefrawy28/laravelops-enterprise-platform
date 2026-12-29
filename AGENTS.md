# AGENTS.md

## What this repository is

LaravelOps Enterprise Platform: a legacy Laravel 6 CMS modernized to Laravel 12, shipped as one multi-stage Alpine image that runs NGINX plus PHP-FPM as non-root `www-data` on port 8080 with a `HEALTHCHECK` on `/health`. Check the `Dockerfile` for the pinned PHP, Node and Alpine versions. The main app (`app/`) and the import app (`app/import/`) have separate `composer.lock` and `phpunit.xml` files. Check each lockfile for the exact framework version. Kubernetes is Kustomize; `terraform/` is a static AWS design that has never been applied.

## Hard rules

- Never write real secrets: no `.env`, `kubeconfig*`, `APP_KEY`, database or cloud credentials, and no generated Kubernetes Secret. Only `*.example` files with empty or `replace-with` placeholders. CI fails a tracked `.env*` or `kubeconfig*` in `validate:env` and scans for literal credentials in `security:secrets`.
- Never delete local data: no `docker compose down -v` and no `docker volume rm` against the `laravelops-local` project.
- Never publish or deploy from CI. No `docker push`, no deploy job, no `allow_failure: true`, and `gate:required` must keep depending on every mandatory job. Run the GitLab policy checks below to catch regressions.
- Do not apply `k8s/overlays/aws` and do not run `terraform apply`. Both are design-only; the blockers are listed in `k8s/README.md` and `docs/runtime-validation-backlog.md`.
- Keep the Deployment at one replica. Sessions use the file driver and uploads are `emptyDir`; scaling out before adding a shared session backend is a correctness bug, not a tuning choice.
- Do not add an un-locked install for `app/import`. It resolves its own `composer.lock` inside the test image.
- `.agents/skills/` is tracked so the review skill moves with the repo. Other `.agents/` state and `.codex/` stay gitignored.

## Commands

Local stack:

- `./scripts/local-up.sh` creates a mode-600 `.env.local` with generated keys, builds the image, starts Compose project `laravelops-local`, verifies the database identity, runs migrations and waits for `/health`. App: http://127.0.0.1:8081
- `./scripts/local-up.sh --no-build` reuses the existing image
- `docker compose -p laravelops-local --env-file .env.local -f docker-compose.yml ps` and `... stop`

PHPUnit, main app (`app/phpunit.xml`, SQLite `:memory:`, suites `Unit` and `Feature`):

- `docker build --target testing -t laravelops-test:local .`
- `docker run --rm laravelops-test:local --colors=never`
- one file: `docker run --rm laravelops-test:local --colors=never tests/Feature/AdminAuthorizationTest.php`
- one test: add `--filter=<name>`

Import app tests (separate lockfile): run inside the same test image with its own install, exactly as `test:applications` does. Copy that job's `docker create --user root --entrypoint sh ...` command instead of inventing a shorter one.

Frontend build: `npm --prefix app ci --no-audit --no-fund && npm --prefix app run production`

Runtime image: `docker build --target runtime -t laravelops:local .`, then run it with `APP_KEY`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` and `curl -fsS http://127.0.0.1:8080/health`.

## CI and local checks

GitHub Actions (`.github/workflows/ci.yml`) validates pull requests and pushes to `main`. The `validate` job rejects tracked runtime secrets, checks both Composer manifests, runs lint and validates Terraform. The `test` job runs the main PHPUnit suite. The `frontend` job builds assets.

GitLab CI (`.gitlab-ci.yml`) defines the full fail-closed gate, including import tests, MySQL migrations, runtime image checks and security scans. Reproduce its merge request jobs as follows.

| Job | Reproduce locally |
| --- | --- |
| `validate:pipeline-policy` | `scripts/ci/verify-pipeline.sh .gitlab-ci.yml && scripts/ci/test-required-gates.sh` |
| `validate:env` | the `git ls-files` secret-file check plus the `grep -q "^KEY="` checks on the three `.env.example` files |
| `validate:composer` | `composer validate --working-dir=app --strict --no-check-publish`, then the same with `--working-dir=app/import` |
| `terraform:fmt` | `terraform -chdir=terraform fmt -check -recursive -diff` |
| `terraform:validate` | `terraform -chdir=terraform init -backend=false -input=false -lockfile=readonly` then `terraform -chdir=terraform validate` |
| `validate:dockerfile` | `hadolint Dockerfile` |
| `lint:yaml` | the Ruby Psych parse of every `*.yml` and `*.yaml` outside `app/vendor` and `app/node_modules` |
| `lint:php` | `find app -path '*/vendor' -prune -o -path '*/node_modules' -prune -o -name '*.php' -print0 \| xargs -0 -n1 php -l` |
| `lint:shell` | `shellcheck docker/entrypoint.sh scripts/*.sh scripts/ci/*.sh` |
| `lint:compose` | `LOCAL_APP_KEY=ci-key LOCAL_DB_PASSWORD=ci-db LOCAL_DB_ROOT_PASSWORD=ci-root docker compose config --quiet` |
| `test:applications`, `test:mysql-migrations`, `test:frontend`, `build:runtime-image` | the job scripts in `.gitlab-ci.yml` |
| `security:secrets`, `security:composer`, `security:npm`, `security:container-image` | the job scripts; all four are fail-closed |

`gate:required` aggregates the mandatory GitLab jobs.

Report local checks, GitHub Actions and GitLab Runner results separately.

## Code Review Rules

- A new environment variable belongs in `.env.example`, `app/.env.example` or `app/import/.env.example` with an empty or placeholder value, never a real one.
- New Kubernetes resources belong in `k8s/base` with an overlay patch, never as a loose file at the repo root. The root `k8s-deployment.yaml` is a comment-only compatibility file.
- Dockerfile changes must keep the digest-pinned bases, the non-root `www-data` user, the `/health` HEALTHCHECK, and build tooling out of the final stage.
- Admin route tests must cover both the unauthenticated redirect and the non-admin 403 path, the way `app/tests/Feature/AdminAuthorizationTest.php` does.
- Validation claims stay time-bound and reproducible. If something was not run, the README and `docs/runtime-validation-backlog.md` must keep saying so.

## Before opening a pull or merge request

Run `$pr-docker-ci-review` for changes within its scope.
