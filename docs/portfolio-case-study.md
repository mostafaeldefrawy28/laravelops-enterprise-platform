# Portfolio Case Study: Modernizing a Legacy Laravel CMS

## Executive snapshot

LaravelOps Enterprise Platform is a modernization case study that upgrades a Laravel 6 content management system to Laravel 12, PHP 8.3, Node 22, and an Alpine 3.23 runtime. The work also adds administrative authorization, reproducible local execution, fail-closed CI policy, and a clear boundary between verified local Kubernetes and unverified AWS architecture.

The result is a credible development and validation platform. It is not presented as production-ready.

## Business problem

The CMS combined public content routes and administrative CRUD operations in a legacy codebase. Its operational assets had accumulated without a clear trust boundary:

- administrative access needed an explicit authorization decision;
- local setup could vary between developers and needed database isolation;
- security scans existed as concepts but needed to block the required CI path;
- Kubernetes, GitOps, and Terraform files needed to describe coherent environments without implying that AWS had been deployed;
- exposed credential material required containment and owner-led rotation.

The engineering goal began with small defensive improvements. Fail-closed scans then provided evidence that the legacy framework and container could not meet the required security gate, so the framework and runtime were upgraded with compatibility tests at each boundary.

## Engineering decisions

### Reuse Laravel authentication and add explicit authorization

The existing session authentication flow was retained. A `manage-cms` gate backed by `users.is_admin` now protects administrative routes. Feature tests cover anonymous denial, authenticated non-admin denial, authorized administrator access, and rejected write operations. Public routes remain available, and public registration is not enabled.

This choice reduced security risk without introducing a second identity system into a legacy application.

### Upgrade the application and minimize the runtime

The main and import applications now resolve independently on Laravel 12.70, PHP 8.3.35, and PHPUnit 11.5. The frontend uses Node 22 with esbuild and Sass instead of the vulnerable legacy Mix/Webpack tree.

The Dockerfile pins PHP and Node image digests, builds PHP extensions and Composer dependencies in separate stages, and copies only runtime artifacts into Alpine 3.23. NGINX and PHP-FPM run as `www-data`; Composer, compilers, headers, Git, and PHPUnit remain outside the runtime image. An `apk upgrade` applies available Alpine security fixes during the build.

### Isolate local data and make setup repeatable

`scripts/local-up.sh` validates local configuration, generates ignored local-only values, builds the image, starts the explicit Compose project `laravelops-local`, verifies database identity, runs migrations against the isolated database, and checks `/health`. Named volumes are preserved.

This provides a repeatable developer workflow while guarding against an accidental external database target.

### Make CI policy fail closed

The GitLab pipeline handles branch and merge request validation. It defines validation, lint, application tests, migration tests, frontend build, runtime image build, secret checks, Composer and NPM audits, Trivy scanning, and a final required gate.

Negative policy tests check that weakening Trivy behavior or removing required security dependencies causes policy validation to fail. Publication and deployment jobs are absent. GitLab pipeline `#2952606200` was rejected because a cache key referenced three files; splitting Composer and NPM caches allowed a later pipeline to execute jobs and expose YAML and security failures. Those failures are remediated and locally validated in the current working tree, but this final state has not run on GitLab.

### Separate Kubernetes environments

Kustomize now uses:

- `base` for shared application resources;
- `overlays/local` for single-replica Laravel, local MySQL, a PVC, and NGINX Ingress;
- `overlays/aws` for design-only EKS, RDS, ECR, ALB, IAM, and S3 references.

The local workload stays at one replica because file sessions are not shared. Upload storage is ephemeral. The AWS overlay is marked `NOT_DEPLOYABLE`, and Argo CD targets that specific overlay without automated sync.

Migration Jobs are manual examples and are excluded from Kustomize and Argo CD. This prevents an automatic production database migration from being implied by the GitOps configuration.

## Verified implementation results

### Application tests

Current isolated test runs on 2026-10-16 recorded:

- main application: 22 tests and 985 assertions;
- import application: 17 tests and 408 assertions;
- combined: 39 tests and 1,393 assertions.

Both suites ran from the current multi-stage testing image. The import suite installed its own locked dependencies instead of borrowing the main application's vendor directory.

### Dependency and image scans

- Main Composer audit: 0 advisories, exit 0.
- Import Composer audit: 0 advisories, exit 0.
- Main frontend NPM audit: 0 vulnerabilities, exit 0.
- Trivy 0.76.0 against the exact current runtime image: 0 findings across all severities, exit 0.

These are local, time-bound scan results and must be reproduced by GitLab before release.
The import frontend is not part of the runtime image and still lacks a lockfile; it remains explicit backlog rather than being silently included in the clean main-frontend claim.

### Current-source image

The current dirty working tree built successfully as local runtime image `laravelops:security-remediation-runtime-alpine`. Its `/health` endpoint returned HTTP 200, all required PHP extensions loaded, and the runtime user ID was non-root. Twenty migrations then completed against disposable MySQL 8.0.46.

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

The final local Laravel 12/Alpine image was subsequently loaded as `laravelops:local-7d1c6a067cbc-dirty-539d0746c20b`. Its Pod became Ready with zero restarts, the preserved MySQL PVC remained Bound, and `migrate:status` reported all 20 migrations as `Ran` without executing them again. Both `/` and `/health` returned HTTP 200 through the Service and Ingress, while an anonymous `/panel` request redirected to `/login`.

## Tradeoffs

| Decision | Benefit | Cost or limitation |
| --- | --- | --- |
| Upgrade both Laravel applications together | Removes unsupported framework branches and resolves locked advisories | Requires compatibility changes and a full regression suite |
| Single application container | Simple compatibility deployment | NGINX and PHP-FPM lifecycle remain coupled |
| Single Kubernetes replica | Correct behavior with file sessions | No horizontal availability |
| Local MySQL StatefulSet | Repeatable isolated smoke testing | Does not validate RDS behavior |
| Manual migrations | Prevents automatic production database changes | Requires a controlled release procedure |
| Fail-closed security jobs | Prevents ignored findings from reaching a required gate | Every new advisory can block validation and requires triage |
| Design-only AWS overlay | Makes intended integration reviewable | Cannot be deployed safely yet |

## Lessons

1. A successful health endpoint is only one signal. The validation also checked database identity, migrations, endpoint routing, PVC state, and a real application route.
2. Security gates are useful only when required jobs depend on them and negative tests detect attempts to weaken them.
3. Lockfiles and image digests improve reproduction, but supported framework and runtime branches are still required to reduce real risk.
4. GitOps documentation must distinguish a renderable manifest from a deployed and operational system.
5. Evidence is stronger when every claim names its environment, command, result, and limitation.

## What this project does not claim

- No production deployment, AWS access, Terraform plan/apply, or Argo CD sync occurred.
- No GitLab pipeline has completed the final remediated working tree or reached `gate:required`.
- Local audit results do not guarantee that future advisory databases remain clean.
- Credential revocation and rotation remain owner actions and are unconfirmed.
- The AWS overlay is not deployable.

The remaining exit criteria are tracked in [runtime-validation-backlog.md](runtime-validation-backlog.md), and each portfolio claim is mapped in [evidence-matrix.md](evidence-matrix.md).
