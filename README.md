# LaravelOps Enterprise Platform

[![CI](https://github.com/mostafaeldefrawy28/laravelops-enterprise-platform/actions/workflows/ci.yml/badge.svg)](https://github.com/mostafaeldefrawy28/laravelops-enterprise-platform/actions/workflows/ci.yml)


An evidence-based modernization case study that moves a legacy Laravel 6 CMS to Laravel 12, PHP 8.3, Node 22, and an Alpine 3.23 runtime. The repository demonstrates administrative authorization, reproducible local containers, fail-closed CI policy, Kubernetes overlays, and AWS infrastructure design while keeping unverified and production-blocking work explicit.

## Executive summary

The project started as a legacy CMS with weak administrative route protection, inconsistent local setup, and deployment assets that did not form a trustworthy release path. The implementation established explicit `is_admin` authorization, an isolated Docker Compose workflow, mandatory GitLab CI quality and security gates, and environment-specific Kubernetes overlays.

The upgraded Laravel 12/Alpine image was loaded into the dedicated Minikube environment as `laravelops:local-7d1c6a067cbc-dirty-539d0746c20b`. The application and database Pods became Ready, the existing PVC remained Bound, all 20 migrations reported `Ran` without being re-executed, and `/` plus `/health` returned HTTP 200 through both the Service and NGINX Ingress. The same release candidate passed 39 PHPUnit tests with 1,393 assertions and repeated the 20 migrations against disposable MySQL outside Kubernetes.

This is local validation, not a production deployment. The AWS overlay is design-only. GitLab accepted the corrected cache configuration and later jobs exposed YAML, Composer, and container findings; all subsequent remediation in this working tree is locally validated only. No GitLab pipeline has run this final state, and credential rotation is unconfirmed.

## Problem statement

The modernization work addressed four practical risks:

- Administrative CRUD routes needed authentication and an explicit administrator permission boundary.
- Developers needed a repeatable local environment that could not target a production database accidentally.
- CI security checks needed to block the required path instead of reporting findings without enforcement.
- Kubernetes and Terraform assets needed clear local and AWS boundaries without implying that unverified cloud infrastructure was deployable.

## Architecture

```mermaid
flowchart LR
    Developer[Developer workstation]
    GitLab[GitLab CI definition<br/>server execution reached security jobs;<br/>final remediation not rerun]

    subgraph Compose[Docker Compose — locally verified]
        ComposeApp[Laravel + NGINX + PHP-FPM]
        ComposeDB[(MySQL 8)]
        ComposeVolumes[(Persistent volumes)]
        ComposeApp --> ComposeDB
        ComposeDB --> ComposeVolumes
    end

    subgraph Minikube[Minikube laravelops-smoke — runtime verified]
        Ingress[NGINX Ingress]
        Service[Laravel Service]
        Pod[Single Laravel Pod]
        DBService[MySQL Service]
        MySQL[MySQL StatefulSet]
        PVC[(2 Gi PVC)]
        Ingress --> Service --> Pod --> DBService --> MySQL --> PVC
    end

    subgraph AWS[AWS overlay — design only, NOT DEPLOYABLE]
        Argo[Argo CD Application<br/>manual sync policy]
        ALB[ALB Ingress placeholder]
        EKS[EKS workload placeholder]
        RDS[(RDS endpoint placeholder)]
        ECR[ECR digest placeholder]
        S3[S3 and IRSA references]
        Argo --> ALB --> EKS --> RDS
        ECR -. future image .-> EKS
        S3 -. unverified integration .-> EKS
    end

    Developer --> Compose
    Developer --> Minikube
    Developer --> GitLab
    GitLab -. future validated release .-> AWS
```

The Kubernetes application remains at one replica because sessions use the file driver. Local uploads use ephemeral Pod storage. The AWS overlay intentionally retains placeholders for ECR, RDS, ALB, IAM, DNS, certificates, and secret delivery.

## Implemented controls

- Laravel session authentication plus a `manage-cms` gate backed by `users.is_admin`.
- Authentication and authorization coverage for administrative CRUD operations in the main and import applications.
- No public administrator registration path.
- Laravel 12.77.0 for the main app and 12.70.0 for the import app, pinned in their respective Composer lockfiles. The stack uses PHP 8.3.35, PHPUnit 11.5, Node 22.23.3, and an Alpine 3.23 runtime.
- Pinned container base images and dependency lockfiles; build-only packages stay outside the runtime image.
- Non-root Laravel runtime behind NGINX and PHP-FPM.
- Docker Compose bootstrap with generated local-only configuration, isolated MySQL, health checks, and persistent volumes.
- GitLab CI validation for branches and merge requests with mandatory Composer, PHPUnit, frontend, Terraform, YAML, Docker, secret, dependency, and Trivy jobs.
- A final `gate:required` job that depends on every mandatory validation and security job.
- Kustomize base plus local and AWS overlays. Migration Jobs are manual examples and are not referenced by Kustomize or Argo CD.
- Argo CD references the AWS overlay and does not enable automated synchronization.

## Quickstart: Docker Compose

Requirements: Docker Engine, Docker Compose v2, Bash, OpenSSL, and curl. PHP, Composer, Node, MySQL, and application dependencies run inside containers.

```bash
./scripts/local-up.sh
```

The script creates an ignored mode-600 `.env.local`, builds the application, starts the explicit Compose project `laravelops-local`, verifies the database identity, runs migrations only against the isolated development database, and checks `/health`.

Open `http://127.0.0.1:8081`. Reuse the existing image and volumes with:

```bash
./scripts/local-up.sh --no-build
```

Inspect or stop the stack without deleting data:

```bash
docker compose -p laravelops-local --env-file .env.local -f docker-compose.yml ps
docker compose -p laravelops-local --env-file .env.local -f docker-compose.yml stop
```

Do not use `docker compose down -v` when local data must be preserved.

## Kubernetes validation

Render validation is non-mutating:

```bash
kubectl kustomize k8s/overlays/local >/dev/null
kubectl kustomize k8s/overlays/aws >/dev/null
```

The local overlay was runtime-tested only with the dedicated context `laravelops-smoke` and an isolated kubeconfig. The tested image tag is recorded in `k8s/overlays/local/kustomization.yaml`. The test used a local-only Secret created outside Git and manually executed migrations after proving the target schema was empty.

The AWS overlay must not be applied. Its blockers are documented in [the Kubernetes guide](k8s/README.md) and [the runtime validation backlog](docs/runtime-validation-backlog.md).

## Validation record

| Area | Evidence | Status |
| --- | --- | --- |
| Main Laravel tests | 22 tests, 985 assertions on isolated SQLite | Passed on PHP 8.3.35/Laravel 12.70 on 2026-10-16 |
| Import application tests | 17 tests, 408 assertions using its independent lockfile | Passed on PHP 8.3.35/Laravel 12.70 on 2026-10-16 |
| Combined PHPUnit evidence | 39 tests, 1,393 assertions | Passed against the current local testing image |
| Current Docker image | Multi-stage Alpine 3.23 runtime, non-root user | Build and `/health` smoke test passed locally |
| Isolated MySQL migrations | 20/20 migrations | Passed against disposable MySQL 8.0.46 |
| Composer audits | Main and import lockfiles | 0 advisories; both commands exited 0 |
| NPM audit | Main frontend `package-lock.json` | 0 vulnerabilities; exit 0 |
| Trivy | Exact current runtime image; all severities | 0 findings; exit 0 with pinned Trivy 0.76.0 |
| Local Kubernetes database | 20 migrations reported `Ran`; database Service resolved from the current Pod | Verified without re-running migrations against the preserved isolated PVC |
| Local Kubernetes resources | Laravel/MySQL Ready, PVC Bound, Service endpoints Ready | Verified with the Laravel 12/Alpine image on `laravelops-smoke` |
| Kubernetes HTTP smoke tests | `/` and `/health` returned 200 through Service and Ingress; anonymous `/panel` redirected to `/login` | Verified with the current local image |
| Kustomize | Local and AWS overlays render | Static validation; AWS remains design-only |
| GitLab CI | GitLab accepted the split cache and later executed jobs | Final local remediation has not run on a GitLab Runner |

Detailed evidence is mapped in [docs/evidence-matrix.md](docs/evidence-matrix.md).

## CI policy

`.gitlab-ci.yml` defines six stages: `validate`, `lint`, `test`, `build`, `security`, and `gate`. The pipeline accepts merge request and branch validation and suppresses duplicate branch pipelines when a merge request is open.

The final `gate:required` job needs every mandatory validation, test, build, and security job. Composer and NPM audits and Trivy HIGH/CRITICAL detection are fail-closed. Publication and deployment jobs are deliberately absent.

Local policy checks are available at:

```bash
scripts/ci/verify-pipeline.sh .gitlab-ci.yml
scripts/ci/test-required-gates.sh
```

Local checks are not evidence of GitLab Runner execution.

A GitHub Actions workflow (`.github/workflows/ci.yml`) mirrors the validation subset — secret-file check, Composer validation, PHP/YAML/shell/Dockerfile lint, Terraform format/validate, the main PHPUnit suite in the testing image, and the frontend build — for the GitHub copy of this repository. It has no publication or deployment jobs. The full fail-closed gate remains the GitLab pipeline above.

GitLab pipeline `#2952606200` exposed a platform-specific schema limit: `cache:key:files` accepts at most two paths. The Composer and NPM caches now use separate entries, and GitLab accepted that correction in a later run. A new branch or merge request pipeline is still required to validate the final dependency and image remediation on a real Runner.

## Repository map

| Path | Purpose |
| --- | --- |
| `app/` | Main Laravel application, import application, tests, migrations, and lockfiles |
| `docker/`, `Dockerfile` | NGINX, PHP-FPM entrypoint, and multi-stage image |
| `docker-compose.yml`, `scripts/local-up.sh` | Isolated local bootstrap |
| `.gitlab-ci.yml`, `scripts/ci/` | Fail-closed pipeline and policy regression checks |
| `.github/workflows/ci.yml` | GitHub Actions mirror of the validation subset |
| `k8s/base/` | Shared application resources |
| `k8s/overlays/local/` | Runtime-validated Minikube overlay with MySQL and NGINX Ingress |
| `k8s/overlays/aws/` | Design-only EKS/RDS/ECR/ALB integration placeholders |
| `k8s/jobs/` | Manual migration template excluded from automated sync |
| `argo/` | Argo CD Application targeting the AWS overlay |
| `terraform/` | Static AWS infrastructure design; no apply evidence |
| `observability/`, `k8s/observability/` | Monitoring configuration not runtime-validated here |
| `docs/` | Reports, runbooks, case study, evidence, and blockers |

## Limitations and release blockers

- The local audits currently report zero Composer advisories, zero NPM vulnerabilities, and zero Trivy findings, but these results are time-bound and have not been reproduced by a GitLab Runner.
- The separate import frontend still has a legacy `package.json` without a lockfile; it is excluded from the runtime image and remains a modernization backlog item.
- The pinned Trivy 0.76.0 exact-image result must be reproduced by GitLab before a release decision.
- No GitLab pipeline has completed `gate:required` for this final working tree.
- No AWS deployment, Terraform plan/apply, Argo CD sync, production migration, or production smoke test has occurred.
- AWS secret delivery, immutable ECR image publication, RDS wiring, ALB/DNS/TLS, shared sessions, and persistent uploads are not implemented and verified end to end.
- Revocation of the previously exposed GitLab token and rotation of the old kubeconfig client credential remain unconfirmed.

See [docs/runtime-validation-backlog.md](docs/runtime-validation-backlog.md) for explicit exit criteria.

## Design decisions & trade-offs

- The Laravel upgrade retains the existing CMS and isolates the separate import application with its own Composer lockfile. This preserves the migration path and import tests while leaving two dependency sets to maintain.
- A digest-pinned multi-stage image combines NGINX and PHP-FPM under a non-root runtime. This simplifies packaging the web application, while both processes share one container lifecycle and resource boundary.
- Docker Compose generates local configuration and persists MySQL and application storage. That supports repeatable local work, while Kubernetes currently needs external storage and a shared session backend before scaling.
- The Kubernetes Deployment stays at one replica because file sessions and ephemeral uploads are local to the pod. This avoids inconsistent state between replicas but limits availability and horizontal scaling.
- GitLab CI requires all mandatory validations and security scans, with a GitHub validation subset. This keeps publication and deployment under operator control, while the full GitLab gate and AWS runtime remain to be exercised.

## What I would do next

- Reproduce the entire fail-closed GitLab gate on an actual runner and record the dependency and image scan results.
- Implement and test persistent uploads and shared session storage before enabling multiple replicas.
- Validate import data handling and approved migrations, then exercise the AWS overlay with external Secrets, TLS and rollback and backup procedures.

## Portfolio documentation

- [Portfolio case study](docs/portfolio-case-study.md)
- [Evidence matrix](docs/evidence-matrix.md)
- [Runtime validation backlog](docs/runtime-validation-backlog.md)
- [Admin authorization report](docs/P0-admin-authorization-report.md)
- [Local bootstrap report](docs/local-bootstrap-report.md)
- [Kubernetes and GitOps guide](k8s/README.md)

## Safety boundary

This repository records local validation and infrastructure design. It does not demonstrate production readiness. Never commit environment files, kubeconfigs, tokens, Laravel keys, database credentials, cloud credentials, or generated Kubernetes Secrets.
