# Kubernetes and GitOps layout

The manifests are split by responsibility:

- `base/` contains the namespace, application ServiceAccount, ConfigMap, Service, and single-replica Deployment.
- `overlays/local/` adds a pinned MySQL 8.0.46 StatefulSet and an nginx Ingress for `laravelops.localhost`.
- `overlays/aws/` describes the intended EKS/RDS/ECR/ALB wiring. It is deliberately **NOT DEPLOYABLE**.
- `jobs/migration-job.example.yaml` is a manual migration template and is not referenced by any Kustomization or Argo CD Application.
- `observability/` remains independent because its CRDs and controllers must already exist. Its nginx metrics resources suit the local nginx path and need an AWS-specific review before use with ALB.

Running `kubectl kustomize k8s` renders the local overlay for backwards-compatible local validation. Argo CD references `k8s/overlays/aws` directly.

## Storage and scaling contract

The Laravel Deployment intentionally runs one replica because sessions use the file driver. `storage`, `bootstrap/cache`, and `/tmp` use `emptyDir`; uploads written to the local filesystem are ephemeral and disappear when the Pod is replaced. The previous HPA and PDB are not active because horizontal scaling would be unsafe under these conditions.

Before enabling multiple replicas, implement and test a shared session backend. Before claiming upload persistence on AWS, install and test the required Laravel S3 adapter, switch the filesystem configuration deliberately, and verify IRSA access to the Terraform-managed bucket.

## Local overlay

The local overlay was validated on the dedicated Minikube profile and context `laravelops-smoke`. The test used:

1. The Minikube default StorageClass and nginx ingress add-on.
2. The MySQL image referenced by the pinned digest.
3. The Laravel 12/Alpine application image `laravelops:local-7d1c6a067cbc-dirty-539d0746c20b`, loaded locally without an application-registry pull.
4. A disposable `sami-secret` created outside Git with `APP_KEY`, `DB_USERNAME`, `DB_PASSWORD`, and `MYSQL_ROOT_PASSWORD`. `secret.example.yaml` documents names only.
5. Manual migrations after proving that the isolated MySQL schema contained zero tables.

Validation does not apply resources:

```bash
kubectl kustomize k8s/overlays/local
```

The overlay rendered successfully, both Pods became Ready, the PVC bound, Service endpoints were Ready, and `/` plus `/health` returned HTTP 200 through the Service and nginx Ingress. This is local single-node evidence only; no cloud or production deployment was authorized.

## AWS overlay and Terraform mapping

The AWS overlay contains nonfunctional placeholders by design:

| Kubernetes value | Terraform output or managed component |
| --- | --- |
| ECR repository and immutable digest | `ecr_repository_url` plus the digest from the approved image publication |
| `DB_HOST` | `rds_endpoint` |
| `DB_PORT` | `rds_port` |
| ServiceAccount IRSA annotation | `app_pod_role_arn` |
| `AWS_BUCKET` | `assets_bucket_name` |
| AWS region | `aws_region` |
| ALB ingress controller | Terraform `aws_load_balancer_controller` Helm release and its IAM role |
| Database credentials | `rds_master_user_secret_arn`, through an approved secret delivery controller that is not implemented here |

The overlay remains **NOT DEPLOYABLE** because:

- The ECR account and image digest are placeholders.
- The RDS endpoint, region, DNS name, certificate ARN, and IAM role ARN are placeholders.
- No External Secrets or Secrets Store CSI integration provisions `sami-secret`.
- Laravel still uses file sessions and therefore stays at one replica.
- Uploads still use local ephemeral storage. The Composer lock does not include the required AWS S3 Flysystem adapter, so S3 is referenced but not enabled.
- The image still has unresolved Trivy findings. Pipeline `#2952606200` was rejected during GitLab configuration validation before jobs, and the corrected cache configuration has not been rerun.

No MySQL StatefulSet or backup CronJob is included in the AWS overlay. RDS lifecycle and backups belong to the AWS infrastructure configuration.

## Migrations

Argo CD no longer has a `PreSync` migration hook. Neither overlay includes a migration Job. For a future approved release, render `jobs/migration-job.example.yaml`, replace its image with the exact digest used by the Deployment, inspect the target database variables, and apply it manually in a controlled release step. A failed, skipped, or unreviewed migration must block release promotion.

## GitOps image promotion

An approved release process should publish the image, capture its registry digest, and update `overlays/aws/kustomization.yaml` in a feature branch. The same change should replace the infrastructure placeholders with reviewed values or generated configuration from a controlled process. Merge-request checks must pass before merging to `main`. Argo CD then observes the Git commit; operators should not mutate the Application image imperatively.

Automated sync is intentionally absent from `argo/application.yaml`. Adding it is a separate decision after the AWS blockers and security gates are resolved.

## Security note

The local `kubeconfig-flat.yaml` copy is ignored and is not present in the current Git index or local referenced history. It was not used for runtime validation. Rotation of the previously embedded client credential remains unconfirmed, and remote GitLab history was not verified. The cluster owner must rotate the credential and complete any required GitLab sensitive-blob removal before production or external-cluster use.
