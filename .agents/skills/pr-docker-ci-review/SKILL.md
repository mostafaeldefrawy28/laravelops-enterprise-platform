---
name: pr-docker-ci-review
description: Pre-merge review of container, pipeline, manifest and infrastructure changes in LaravelOps Enterprise Platform. Use before opening or updating a merge request that touches Dockerfile, .dockerignore, docker-compose, docker/entrypoint.sh, .gitlab-ci.yml, scripts/ci, k8s/ or terraform/, or when asked whether such a change is safe to merge. Skip application-only changes that touch none of those paths.
---

# Pre-PR Docker and CI review

Read-only. Report findings; do not edit files while running this review unless the user asks you to.

## Inputs

- The change under review: `git diff --stat main...HEAD` and `git diff main...HEAD`
- Paths that trigger this review: `Dockerfile`, `.dockerignore`, `docker-compose.yml`, `docker-compose.localstack.yml`, `docker/entrypoint.sh`, `docker/nginx.conf`, `.gitlab-ci.yml`, `scripts/`, `k8s/`, `terraform/`, and the three `.env.example` files.

If the diff touches none of those, say so in one line and stop.

## Step 1: run the local checks that exist, and record real output

Run only the ones the diff makes relevant. If a tool is not installed, say the check did not run; never report it as passing.

- Pipeline policy: `scripts/ci/verify-pipeline.sh .gitlab-ci.yml` and `scripts/ci/test-required-gates.sh`
- Dockerfile changed: `hadolint Dockerfile`
- Shell changed: `shellcheck docker/entrypoint.sh scripts/*.sh scripts/ci/*.sh`
- Compose changed: `LOCAL_APP_KEY=ci-key LOCAL_DB_PASSWORD=ci-db LOCAL_DB_ROOT_PASSWORD=ci-root docker compose config --quiet`
- Manifests changed: `kubectl kustomize k8s/overlays/local >/dev/null` and `kubectl kustomize k8s/overlays/aws >/dev/null`
- Terraform changed: `terraform -chdir=terraform fmt -check -recursive -diff`, then `terraform -chdir=terraform init -backend=false -input=false -lockfile=readonly && terraform -chdir=terraform validate`
- PHP changed: `find app -path '*/vendor' -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l`

## Step 2: Dockerfile and image

- Base images still pinned by digest, not by a floating tag.
- Build-only packages stay in earlier stages; the final `application` stage carries no compilers, `git` or `unzip`.
- Runtime still runs as `USER www-data`, still `EXPOSE 8080`, and keeps `HEALTHCHECK` on `http://127.0.0.1:8080/health`.
- No secret in `ARG`, `ENV` or a `COPY` of an env file. The entrypoint must still refuse to start without `APP_KEY`.
- `.dockerignore` still excludes `.env`, `app/.env`, `app/vendor`, `app/node_modules`, `app/import`, `docs`, `scripts` and `k8s/secret*.yaml`. A new build context entry that ships secrets or the import app is a finding.
- The `testing` target still ends with PHPUnit as its entrypoint, and `runtime` still inherits from `application`.

## Step 3: Compose and local run

- `app` and `db` healthchecks still present; `db` still gated by `condition: service_healthy`.
- Every credential still comes through `${VAR:?message}` from `.env.local`; no literal password in the file.
- Ports still bound to `127.0.0.1`, not `0.0.0.0`.
- MySQL image still digest-pinned.
- No instruction added anywhere that deletes the `dbdata` or `app_storage` volumes.

## Step 4: GitLab CI

- Every mandatory job still appears in `gate:required`'s `needs`. A new blocking job that is missing there does not block the merge.
- No `allow_failure: true` on a mandatory job, no `docker push`, no deploy or release job. The pipeline is validation-only by design.
- `security:container-image` still uses `--severity HIGH,CRITICAL --exit-code 1`.
- Composer and NPM audits still fail the job on a non-zero exit; the `set +e` blocks must still end in `test "$status" -eq 0`.
- `cache:key:files` holds at most two paths. GitLab rejected three paths in pipeline #2952606200.
- Every job's image is digest-pinned where the current pipeline pins it.
- New env vars used by a job are also present in the matching `.env.example`, or `validate:env` fails.
- Test and scan artifacts still write under `build/reports/` and keep their `when: always` where they had it.

## Step 5: Kubernetes and Terraform

- Base stays in `k8s/base`; environment differences go through overlay patches. No new loose manifest at the repo root.
- Deployment stays at one replica and keeps `emptyDir` for `storage`, `bootstrap/cache` and `/tmp` until a shared session backend exists.
- `k8s/overlays/aws` stays non-deployable: placeholders for ECR, RDS, ALB, IAM and DNS are not replaced with values that look real without evidence.
- `secret.example.yaml` values stay placeholders containing `replace-with`.
- Terraform: no state file, no `.tfvars` with values, no real account id, and `terraform/backend.hcl` stays out of Git.

## Step 6: Secrets and evidence

- Sweep the diff for keys, tokens, kubeconfig content, database dumps and real hostnames: `git diff main...HEAD | grep -nE '(APP_KEY|PASSWORD|SECRET|TOKEN|BEGIN [A-Z ]*PRIVATE KEY)'`.
- Any change to what was actually validated must update the README validation table and `docs/runtime-validation-backlog.md`. A new claim of "verified" needs the command and the date, or it is a finding.
- `kaiangro_sami.sql` stays untouched: it is a content dump that has no business growing.

## Output

One table, ordered Critical, High, Medium, Low:

| Severity | Finding | File:line | Why it matters | Suggested fix |

Then one line: `safe to open the PR: yes` or `safe to open the PR: no`.

Verdict rules:

- Any Critical or High finding: `no`.
- A relevant check that could not run: `no`, with the missing tool named.
- Pipeline policy scripts fail: `no`.
- Nothing above: `yes`, followed by the list of checks that actually ran and the ones you skipped.
