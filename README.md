# LaravelOps Enterprise Platform

An evidence-based modernization case study for a legacy Laravel 6 CMS. The repository demonstrates administrative authorization, reproducible local containers, fail-closed CI policy, Kubernetes overlays, and AWS infrastructure design while keeping unverified and production-blocking work explicit.

## Executive summary

The project started as a legacy CMS with weak administrative route protection, inconsistent local setup, and deployment assets that did not form a trustworthy release path. The implementation established explicit `is_admin` authorization, an isolated Docker Compose workflow, mandatory GitLab CI quality and security gates, and environment-specific Kubernetes overlays.

The current application image was built from Git HEAD `b93a003af05e` plus dirty snapshot `a77bbe2d838a` and validated on the dedicated Minikube profile `laravelops-smoke`. Twenty migrations completed against isolated MySQL, both application and database Pods became Ready, the PVC bound successfully, and `/` plus `/health` returned HTTP 200 through the Service and NGINX Ingress.

This is a local platform validation, not a production deployment. The AWS overlay is design-only, and GitLab pipeline `#2952606200` for commit `a66eda8c` was rejected during configuration validation before any job ran because one cache key referenced three files. The cache is now split by package manager, but the corrected configuration has not been rerun. The latest image has not run a fresh PHPUnit suite, known vulnerability findings remain, and credential rotation is unconfirmed.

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
    GitLab[GitLab CI definition<br/>first attempt rejected before jobs;<br/>corrected config not rerun]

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
- Pinned container base images and dependency lockfiles for the legacy compatibility baseline.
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
| Main Laravel tests | 22 tests, 985 assertions on isolated SQLite | Passed in an earlier 2026-10-15 run |
| Import application tests | 17 tests, 408 assertions on isolated SQLite | Passed in an earlier 2026-10-15 run |
| Combined PHPUnit evidence | 39 tests, 1,393 assertions | Earlier run; not rerun with the latest image |
| Current Docker image | HEAD `b93a003af05e` + dirty snapshot `a77bbe2d838a` | Built successfully |
| Current Composer lock | Includes `symfony/mime` 5.4.52 and `symfony/polyfill-intl-idn` 1.38.1 | Verified inside the current image |
| Local Kubernetes database | 20/20 migrations; Laravel `SELECT 1` succeeded | Verified on isolated MySQL |
| Local Kubernetes resources | Laravel/MySQL Ready, PVC Bound, Service endpoints Ready | Verified on `laravelops-smoke` |
| HTTP smoke tests | `/` and `/health` returned 200 through Service and Ingress | Verified with the current image |
| Kustomize | Local and AWS overlays render | Static validation; AWS remains design-only |
| GitLab CI | Pipeline `#2952606200` reached GitLab configuration validation | Rejected before jobs; corrected cache configuration not rerun |
| Security findings | Composer, NPM, and Trivy findings remain | Release blocker |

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

GitLab pipeline `#2952606200` exposed a platform-specific schema limit: `cache:key:files` accepts at most two paths. The Composer and NPM caches now use separate entries, keeping every cache key within that limit. A new branch or merge request pipeline is still required to validate the corrected configuration and execute the jobs on a real Runner.

## Repository map

| Path | Purpose |
| --- | --- |
| `app/` | Main Laravel application, import application, tests, migrations, and lockfiles |
| `docker/`, `Dockerfile` | NGINX, Supervisor, entrypoint, and multi-stage image |
| `docker-compose.yml`, `scripts/local-up.sh` | Isolated local bootstrap |
| `.gitlab-ci.yml`, `scripts/ci/` | Fail-closed pipeline and policy regression checks |
| `k8s/base/` | Shared application resources |
| `k8s/overlays/local/` | Runtime-validated Minikube overlay with MySQL and NGINX Ingress |
| `k8s/overlays/aws/` | Design-only EKS/RDS/ECR/ALB integration placeholders |
| `k8s/jobs/` | Manual migration template excluded from automated sync |
| `argo/` | Argo CD Application targeting the AWS overlay |
| `terraform/` | Static AWS infrastructure design; no apply evidence |
| `observability/`, `k8s/observability/` | Monitoring configuration not runtime-validated here |
| `docs/` | Reports, runbooks, case study, evidence, and blockers |

## Limitations and release blockers

- Laravel 6, PHP 8.0, Node 16, and the Debian snapshot are legacy or unsupported components.
- Known Composer, NPM, and container findings have not been fully remediated. The last recorded Trivy result was 1,717 HIGH and 58 CRITICAL findings; it was not rerun for the latest image.
- The latest runtime image does not contain PHPUnit development dependencies, and the cached testing image has an older `composer.lock`.
- The import application's independent dependency installation remains unverified.
- No GitLab pipeline has executed the jobs successfully for the corrected configuration. Pipeline `#2952606200` stopped at configuration validation before creating jobs.
- No AWS deployment, Terraform plan/apply, Argo CD sync, production migration, or production smoke test has occurred.
- AWS secret delivery, immutable ECR image publication, RDS wiring, ALB/DNS/TLS, shared sessions, and persistent uploads are not implemented and verified end to end.
- Revocation of the previously exposed GitLab token and rotation of the old kubeconfig client credential remain unconfirmed.

See [docs/runtime-validation-backlog.md](docs/runtime-validation-backlog.md) for explicit exit criteria.

## Portfolio documentation

- [Portfolio case study](docs/portfolio-case-study.md)
- [Evidence matrix](docs/evidence-matrix.md)
- [Runtime validation backlog](docs/runtime-validation-backlog.md)
- [Admin authorization report](docs/P0-admin-authorization-report.md)
- [Local bootstrap report](docs/local-bootstrap-report.md)
- [Kubernetes and GitOps guide](k8s/README.md)

## Safety boundary

This repository records local validation and infrastructure design. It does not demonstrate production readiness. Never commit environment files, kubeconfigs, tokens, Laravel keys, database credentials, cloud credentials, or generated Kubernetes Secrets.
