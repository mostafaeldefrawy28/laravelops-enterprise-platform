locals {
  name_prefix = "${var.project_name}-${var.environment}"

  common_tags = merge(
    var.tags,
    {
      Project     = var.project_name
      Environment = var.environment
      ManagedBy   = "Terraform"
    }
  )

  network_enabled    = var.enable_vpc || var.enable_eks || var.enable_rds
  availability_zones = local.network_enabled ? slice(data.aws_availability_zones.available[0].names, 0, var.az_count) : []

  public_subnet_cidrs = length(var.public_subnet_cidrs) > 0 ? var.public_subnet_cidrs : [
    for index in range(var.az_count) : cidrsubnet(var.vpc_cidr, 8, index)
  ]

  private_subnet_cidrs = length(var.private_subnet_cidrs) > 0 ? var.private_subnet_cidrs : [
    for index in range(var.az_count) : cidrsubnet(var.vpc_cidr, 8, index + 10)
  ]

  assets_bucket_name = var.assets_bucket_name != "" ? var.assets_bucket_name : lower(substr(replace("${local.name_prefix}-assets-${data.aws_caller_identity.current[0].account_id}-${var.aws_region}", "_", "-"), 0, 63))
}

data "aws_availability_zones" "available" {
  count = local.network_enabled ? 1 : 0

  state = "available"
}

data "aws_caller_identity" "current" {
  count = var.assets_bucket_name == "" ? 1 : 0
}

module "vpc" {
  count = local.network_enabled ? 1 : 0

  source = "./modules/vpc"

  name_prefix          = local.name_prefix
  cluster_name         = "${local.name_prefix}-eks"
  vpc_cidr             = var.vpc_cidr
  availability_zones   = local.availability_zones
  public_subnet_cidrs  = local.public_subnet_cidrs
  private_subnet_cidrs = local.private_subnet_cidrs
  enable_nat_gateway   = var.enable_nat_gateway
  tags                 = local.common_tags
}

module "ecr" {
  count = var.enable_ecr ? 1 : 0

  source = "./modules/ecr"

  repository_name      = var.ecr_repository_name != "" ? var.ecr_repository_name : "${local.name_prefix}-app"
  image_tag_mutability = var.ecr_image_tag_mutability
  lifecycle_keep_count = var.ecr_lifecycle_keep_count
  tags                 = local.common_tags
}

module "eks" {
  count = var.enable_eks ? 1 : 0

  source = "./modules/eks"

  name_prefix                             = local.name_prefix
  cluster_name                            = "${local.name_prefix}-eks"
  cluster_version                         = var.eks_cluster_version
  vpc_id                                  = module.vpc[0].vpc_id
  private_subnet_ids                      = module.vpc[0].private_subnet_ids
  endpoint_public_access                  = var.eks_endpoint_public_access
  endpoint_private_access                 = var.eks_endpoint_private_access
  public_access_cidrs                     = var.eks_public_access_cidrs
  enabled_cluster_log_types               = var.eks_enabled_cluster_log_types
  cluster_log_retention_days              = var.eks_cluster_log_retention_days
  node_instance_types                     = var.eks_node_instance_types
  node_capacity_type                      = var.eks_node_capacity_type
  node_desired_size                       = var.eks_node_desired_size
  node_min_size                           = var.eks_node_min_size
  node_max_size                           = var.eks_node_max_size
  node_disk_size                          = var.eks_node_disk_size
  node_ami_type                           = var.eks_node_ami_type
  addons                                  = var.eks_addons
  load_balancer_service_account_name      = "aws-load-balancer-controller"
  load_balancer_service_account_namespace = "kube-system"
  load_balancer_controller_policy_version = var.aws_load_balancer_controller_policy_version
  tags                                    = local.common_tags
}

module "rds" {
  count = var.enable_rds ? 1 : 0

  source = "./modules/rds"

  name_prefix                = local.name_prefix
  identifier                 = "${local.name_prefix}-mysql"
  vpc_id                     = module.vpc[0].vpc_id
  subnet_ids                 = module.vpc[0].private_subnet_ids
  allowed_security_group_ids = var.enable_eks ? [module.eks[0].cluster_security_group_id] : []
  db_name                    = var.db_name
  username                   = var.db_username
  engine_version             = var.db_engine_version
  instance_class             = var.db_instance_class
  allocated_storage          = var.db_allocated_storage
  max_allocated_storage      = var.db_max_allocated_storage
  backup_retention_period    = var.db_backup_retention_period
  deletion_protection        = var.db_deletion_protection
  skip_final_snapshot        = var.db_skip_final_snapshot
  multi_az                   = var.db_multi_az
  tags                       = local.common_tags
}

module "assets_bucket" {
  source = "./modules/s3"

  bucket_name                = local.assets_bucket_name
  force_destroy              = var.assets_bucket_force_destroy
  enable_management_controls = var.assets_bucket_enable_management_controls
  tags                       = var.use_localstack ? {} : local.common_tags
}

data "aws_iam_policy_document" "app_pod_assume_role" {
  count = var.enable_eks && var.enable_app_pod_role ? 1 : 0

  statement {
    effect  = "Allow"
    actions = ["sts:AssumeRoleWithWebIdentity"]

    principals {
      type        = "Federated"
      identifiers = [module.eks[0].oidc_provider_arn]
    }

    condition {
      test     = "StringEquals"
      variable = "${module.eks[0].oidc_provider_url}:aud"
      values   = ["sts.amazonaws.com"]
    }

    condition {
      test     = "StringEquals"
      variable = "${module.eks[0].oidc_provider_url}:sub"
      values   = ["system:serviceaccount:${var.kubernetes_namespace}:${var.kubernetes_service_account_name}"]
    }
  }
}

resource "aws_iam_role" "app_pod" {
  count = var.enable_eks && var.enable_app_pod_role ? 1 : 0

  name               = "${local.name_prefix}-app-pod"
  assume_role_policy = data.aws_iam_policy_document.app_pod_assume_role[0].json
  tags               = local.common_tags
}

data "aws_iam_policy_document" "app_assets_bucket" {
  count = var.enable_eks && var.enable_app_pod_role ? 1 : 0

  statement {
    sid       = "ListAssetsBucket"
    effect    = "Allow"
    actions   = ["s3:ListBucket"]
    resources = [module.assets_bucket.bucket_arn]
  }

  statement {
    sid    = "ReadWriteAssets"
    effect = "Allow"
    actions = [
      "s3:DeleteObject",
      "s3:GetObject",
      "s3:PutObject"
    ]
    resources = ["${module.assets_bucket.bucket_arn}/*"]
  }
}

resource "aws_iam_policy" "app_assets_bucket" {
  count = var.enable_eks && var.enable_app_pod_role ? 1 : 0

  name        = "${local.name_prefix}-app-assets"
  description = "Least-privilege S3 access for the Laravel application assets bucket."
  policy      = data.aws_iam_policy_document.app_assets_bucket[0].json
  tags        = local.common_tags
}

resource "aws_iam_role_policy_attachment" "app_assets_bucket" {
  count = var.enable_eks && var.enable_app_pod_role ? 1 : 0

  role       = aws_iam_role.app_pod[0].name
  policy_arn = aws_iam_policy.app_assets_bucket[0].arn
}

resource "helm_release" "aws_load_balancer_controller" {
  count = var.enable_eks && var.install_aws_load_balancer_controller ? 1 : 0

  name       = "aws-load-balancer-controller"
  namespace  = "kube-system"
  repository = "https://aws.github.io/eks-charts"
  chart      = "aws-load-balancer-controller"
  version    = var.aws_load_balancer_controller_chart_version
  wait       = true
  timeout    = 600

  set {
    name  = "clusterName"
    value = module.eks[0].cluster_name
  }

  set {
    name  = "region"
    value = var.aws_region
  }

  set {
    name  = "vpcId"
    value = module.vpc[0].vpc_id
  }

  set {
    name  = "serviceAccount.create"
    value = "true"
  }

  set {
    name  = "serviceAccount.name"
    value = "aws-load-balancer-controller"
  }

  set {
    name  = "serviceAccount.annotations.eks\\.amazonaws\\.com/role-arn"
    value = module.eks[0].load_balancer_controller_role_arn
  }

  depends_on = [module.eks]
}
