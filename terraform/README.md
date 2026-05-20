# Terraform Infrastructure

This directory defines AWS infrastructure for the Laravel container project in this repository.

## Assumptions

- Provider: AWS.
- Region: `me-central-1` by default.
- Environment: `dev`.
- Project name: `laravelops-enterprise-platform`.
- Compute: Amazon EKS, because the repository already contains Kubernetes, Kustomize, and Argo CD manifests.
- Database: Amazon RDS for MySQL instead of running MySQL inside Kubernetes.
- Registry: Amazon ECR for the Docker image built from the repository `Dockerfile`.
- Storage: Private S3 bucket for Laravel assets/uploads when the app is configured to use S3.
- Load balancing: AWS Load Balancer Controller is installed into EKS with Helm. Your Kubernetes Ingress creates the actual ALB.

## What Gets Created

- VPC with public and private subnets across two availability zones.
- Internet Gateway and one NAT Gateway for private subnet egress.
- EKS cluster, managed node group, managed add-ons, and OIDC provider.
- IAM roles for EKS, nodes, AWS Load Balancer Controller, and the Laravel ServiceAccount.
- ECR repository with image scanning and a lifecycle policy.
- RDS MySQL instance in private subnets with generated master password stored in AWS Secrets Manager.
- Private encrypted S3 bucket with versioning and public access blocked.

## Prerequisites

- Terraform `>= 1.10`.
- AWS CLI configured with credentials that can create VPC, EKS, IAM, ECR, RDS, S3, CloudWatch, and Secrets Manager resources.
- `kubectl` for applying the existing `k8s/` manifests after infrastructure is ready.
- A pre-created S3 bucket for Terraform remote state.
- A built and pushed Docker image in the ECR repository created by this stack.

For local testing with LocalStack:

- Docker and Docker Compose.
- Terraform locally, or the `hashicorp/terraform:1.10` Docker image.
- AWS CLI is optional, but useful for checking LocalStack resources.

LocalStack mode is a smoke-test mode. With `LOCALSTACK_AUTH_TOKEN`, it creates the S3 bucket used by the Laravel local stack and the ECR repository used for image workflows. It disables VPC, EKS, the Helm Load Balancer Controller, and RDS by default because your local Compose stack already runs MySQL and LocalStack is not a real Kubernetes cluster.

## LocalStack Mode

Start LocalStack from the repository root. Pass the token from your shell; do not commit it:

```bash
LOCALSTACK_AUTH_TOKEN='replace-with-your-localstack-token' \
APP_KEY='base64:MTIzNDU2Nzg5MDEyMzQ1Njc4OTAxMjM0NTY3ODkwMTI=' \
DB_PASSWORD='localstack_db_password' \
MYSQL_ROOT_PASSWORD='localstack_root_password' \
docker compose -f docker-compose.yml -f docker-compose.localstack.yml up -d localstack

curl -fsS https://localhost.localstack.cloud:4566/_localstack/health
```

Terraform uses `https://localhost.localstack.cloud:4566` in `localstack.tfvars.example`. The same LocalStack instance is also reachable as `http://localhost:4566` from your host.

Run Terraform against LocalStack with local state:

```bash
cd terraform
cp localstack.tfvars.example localstack.tfvars
terraform init -backend=false
terraform fmt -recursive
terraform validate
terraform plan -var-file=localstack.tfvars -out=localstack.tfplan
terraform apply localstack.tfplan
```

If Terraform is not installed on your machine, run it through Docker from the repository root:

```bash
docker run --rm --network host \
  --user "$(id -u):$(id -g)" \
  -v "$PWD/terraform:/workspace:Z" \
  -w /workspace \
  hashicorp/terraform:1.10 init -backend=false

docker run --rm --network host \
  --user "$(id -u):$(id -g)" \
  -v "$PWD/terraform:/workspace:Z" \
  -w /workspace \
  hashicorp/terraform:1.10 plan -var-file=localstack.tfvars -out=localstack.tfplan

docker run --rm --network host \
  --user "$(id -u):$(id -g)" \
  -v "$PWD/terraform:/workspace:Z" \
  -w /workspace \
  hashicorp/terraform:1.10 apply localstack.tfplan
```

Check the created LocalStack resources:

```bash
AWS_ACCESS_KEY_ID=test AWS_SECRET_ACCESS_KEY=test AWS_DEFAULT_REGION=us-east-1 \
  aws --endpoint-url=https://localhost.localstack.cloud:4566 s3 ls

AWS_ACCESS_KEY_ID=test AWS_SECRET_ACCESS_KEY=test AWS_DEFAULT_REGION=us-east-1 \
  aws --endpoint-url=https://localhost.localstack.cloud:4566 ecr describe-repositories
```

`localstack.tfvars.example` disables VPC/EKS/RDS and the advanced S3 management controls so the local run stays focused on what the local app can use.

Destroy the local Terraform resources:

```bash
terraform destroy -var-file=localstack.tfvars
```

LocalStack state is stored in the `localstack_data` Docker volume. Remove it only when you want a clean local AWS emulator:

```bash
docker compose -f docker-compose.yml -f docker-compose.localstack.yml down -v
```

## Link Laravel Compose To LocalStack

Apply the LocalStack Terraform stack first so the S3 bucket exists. Then start the app and database with the LocalStack overlay:

```bash
cd ..
cp .env.example .env
```

Set the normal Laravel local secrets in `.env`:

- `APP_KEY`
- `DB_PASSWORD`
- `MYSQL_ROOT_PASSWORD`

Then run:

```bash
AWS_DEFAULT_REGION=us-east-1 \
AWS_BUCKET=laravelops-enterprise-platform-dev-assets \
AWS_ENDPOINT=http://localstack:4566 \
AWS_USE_PATH_STYLE_ENDPOINT=true \
docker compose -f docker-compose.yml -f docker-compose.localstack.yml up --build
```

Inside the app container, `AWS_ENDPOINT` must use `http://localstack:4566` because containers reach LocalStack by service name. From your host, AWS CLI commands should use `http://localhost:4566`.

If Laravel has cached config, clear it:

```bash
docker compose exec app php artisan config:clear
```

## Remote State Backend

The default local workflow uses Terraform local state so LocalStack runs do not need a real S3 backend.

For real AWS, enable the partial S3 backend by copying the example:

```bash
cp backend.s3.tf.example backend.tf
```

Create a backend config from the example:

```bash
cp backend.hcl.example backend.hcl
```

Edit `backend.hcl` and set a globally unique S3 bucket name. The S3 backend uses native lock files:

```hcl
use_lockfile = true
```

Bootstrap example:

```bash
aws s3api create-bucket \
  --bucket replace-with-unique-terraform-state-bucket \
  --region me-central-1 \
  --create-bucket-configuration LocationConstraint=me-central-1

aws s3api put-bucket-versioning \
  --bucket replace-with-unique-terraform-state-bucket \
  --versioning-configuration Status=Enabled

aws s3api put-public-access-block \
  --bucket replace-with-unique-terraform-state-bucket \
  --public-access-block-configuration BlockPublicAcls=true,IgnorePublicAcls=true,BlockPublicPolicy=true,RestrictPublicBuckets=true
```

HashiCorp documents S3 backend locking with `use_lockfile` here:
https://developer.hashicorp.com/terraform/language/backend/s3

## Usage

Use this section for real AWS. For local testing, use the LocalStack section above.

```bash
cd terraform
cp terraform.tfvars.example terraform.tfvars
```

Review `terraform.tfvars`, especially:

- `aws_region`
- `project_name`
- `environment`
- `use_localstack`
- `localstack_endpoint`
- `enable_eks`
- `enable_rds`
- `eks_public_access_cidrs`
- `db_instance_class`
- `db_deletion_protection`
- `assets_bucket_name`
- `aws_load_balancer_controller_policy_version`

Initialize:

```bash
terraform init -backend-config=backend.hcl
```

Format and validate:

```bash
terraform fmt -recursive
terraform validate
```

Plan:

```bash
terraform plan -out=tfplan
```

Apply:

```bash
terraform apply tfplan
```

Destroy dev infrastructure:

```bash
terraform destroy
```

## After Apply

Configure kubectl:

```bash
terraform output -raw eks_update_kubeconfig_command
```

Run the printed command, then push the application image:

```bash
aws ecr get-login-password --region me-central-1 \
  | docker login --username AWS --password-stdin "$(terraform output -raw ecr_repository_url | cut -d/ -f1)"

docker build -t "$(terraform output -raw ecr_repository_url):dev" ..
docker push "$(terraform output -raw ecr_repository_url):dev"
```

Create the Kubernetes runtime secret outside Git:

```bash
aws secretsmanager get-secret-value \
  --secret-id "$(terraform output -raw rds_master_user_secret_arn)" \
  --query SecretString \
  --output text
```

Use that generated password with your Laravel `APP_KEY`:

```bash
kubectl create namespace sami-website --dry-run=client -o yaml | kubectl apply -f -
kubectl -n sami-website create secret generic sami-secret \
  --from-literal=APP_KEY='base64:replace-with-real-laravel-key' \
  --from-literal=DB_USERNAME='laravel' \
  --from-literal=DB_PASSWORD='replace-with-rds-generated-password' \
  --from-literal=MYSQL_ROOT_PASSWORD='not-used-with-rds-but-kept-for-existing-manifests'
```

For RDS, set `DB_HOST` in your Kubernetes config to:

```bash
terraform output -raw rds_endpoint
```

If you want Laravel to use S3 without static AWS keys, annotate the application ServiceAccount with the IAM role output:

```bash
kubectl -n sami-website annotate serviceaccount sami-laravel-app \
  eks.amazonaws.com/role-arn="$(terraform output -raw app_pod_role_arn)" \
  --overwrite
```

Then configure Laravel environment values:

- `FILESYSTEM_CLOUD=s3`
- `AWS_DEFAULT_REGION=me-central-1`
- `AWS_BUCKET=$(terraform output -raw assets_bucket_name)`

## Kubernetes Notes

The existing `k8s/` manifests are close to usable, but for this AWS/RDS stack you should update or overlay:

- `k8s/configmap.yaml`: set `DB_HOST` to the RDS endpoint.
- `k8s/configmap.yaml`: set `APP_URL` to the real dev URL.
- `k8s/ingress.yaml`: use AWS Load Balancer Controller annotations, host, and ACM certificate ARN if using HTTPS.
- `k8s/kustomization.yaml`: set the image to the ECR image URL.

Example Ingress annotations for an internet-facing ALB:

```yaml
alb.ingress.kubernetes.io/scheme: internet-facing
alb.ingress.kubernetes.io/target-type: ip
alb.ingress.kubernetes.io/listen-ports: '[{"HTTP":80}]'
```

## CI/CD

This repo uses GitLab CI. `gitlab-ci.example.yml` contains Terraform jobs for:

- `terraform fmt -check -recursive`
- `terraform init -backend=false && terraform validate`
- `terraform plan`

It does not run `terraform apply` automatically. Add it to the main `.gitlab-ci.yml` or include it from your pipeline after setting AWS credentials and `TF_BACKEND_BUCKET` as protected CI/CD variables.

## Security Notes

- Do not commit `.env`, real `.tfvars`, `backend.hcl`, Terraform plans, or Kubernetes secrets.
- RDS password is generated by AWS and stored in Secrets Manager.
- Restrict `eks_public_access_cidrs` to trusted office/VPN IPs before using this outside a sandbox.
- Keep `.terraform.lock.hcl` tracked after the first successful `terraform init` so provider versions are reproducible.
- Prefer IRSA or EKS Pod Identity over long-lived AWS access keys for the Laravel app.

## Cost Notes

This is dev-sized but not free:

- EKS has an hourly control plane cost.
- NAT Gateway has a fixed hourly plus data cost.
- RDS, EKS nodes, EBS volumes, ALB, and CloudWatch logs also cost money.

For cheaper short-lived dev environments, reduce node sizes/counts, set `eks_node_capacity_type = "SPOT"`, shorten log retention, and destroy the stack when not in use.
