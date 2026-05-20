output "aws_region" {
  description = "AWS region used by this stack."
  value       = var.aws_region
}

output "vpc_id" {
  description = "VPC ID."
  value       = try(module.vpc[0].vpc_id, null)
}

output "public_subnet_ids" {
  description = "Public subnet IDs."
  value       = try(module.vpc[0].public_subnet_ids, [])
}

output "private_subnet_ids" {
  description = "Private subnet IDs."
  value       = try(module.vpc[0].private_subnet_ids, [])
}

output "eks_cluster_name" {
  description = "EKS cluster name."
  value       = try(module.eks[0].cluster_name, null)
}

output "eks_cluster_endpoint" {
  description = "EKS API endpoint."
  value       = try(module.eks[0].cluster_endpoint, null)
}

output "eks_update_kubeconfig_command" {
  description = "Command to configure kubectl for this EKS cluster."
  value       = var.enable_eks ? "aws eks update-kubeconfig --region ${var.aws_region} --name ${module.eks[0].cluster_name}" : null
}

output "ecr_repository_url" {
  description = "ECR repository URL for the Laravel image."
  value       = try(module.ecr[0].repository_url, null)
}

output "rds_endpoint" {
  description = "RDS MySQL endpoint."
  value       = try(module.rds[0].endpoint, null)
}

output "rds_port" {
  description = "RDS MySQL port."
  value       = try(module.rds[0].port, null)
}

output "rds_master_user_secret_arn" {
  description = "Secrets Manager ARN containing the generated RDS master credentials."
  value       = try(module.rds[0].master_user_secret_arn, null)
  sensitive   = true
}

output "assets_bucket_name" {
  description = "S3 bucket name for Laravel assets/uploads."
  value       = module.assets_bucket.bucket_name
}

output "assets_bucket_arn" {
  description = "S3 bucket ARN for Laravel assets/uploads."
  value       = module.assets_bucket.bucket_arn
}

output "app_pod_role_arn" {
  description = "IAM role ARN that can be annotated on the Laravel Kubernetes ServiceAccount for S3 access."
  value       = try(aws_iam_role.app_pod[0].arn, null)
}

output "load_balancer_controller_role_arn" {
  description = "IAM role ARN used by AWS Load Balancer Controller."
  value       = try(module.eks[0].load_balancer_controller_role_arn, null)
}
