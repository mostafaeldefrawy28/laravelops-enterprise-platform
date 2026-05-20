variable "aws_region" {
  description = "AWS region for all resources."
  type        = string
  default     = "me-central-1"
}

variable "project_name" {
  description = "Project name used in resource names and tags."
  type        = string
  default     = "laravelops-enterprise-platform"
}

variable "environment" {
  description = "Deployment environment name."
  type        = string
  default     = "dev"

  validation {
    condition     = contains(["dev", "staging", "prod"], var.environment)
    error_message = "environment must be one of: dev, staging, prod."
  }
}

variable "tags" {
  description = "Additional tags merged with the default Project, Environment, and ManagedBy tags."
  type        = map(string)
  default     = {}
}

variable "use_localstack" {
  description = "Route supported AWS provider calls to a local LocalStack endpoint."
  type        = bool
  default     = false
}

variable "localstack_endpoint" {
  description = "LocalStack edge endpoint used when use_localstack is true."
  type        = string
  default     = "http://localhost:4566"
}

variable "vpc_cidr" {
  description = "CIDR block for the VPC."
  type        = string
  default     = "10.42.0.0/16"
}

variable "enable_vpc" {
  description = "Create VPC/network resources. Automatically required when EKS or RDS is enabled."
  type        = bool
  default     = true
}

variable "az_count" {
  description = "Number of availability zones to use."
  type        = number
  default     = 2

  validation {
    condition     = var.az_count >= 2 && var.az_count <= 3
    error_message = "az_count must be 2 or 3."
  }
}

variable "public_subnet_cidrs" {
  description = "Optional explicit public subnet CIDRs. Leave empty to derive them from vpc_cidr."
  type        = list(string)
  default     = []
}

variable "private_subnet_cidrs" {
  description = "Optional explicit private subnet CIDRs. Leave empty to derive them from vpc_cidr."
  type        = list(string)
  default     = []
}

variable "enable_nat_gateway" {
  description = "Create one NAT Gateway for private subnet egress. Recommended for EKS nodes, but it has a fixed hourly cost."
  type        = bool
  default     = true
}

variable "ecr_repository_name" {
  description = "Optional ECR repository name. Leave empty to use project-environment-app."
  type        = string
  default     = ""
}

variable "enable_ecr" {
  description = "Create ECR repository. Disable when the selected LocalStack edition does not expose ECR."
  type        = bool
  default     = true
}

variable "ecr_image_tag_mutability" {
  description = "ECR image tag mutability."
  type        = string
  default     = "MUTABLE"

  validation {
    condition     = contains(["MUTABLE", "IMMUTABLE"], var.ecr_image_tag_mutability)
    error_message = "ecr_image_tag_mutability must be MUTABLE or IMMUTABLE."
  }
}

variable "ecr_lifecycle_keep_count" {
  description = "Number of recent ECR images to keep."
  type        = number
  default     = 20
}

variable "eks_cluster_version" {
  description = "EKS Kubernetes minor version."
  type        = string
  default     = "1.34"
}

variable "enable_eks" {
  description = "Create the EKS cluster and Kubernetes-facing IAM roles. Disable for LocalStack smoke tests."
  type        = bool
  default     = true
}

variable "eks_endpoint_public_access" {
  description = "Whether the EKS API endpoint is publicly reachable."
  type        = bool
  default     = true
}

variable "eks_endpoint_private_access" {
  description = "Whether the EKS API endpoint is reachable from inside the VPC."
  type        = bool
  default     = true
}

variable "eks_public_access_cidrs" {
  description = "CIDRs allowed to reach the public EKS API endpoint. Restrict this for real environments."
  type        = list(string)
  default     = ["0.0.0.0/0"]
}

variable "eks_enabled_cluster_log_types" {
  description = "EKS control-plane log types to send to CloudWatch."
  type        = list(string)
  default     = ["api", "audit", "authenticator"]
}

variable "eks_cluster_log_retention_days" {
  description = "Retention in days for EKS control-plane logs."
  type        = number
  default     = 14
}

variable "eks_node_instance_types" {
  description = "EC2 instance types for the EKS managed node group."
  type        = list(string)
  default     = ["t3.small"]
}

variable "eks_node_capacity_type" {
  description = "Capacity type for the EKS managed node group."
  type        = string
  default     = "ON_DEMAND"

  validation {
    condition     = contains(["ON_DEMAND", "SPOT"], var.eks_node_capacity_type)
    error_message = "eks_node_capacity_type must be ON_DEMAND or SPOT."
  }
}

variable "eks_node_desired_size" {
  description = "Desired node count for the EKS managed node group."
  type        = number
  default     = 2
}

variable "eks_node_min_size" {
  description = "Minimum node count for the EKS managed node group."
  type        = number
  default     = 1
}

variable "eks_node_max_size" {
  description = "Maximum node count for the EKS managed node group."
  type        = number
  default     = 3
}

variable "eks_node_disk_size" {
  description = "Disk size in GiB for EKS worker nodes."
  type        = number
  default     = 30
}

variable "eks_node_ami_type" {
  description = "AMI type for EKS managed nodes. AL2023 is required for newer EKS versions."
  type        = string
  default     = "AL2023_x86_64_STANDARD"
}

variable "eks_addons" {
  description = "EKS managed add-ons to install."
  type        = list(string)
  default     = ["vpc-cni", "kube-proxy", "coredns", "eks-pod-identity-agent"]
}

variable "install_aws_load_balancer_controller" {
  description = "Install AWS Load Balancer Controller with Helm."
  type        = bool
  default     = true
}

variable "enable_app_pod_role" {
  description = "Create the IRSA role used by the Laravel Kubernetes ServiceAccount."
  type        = bool
  default     = true
}

variable "aws_load_balancer_controller_chart_version" {
  description = "Optional Helm chart version for aws-load-balancer-controller. Null uses the latest chart available from the repo at install time."
  type        = string
  default     = null
}

variable "aws_load_balancer_controller_policy_version" {
  description = "Pinned AWS Load Balancer Controller GitHub release used to fetch the official IAM policy JSON."
  type        = string
  default     = "v2.14.1"
}

variable "kubernetes_namespace" {
  description = "Kubernetes namespace used by the Laravel application."
  type        = string
  default     = "sami-website"
}

variable "kubernetes_service_account_name" {
  description = "Kubernetes ServiceAccount used by the Laravel application."
  type        = string
  default     = "sami-laravel-app"
}

variable "db_name" {
  description = "Initial MySQL database name."
  type        = string
  default     = "kaiangro_sami"
}

variable "enable_rds" {
  description = "Create RDS MySQL. Disable for LocalStack community smoke tests or when using docker-compose MySQL locally."
  type        = bool
  default     = true
}

variable "db_username" {
  description = "RDS master username. The password is generated and stored by AWS Secrets Manager."
  type        = string
  default     = "laravel"
}

variable "db_engine_version" {
  description = "RDS MySQL engine version. Use a minor version if your organization pins database versions."
  type        = string
  default     = "8.0"
}

variable "db_instance_class" {
  description = "RDS instance class."
  type        = string
  default     = "db.t4g.micro"
}

variable "db_allocated_storage" {
  description = "Initial RDS storage in GiB."
  type        = number
  default     = 20
}

variable "db_max_allocated_storage" {
  description = "Maximum RDS autoscaled storage in GiB."
  type        = number
  default     = 50
}

variable "db_backup_retention_period" {
  description = "RDS backup retention in days."
  type        = number
  default     = 7
}

variable "db_deletion_protection" {
  description = "Enable RDS deletion protection. Keep false for disposable dev environments."
  type        = bool
  default     = false
}

variable "db_skip_final_snapshot" {
  description = "Skip final RDS snapshot on destroy. Keep true for low-friction dev destroys."
  type        = bool
  default     = true
}

variable "db_multi_az" {
  description = "Create a Multi-AZ RDS deployment. Disabled by default for dev cost control."
  type        = bool
  default     = false
}

variable "assets_bucket_name" {
  description = "Optional globally unique S3 bucket name for Laravel assets/uploads."
  type        = string
  default     = ""
}

variable "assets_bucket_force_destroy" {
  description = "Allow Terraform destroy to remove non-empty assets bucket. Useful for dev, dangerous for prod."
  type        = bool
  default     = true
}

variable "assets_bucket_enable_management_controls" {
  description = "Enable S3 hardening resources such as public access block, ownership controls, versioning, encryption, and lifecycle rules. Disable for lightweight LocalStack tests."
  type        = bool
  default     = true
}
