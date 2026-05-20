provider "aws" {
  region = var.aws_region

  access_key = var.use_localstack ? "test" : null
  secret_key = var.use_localstack ? "test" : null

  s3_use_path_style           = var.use_localstack
  skip_credentials_validation = var.use_localstack
  skip_metadata_api_check     = var.use_localstack

  endpoints {
    acm                  = var.use_localstack ? var.localstack_endpoint : null
    cloudwatch           = var.use_localstack ? var.localstack_endpoint : null
    ec2                  = var.use_localstack ? var.localstack_endpoint : null
    ecr                  = var.use_localstack ? var.localstack_endpoint : null
    eks                  = var.use_localstack ? var.localstack_endpoint : null
    elasticloadbalancing = var.use_localstack ? var.localstack_endpoint : null
    iam                  = var.use_localstack ? var.localstack_endpoint : null
    logs                 = var.use_localstack ? var.localstack_endpoint : null
    rds                  = var.use_localstack ? var.localstack_endpoint : null
    s3                   = var.use_localstack ? var.localstack_endpoint : null
    s3control            = var.use_localstack ? var.localstack_endpoint : null
    secretsmanager       = var.use_localstack ? var.localstack_endpoint : null
    sts                  = var.use_localstack ? var.localstack_endpoint : null
  }

  default_tags {
    tags = var.use_localstack ? {} : local.common_tags
  }
}

data "aws_eks_cluster_auth" "this" {
  count = var.enable_eks ? 1 : 0

  name = module.eks[0].cluster_name
}

provider "kubernetes" {
  host                   = try(module.eks[0].cluster_endpoint, "https://127.0.0.1")
  cluster_ca_certificate = try(base64decode(module.eks[0].cluster_certificate_authority_data), "")
  token                  = try(data.aws_eks_cluster_auth.this[0].token, "")
}

provider "helm" {
  kubernetes {
    host                   = try(module.eks[0].cluster_endpoint, "https://127.0.0.1")
    cluster_ca_certificate = try(base64decode(module.eks[0].cluster_certificate_authority_data), "")
    token                  = try(data.aws_eks_cluster_auth.this[0].token, "")
  }
}
