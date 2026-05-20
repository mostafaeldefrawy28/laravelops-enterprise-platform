# LaravelOps Enterprise Platform

## Overview

LaravelOps Enterprise Platform is a DevOps-ready Laravel 6 application package for the Sami Website. The repository contains the Laravel application, a production Docker image, local Docker Compose environments, Kubernetes/Kustomize manifests, GitLab CI/CD automation, Argo CD deployment configuration, AWS Terraform infrastructure, and observability/operations documentation.

The project is designed to support local development, container image builds, CI validation, Kubernetes deployments, GitOps sync through Argo CD, AWS infrastructure provisioning, monitoring, alerting, logging, and MySQL backup/restore workflows.

## Architecture

The application runs as a Laravel/PHP-FPM workload behind Nginx inside a single container image. For local development, Docker Compose runs the application with MySQL 8 and can optionally add LocalStack for S3/ECR-oriented smoke tests. For Kubernetes, Kustomize deploys the Laravel app, a MySQL StatefulSet, migration Job, Ingress, HPA, PDB, ServiceAccount, and optional backup CronJob. Terraform provisions AWS infrastructure intended for a production-style EKS deployment.

```text
Developer / CI
    |
    | build, test, push image
    v
GitLab Container Registry / Amazon ECR
    |
    | image reference
    v
Kubernetes / EKS
    |
    +-- Ingress + TLS
    |      |
    |      v
    |   Service: sami-laravel-app
    |      |
    |      v
    |   Deployment: Laravel + Nginx + PHP-FPM
    |
    +-- Job: php artisan migrate --force
    |
    +-- MySQL
    |      +-- Local/Kubernetes StatefulSet in repo manifests
    |      +-- RDS MySQL when using Terraform AWS infrastructure
    |
    +-- Observability namespace
           +-- Prometheus / Grafana / Alertmanager
           +-- Loki / Promtail
           +-- Blackbox exporter
           +-- MySQL exporter
```

### Deployment Flow

```text
commit
  -> GitLab CI validate/lint/test
  -> Docker image build
  -> image tests and smoke check against /health
  -> image push
  -> manual deploy with Docker Compose, Kubernetes, or Argo CD
```

## Tech Stack

- PHP 8.0 runtime image
- Laravel 6
- Composer
- Node.js/NPM and Laravel Mix
- Nginx
- PHP-FPM
- Supervisor
- MySQL 8.0
- Docker
- Docker Compose
- Kubernetes
- Kustomize
- Helm
- Argo CD
- GitLab CI/CD
- Terraform
- AWS: VPC, EKS, ECR, RDS MySQL, S3, IAM, CloudWatch, Secrets Manager
- LocalStack for local AWS-compatible smoke testing
- Prometheus, Grafana, Alertmanager, kube-state-metrics, node-exporter
- Loki and Promtail
- Blackbox exporter
- MySQL exporter
- Nginx Ingress metrics
- hadolint, yamllint, kubeconform, shellcheck, Trivy

## Repository Structure

```text
.
├── app/                         Laravel application source code
├── argo/                        Argo CD Application manifest
├── docker/                      Container entrypoint, Nginx, and Supervisor config
├── docs/                        Operational docs, runbooks, alerts, backup/restore
├── k8s/                         Kubernetes Kustomize deployment manifests
├── k8s/observability/           Prometheus rules, probes, dashboards, ServiceMonitors
├── observability/               Helm values for monitoring and logging components
├── scripts/                     Operational helper scripts
├── terraform/                   AWS infrastructure as code
├── docker-compose.yml           Local Laravel + MySQL stack
├── docker-compose.localstack.yml LocalStack Compose overlay
├── Dockerfile                   Production application image
├── .gitlab-ci.yml               CI/CD pipeline
├── .env.example                 Root Compose environment example
├── k8s-deployment.yaml          Compatibility note pointing to k8s/
├── kaiangro_sami.sql            MySQL seed dump for local Compose initialization
└── README.md
```

## Application Components

- Public website routes for home, blogs, content views, portfolio, news, albums, visits, and contact submission.
- Admin panel routes for blogs, content, videos, troweqa, albums, photos, Instagram posts, Twitter posts, social settings, and contact messages.
- `/health` endpoint used by Docker, Kubernetes, GitLab CI, and Blackbox exporter health checks.
- MySQL schema migrations under `app/database/migrations/`.
- Seed SQL dump at `kaiangro_sami.sql` for local bootstrap.

## Prerequisites

For local development:

- Docker and Docker Compose
- A valid Laravel `APP_KEY`

For application development outside Docker:

- PHP compatible with the Laravel requirements in `app/composer.json`
- Composer
- Node.js/NPM
- MySQL

For Kubernetes deployment:

- `kubectl`
- Kubernetes cluster with an ingress controller
- Optional: cert-manager for the configured TLS issuer
- Optional: Helm for observability components

For AWS infrastructure:

- Terraform `>= 1.10.0`
- AWS CLI credentials with permissions for VPC, EKS, ECR, RDS, S3, IAM, CloudWatch, Secrets Manager, and related resources
- Remote state S3 bucket for real AWS usage

## Local Development

Create a root environment file:

```bash
cp .env.example .env
```

Set at least these values in `.env`:

```text
APP_KEY=TODO
DB_PASSWORD=TODO
MYSQL_ROOT_PASSWORD=TODO
```

Start the local stack:

```bash
docker compose up --build
```

Open the application:

```text
http://localhost:8081
```

The MySQL container creates the `kaiangro_sami` database and imports `kaiangro_sami.sql` on first startup. To reset the local database and re-import the dump:

```bash
docker compose down -v
docker compose up --build
```

Run migrations after the stack is healthy:

```bash
docker compose exec app php artisan migrate --force
```

Check the health endpoint:

```bash
curl -fsS http://localhost:8081/health
```

## LocalStack Mode

Use `docker-compose.localstack.yml` when you need a local AWS-compatible S3/ECR smoke-test environment.

```bash
LOCALSTACK_AUTH_TOKEN='TODO' \
APP_KEY='TODO' \
DB_PASSWORD='TODO' \
MYSQL_ROOT_PASSWORD='TODO' \
docker compose -f docker-compose.yml -f docker-compose.localstack.yml up -d localstack
```

Then follow the LocalStack workflow in `terraform/README.md` to create local emulated resources and connect Laravel to the LocalStack S3 endpoint.

## Docker Image

The production image is built from `php:8.0-fpm` and includes:

- Composer dependencies installed from `app/composer.json` and `app/composer.lock`
- Laravel application source
- Nginx listening on port `8080`
- PHP-FPM
- Supervisor process management
- Non-root runtime user `www-data`
- `/health` Docker health check

Build locally:

```bash
docker build -t sami-laravel-app:local .
```

Use Docker Compose for a complete local runtime with MySQL. The standalone image expects the same Laravel runtime environment values supplied by Compose, Kubernetes, or CI/CD.

## Kubernetes Deployment

Kubernetes manifests live in `k8s/` and are deployed with Kustomize:

```bash
kubectl apply -k k8s
```

The Kustomize bundle includes:

- Namespace: `sami-website`
- ServiceAccount: `sami-laravel-app`
- ConfigMap: `sami-config`
- Secret example: `k8s/secret.example.yaml`
- Laravel Deployment and Service
- MySQL StatefulSet and Service
- Migration Job running `php artisan migrate --force`
- TLS Ingress for `samijarallah.com`
- HorizontalPodAutoscaler
- PodDisruptionBudget
- Suspended MySQL backup CronJob

Before deploying to a real cluster, update:

- `k8s/configmap.yaml`: `APP_URL`, database values, backup values as needed
- `k8s/ingress.yaml`: host, ingress class, and cert-manager issuer
- `k8s/kustomization.yaml`: image tag or image replacement strategy
- `argo/application.yaml`: repository URL and target revision if using Argo CD

Create runtime secrets outside Git:

```bash
kubectl create namespace sami-website --dry-run=client -o yaml | kubectl apply -f -

kubectl -n sami-website create secret generic sami-secret \
  --from-literal=APP_KEY='TODO' \
  --from-literal=DB_USERNAME='laravel' \
  --from-literal=DB_PASSWORD='TODO' \
  --from-literal=MYSQL_ROOT_PASSWORD='TODO'
```

Update the deployed image:

```bash
kubectl -n sami-website set image deployment/sami-laravel-app app=TODO_IMAGE
```

Check rollout status:

```bash
kubectl -n sami-website rollout status deployment/sami-laravel-app
kubectl -n sami-website get pods,svc,ingress
```

## Argo CD

The Argo CD application is defined in `argo/application.yaml` and syncs the `k8s/` path into the `sami-website` namespace.

Review these values before applying:

```text
repoURL: TODO if this repository is not https://gitlab.com/defo14/sami-website.git
targetRevision: TODO if the deployment branch is not main
```

Apply the application:

```bash
kubectl apply -f argo/application.yaml
```

The GitLab pipeline can also update the Argo CD application image and trigger a sync when the required Argo CD variables are configured.

## Terraform Infrastructure

Terraform configuration in `terraform/` provisions AWS infrastructure for running this application on EKS.

Main resources:

- VPC with public and private subnets across multiple Availability Zones
- Internet Gateway and optional NAT Gateway
- EKS cluster, managed node group, managed add-ons, and OIDC provider
- IAM roles for EKS, nodes, AWS Load Balancer Controller, and the Laravel service account
- ECR repository with image scanning and lifecycle policy
- RDS MySQL instance in private subnets with generated credentials stored in AWS Secrets Manager
- Private encrypted S3 bucket for Laravel assets/uploads
- Helm release for AWS Load Balancer Controller

Basic real AWS workflow:

```bash
cd terraform
cp terraform.tfvars.example terraform.tfvars
cp backend.s3.tf.example backend.tf
cp backend.hcl.example backend.hcl
```

Edit `terraform.tfvars` and `backend.hcl`, then run:

```bash
terraform init -backend-config=backend.hcl
terraform fmt -recursive
terraform validate
terraform plan -out=tfplan
terraform apply tfplan
```

See `terraform/README.md` for complete AWS, remote state, LocalStack, image push, and post-apply instructions.

## CI/CD

GitLab CI/CD is defined in `.gitlab-ci.yml`.

Pipeline stages:

- `validate`: environment examples, Composer metadata, Dockerfile lint
- `lint`: YAML, PHP syntax, shell scripts, Docker Compose render, Kubernetes Kustomize render, Helm values, kubeconform schema validation
- `test`: PHPUnit, MySQL migrations, seeded database migration test, frontend production build
- `build`: Docker image build and push
- `image-test`: PHPUnit and `/health` smoke test against the built image
- `security`: secret pattern checks, Composer audit, NPM audit, Trivy container scan
- `package`: image metadata artifact
- `deploy`: manual Docker Compose, Kubernetes, or Argo CD deployment
- `notify`: optional webhook notification

Important CI variables:

```text
CI_APP_KEY                         Optional app key for image tests
LOCAL_COMPOSE_APP_KEY              Required for deploy:local-compose
LOCAL_COMPOSE_DB_PASSWORD          Required for deploy:local-compose
LOCAL_COMPOSE_MYSQL_ROOT_PASSWORD  Required for deploy:local-compose
DEPLOY_KUBERNETES_ENABLED=true     Enables manual Kubernetes deploy job
KUBECONFIG or KUBECONFIG_B64        Kubernetes credentials for direct deploy
KUBE_CONTEXT                       Optional GitLab Kubernetes agent context
ARGOCD_SERVER                      Required for deploy:argocd
ARGOCD_USERNAME                    Required for deploy:argocd
ARGOCD_PASSWORD                    Required for deploy:argocd
CI_NOTIFY_WEBHOOK_URL              Optional success/failure notification webhook
```

The direct Kubernetes deploy job expects a pre-created `sami-secret` in the `sami-website` namespace and creates/updates the GitLab registry image pull secret during deployment.

## Observability

Observability assets are split between Helm values in `observability/` and app-specific Kubernetes resources in `k8s/observability/`.

Included components:

- Prometheus, Grafana, Alertmanager
- kube-state-metrics and node-exporter
- Loki and Promtail
- Blackbox exporter probes for `/health`
- MySQL exporter
- Nginx ingress ServiceMonitor
- Grafana Loki dashboard ConfigMap
- Prometheus alert rules for availability, TLS expiry, 5xx rate, latency, pod restarts, CPU, memory, MySQL, and storage/PVC health

Recommended install:

```bash
GRAFANA_ADMIN_PASSWORD='TODO' \
MYSQL_EXPORTER_PASSWORD='TODO' \
sh scripts/deploy-observability.sh
```

Read the detailed docs:

- `docs/observability.md`
- `docs/alerts.md`
- `docs/runbooks.md`

## Backup And Restore

The MySQL backup CronJob is defined in `k8s/mysql-backup.yaml` and is intentionally created with `suspend: true` until an S3-compatible destination is configured.

Configure these values in `k8s/configmap.yaml`:

```text
BACKUP_S3_BUCKET=TODO
BACKUP_S3_PREFIX=mysql/sami-website
BACKUP_S3_ENDPOINT=TODO optional
BACKUP_RETENTION_DAYS=14
```

Create backup credentials outside Git:

```bash
kubectl -n sami-website create secret generic sami-backup-s3 \
  --from-literal=AWS_ACCESS_KEY_ID='TODO' \
  --from-literal=AWS_SECRET_ACCESS_KEY='TODO' \
  --from-literal=AWS_DEFAULT_REGION='TODO'
```

Enable the CronJob:

```bash
kubectl -n sami-website patch cronjob sami-mysql-backup -p '{"spec":{"suspend":false}}'
```

See `docs/backup-restore.md` for manual backup, restore, and restore-test procedures.

## Security Notes

- Do not commit `.env` files, kubeconfigs, database passwords, Laravel keys, cloud credentials, or webhook URLs.
- Use Kubernetes Secrets, External Secrets, Sealed Secrets, or your platform secret manager for runtime secrets.
- The Laravel container runs as `www-data` and listens on port `8080`.
- Kubernetes app pods run as non-root, disable service account token automount, use `RuntimeDefault` seccomp, and drop Linux capabilities.
- The GitLab pipeline includes secret scanning logic and security scans, but these checks do not replace formal security review.
- Restrict `eks_public_access_cidrs` before using the Terraform EKS configuration in a real environment.

## Common Commands

Render Kubernetes manifests:

```bash
kubectl kustomize k8s
```

Render observability manifests:

```bash
kubectl kustomize k8s/observability
```

Run Laravel tests locally in the app directory:

```bash
cd app
composer install
vendor/bin/phpunit
```

Build frontend assets:

```bash
cd app
npm install --legacy-peer-deps
npm run production
```

Follow application logs in Kubernetes:

```bash
kubectl -n sami-website logs deploy/sami-laravel-app -f
```

Run the migration Job again:

```bash
kubectl -n sami-website delete job sami-laravel-migrate --ignore-not-found
kubectl apply -k k8s
```

## Troubleshooting

Start with the runbooks:

```text
docs/runbooks.md
docs/observability.md
docs/alerts.md
docs/backup-restore.md
```

Useful first checks:

```bash
kubectl -n sami-website get pods,svc,ingress
kubectl -n sami-website describe deploy sami-laravel-app
kubectl -n sami-website logs deploy/sami-laravel-app --tail=200
kubectl -n sami-website rollout status deploy/sami-laravel-app
```

If the app reports a missing Laravel key, generate one and update the runtime secret:

```bash
php artisan key:generate --show
```

## TODO

- TODO: Confirm the production Git repository URL in `argo/application.yaml`.
- TODO: Confirm the production image registry strategy: GitLab Container Registry, ECR, or both.
- TODO: Confirm whether production Kubernetes should use in-cluster MySQL StatefulSet or Terraform-managed RDS MySQL.
- TODO: Confirm production domain, TLS issuer, and ingress controller settings before go-live.
- TODO: Configure real Alertmanager receivers for Slack, email, webhook, or another incident channel.
