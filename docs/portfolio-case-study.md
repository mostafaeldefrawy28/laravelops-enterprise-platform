# Portfolio Case Study: Modernizing a Legacy Laravel CMS

## Executive snapshot

LaravelOps Enterprise Platform is a modernization case study for a Laravel 6 content management system. The work focused on reducing immediate authorization risk, making local execution reproducible, enforcing CI security policy, and separating a verified local Kubernetes runtime from an unverified AWS target architecture.

The result is a credible development and validation platform. It is not presented as production-ready.

## Business problem

The CMS combined public content routes and administrative CRUD operations in a legacy codebase. Its operational assets had accumulated without a clear trust boundary:

- administrative access needed an explicit authorization decision;
- local setup could vary between developers and needed database isolation;
- security scans existed as concepts but needed to block the required CI path;
- Kubernetes, GitOps, and Terraform files needed to describe coherent environments without implying that AWS had been deployed;
- exposed credential material required containment and owner-led rotation.

The engineering goal was to make the smallest defensible improvements while preserving application behavior and avoiding an unsupported framework rewrite.

## Engineering decisions

### Reuse Laravel authentication and add explicit authorization

The existing session authentication flow was retained. A `manage-cms` gate backed by `users.is_admin` now protects administrative routes. Feature tests cover anonymous denial, authenticated non-admin denial, authorized administrator access, and rejected write operations. Public routes remain available, and public registration is not enabled.

This choice reduced security risk without introducing a second identity system into a legacy application.

### Treat the current runtime as a compatibility baseline

The container build pins Node, Composer, and PHP base images, uses lockfiles, and runs the application as `www-data`. NGINX and PHP-FPM share one compatibility image. The approach improves reproducibility but deliberately does not claim that PHP 8.0, Node 16, Laravel 6, or the Debian snapshot are supported production platforms.

Two targeted Composer packages were updated without a broad dependency update:

- `symfony/mime` 5.4.52
- `symfony/polyfill-intl-idn` 1.38.1

Known dependency and operating-system findings remain open.

### Isolate local data and make setup repeatable

`scripts/local-up.sh` validates local configuration, generates ignored local-only values, builds the image, starts the explicit Compose project `laravelops-local`, verifies database identity, runs migrations against the isolated database, and checks `/health`. Named volumes are preserved.

This provides a repeatable developer workflow while guarding against an accidental external database target.

### Make CI policy fail closed

The GitLab pipeline handles branch and merge request validation. It defines validation, lint, application tests, migration tests, frontend build, runtime image build, secret checks, Composer and NPM audits, Trivy scanning, and a final required gate.

Negative policy tests check that weakening Trivy behavior or removing required security dependencies causes policy validation to fail. Publication and deployment jobs are absent. GitLab pipeline `#2952606200` for commit `a66eda8c` was rejected during configuration validation before any job ran because a cache key referenced three files while GitLab permits two. The cache is now split into Composer and NPM entries, but the corrected configuration has not been rerun. Only repository implementation, local policy logic, and the recorded GitLab configuration rejection are claimed.

### Separate Kubernetes environments

Kustomize now uses:

- `base` for shared application resources;
- `overlays/local` for single-replica Laravel, local MySQL, a PVC, and NGINX Ingress;
- `overlays/aws` for design-only EKS, RDS, ECR, ALB, IAM, and S3 references.

The local workload stays at one replica because file sessions are not shared. Upload storage is ephemeral. The AWS overlay is marked `NOT_DEPLOYABLE`, and Argo CD targets that specific overlay without automated sync.

Migration Jobs are manual examples and are excluded from Kustomize and Argo CD. This prevents an automatic production database migration from being implied by the GitOps configuration.

## Verified implementation results

### Application tests

Earlier isolated test runs on 2026-10-15 recorded:

- main application: 22 tests and 985 assertions;
- import application: 17 tests and 408 assertions;
- combined: 39 tests and 1,393 assertions.

These tests were not rerun against the latest runtime image. That image excludes development dependencies, and the available cached testing image uses an older `composer.lock`.

### Current-source image

The latest local image was built from Git HEAD `b93a003af05e` plus dirty snapshot `a77bbe2d838a`:

```text
laravelops:local-b93a003af05e-dirty-a77bbe2d838a
```

The image contains the current `composer.lock`, the two targeted Symfony versions, and the matching `package-lock.json`.

### Isolated Kubernetes runtime

Validation used only:

- Minikube profile and context: `laravelops-smoke`;
- isolated kubeconfig: `/tmp/laravelops-smoke/kubeconfig`;
- namespace: `sami-website`;
- local MySQL through the in-cluster `sami-mysql` Service.

Before migration, the database contained zero tables. The migration sources were reviewed for destructive or external behavior in `up()`, and their content matched the image. All 20 migrations completed with exit status 0.

After the rollout:

- Laravel and MySQL Pods were Ready with zero restarts;
- the 2 Gi MySQL PVC was Bound;
- Service endpoint slices were Ready;
- MySQL health and a Laravel `SELECT 1` succeeded;
- `/health` and `/` returned HTTP 200 through both the Service and NGINX Ingress;
- no Kubernetes migration Job was present.

This validates local application routing and database connectivity. It does not validate production load, high availability, disaster recovery, or AWS integrations.

## Tradeoffs

| Decision | Benefit | Cost or limitation |
| --- | --- | --- |
| Keep Laravel 6 during the P0 work | Reduced functional change and security regression risk | Unsupported framework and runtime remain |
| Single application container | Simple compatibility deployment | NGINX and PHP-FPM lifecycle remain coupled |
| Single Kubernetes replica | Correct behavior with file sessions | No horizontal availability |
| Local MySQL StatefulSet | Repeatable isolated smoke testing | Does not validate RDS behavior |
| Manual migrations | Prevents automatic production database changes | Requires a controlled release procedure |
| Fail-closed security jobs | Prevents ignored findings from reaching a required gate | Current findings keep the pipeline red until remediated |
| Design-only AWS overlay | Makes intended integration reviewable | Cannot be deployed safely yet |

## Lessons

1. A successful health endpoint is only one signal. The validation also checked database identity, migrations, endpoint routing, PVC state, and a real application route.
2. Security gates are useful only when required jobs depend on them and negative tests detect attempts to weaken them.
3. Legacy modernization benefits from explicit compatibility boundaries. Pinning old software improves reproduction but does not make it supported or secure.
4. GitOps documentation must distinguish a renderable manifest from a deployed and operational system.
5. Evidence is stronger when every claim names its environment, command, result, and limitation.

## What this project does not claim

- No production deployment, AWS access, Terraform plan/apply, or Argo CD sync occurred.
- Pipeline `#2952606200` was rejected during GitLab configuration validation before jobs; the corrected cache configuration has not been rerun.
- Known Composer, NPM, and Trivy findings are not fixed or suppressed.
- The latest image has not passed a fresh PHPUnit run.
- Credential revocation and rotation remain owner actions and are unconfirmed.
- The AWS overlay is not deployable.

The remaining exit criteria are tracked in [runtime-validation-backlog.md](runtime-validation-backlog.md), and each portfolio claim is mapped in [evidence-matrix.md](evidence-matrix.md).
