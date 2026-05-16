# Sami Website DevOps Setup

Laravel 6 application packaged with Docker, Docker Compose, GitLab CI/CD, Kubernetes, and Argo CD manifests.

## Project Layout

- `app/` - Laravel application source.
- `Dockerfile` - Production image with PHP-FPM, Nginx, Composer dependencies, and Supervisor. The container runs as `www-data` and listens on port `8080`.
- `docker-compose.yml` - Local app + MySQL stack.
- `docker/` - Nginx, Supervisor, and container entrypoint files.
- `.gitlab-ci.yml` - GitLab pipeline that builds, tests, pushes, and deploys the image.
- `k8s/` - Kustomize Kubernetes manifests.
- `argo/application.yaml` - Argo CD Application manifest.
- `kaiangro_sami.sql` - Local MySQL seed dump for Docker Compose.

## Run Locally

Create a local environment file first:

```bash
cp .env.example .env
```

Set these values in `.env` before starting Compose:

- `APP_KEY`
- `DB_PASSWORD`
- `MYSQL_ROOT_PASSWORD`

```bash
docker compose up --build
```

Open:

```text
http://localhost:8081
```

The MySQL container creates the `kaiangro_sami` database and imports `kaiangro_sami.sql` on first startup. To re-import from scratch:

```bash
docker compose down -v
docker compose up --build
```

Apply any migrations that are newer than the SQL dump:

```bash
docker compose exec app php artisan migrate --force
```

## GitLab CI/CD

The pipeline does three things:

1. Lints YAML, Docker Compose, and Kubernetes Kustomize manifests.
2. Builds the Docker image.
3. Pushes `$CI_REGISTRY_IMAGE:$CI_COMMIT_SHORT_SHA` and `latest`.
4. Runs PHPUnit and a `/health` smoke test from the built image.
5. Deploys manually to Kubernetes or Argo CD from the default branch.

Optional GitLab variables for tests:

- `CI_APP_KEY` - masked Laravel app key for CI test containers.

Required GitLab variables for direct Kubernetes deploy:

- `DEPLOY_KUBERNETES_ENABLED=true` to show the manual direct Kubernetes deploy job.
- `KUBECONFIG` as a file variable, `KUBECONFIG_B64` as a masked text variable, or `KUBE_CONTEXT` for a GitLab Kubernetes agent context.
- A pre-created `sami-secret` in the `sami-website` namespace.

The deploy job creates or updates the `gitlab-registry` image pull secret from GitLab's built-in registry variables before applying the manifests.
It also recreates and waits for the `sami-laravel-migrate` Kubernetes Job so database migrations run before the rollout is considered successful.

The `deploy:kubernetes` job has the `local-kube` runner tag and is hidden until `DEPLOY_KUBERNETES_ENABLED=true` and one of `KUBECONFIG`, `KUBECONFIG_B64`, or `KUBE_CONTEXT` exists.

GitLab SaaS shared runners cannot reach a minikube cluster running on your laptop. For minikube deploys, use a self-hosted GitLab runner on the same machine or network as minikube. For production, use a real cluster with an API endpoint reachable from GitLab, a GitLab Kubernetes agent context, or Argo CD.

If you use a local minikube kubeconfig, flatten it before adding it to GitLab so it contains certificate data instead of paths to files on your laptop:

```bash
kubectl config view --minify --flatten --raw > kubeconfig-flat.yaml
```

Then add it in GitLab:

1. Go to `Settings > CI/CD > Variables`.
2. Add a variable named `KUBECONFIG`.
3. Set the type to `File`.
4. Paste the full contents of `kubeconfig-flat.yaml`.
5. Mark it `Protected` if you only deploy from protected branches, and mark it `Masked` only if GitLab accepts the value.

Alternatively, store the same file as base64:

```bash
base64 -w 0 kubeconfig-flat.yaml
```

Add the output as a masked text variable named `KUBECONFIG_B64`.

Required GitLab variables for Argo CD deploy:

- `ARGOCD_SERVER`
- `ARGOCD_USERNAME`
- `ARGOCD_PASSWORD`

The `deploy:argocd` job is hidden until all three Argo CD variables exist.

## Kubernetes

Before production, update these values:

- `k8s/configmap.yaml`: set the real `APP_URL`.
- `k8s/ingress.yaml`: set the production host, ingress class, and cert-manager issuer.
- `argo/application.yaml`: verify `repoURL` and `targetRevision`.

Do not commit real Kubernetes secrets. Use External Secrets, Sealed Secrets, or create the secret outside Git:

```bash
kubectl create namespace sami-website --dry-run=client -o yaml | kubectl apply -f -
kubectl -n sami-website create secret generic sami-secret \
  --from-literal=APP_KEY='base64:replace-with-production-laravel-key' \
  --from-literal=DB_USERNAME='laravel' \
  --from-literal=DB_PASSWORD='replace-with-production-db-password' \
  --from-literal=MYSQL_ROOT_PASSWORD='replace-with-production-root-password'
```

Deploy with:

```bash
kubectl apply -k k8s
```

The Kustomize deployment includes:

- non-root Laravel app pods with token automount disabled and dropped Linux capabilities;
- a migration Job for `php artisan migrate --force`;
- a TLS Ingress for `samijarallah.com`;
- an HPA and PodDisruptionBudget for safer operations.

Then update the image:

```bash
kubectl -n sami-website set image deployment/sami-laravel-app app=registry.gitlab.com/defo14/sami-website:latest
```

## Argo CD

Apply the Argo CD application after confirming the repository URL:

```bash
kubectl apply -f argo/application.yaml
```

Argo CD will sync the manifests from `k8s/`.

## Notes

- Do not commit real `.env` files or production secrets.
- Docker Compose imports the SQL dump automatically. Kubernetes uses a persistent MySQL volume; import existing data using a controlled database backup/restore process.
- If the app shows a Laravel key error, generate a production key and update `APP_KEY` in your secret:

```bash
php artisan key:generate --show
```
