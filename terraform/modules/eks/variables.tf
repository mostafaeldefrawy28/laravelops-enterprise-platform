variable "name_prefix" {
  description = "Prefix used for resource names."
  type        = string
}

variable "cluster_name" {
  description = "EKS cluster name."
  type        = string
}

variable "cluster_version" {
  description = "EKS Kubernetes version."
  type        = string
}

variable "vpc_id" {
  description = "VPC ID."
  type        = string
}

variable "private_subnet_ids" {
  description = "Private subnet IDs for the EKS control plane and managed node group."
  type        = list(string)
}

variable "endpoint_public_access" {
  description = "Whether the EKS public API endpoint is enabled."
  type        = bool
}

variable "endpoint_private_access" {
  description = "Whether the EKS private API endpoint is enabled."
  type        = bool
}

variable "public_access_cidrs" {
  description = "CIDRs allowed to reach the public EKS API endpoint."
  type        = list(string)
}

variable "enabled_cluster_log_types" {
  description = "Control-plane log types to enable."
  type        = list(string)
}

variable "cluster_log_retention_days" {
  description = "Control-plane log retention in days."
  type        = number
}

variable "node_instance_types" {
  description = "Managed node group instance types."
  type        = list(string)
}

variable "node_capacity_type" {
  description = "Managed node group capacity type."
  type        = string
}

variable "node_desired_size" {
  description = "Desired managed node group size."
  type        = number
}

variable "node_min_size" {
  description = "Minimum managed node group size."
  type        = number
}

variable "node_max_size" {
  description = "Maximum managed node group size."
  type        = number
}

variable "node_disk_size" {
  description = "Managed node root disk size in GiB."
  type        = number
}

variable "node_ami_type" {
  description = "Managed node AMI type."
  type        = string
}

variable "addons" {
  description = "EKS managed add-ons."
  type        = list(string)
}

variable "load_balancer_service_account_name" {
  description = "ServiceAccount name for AWS Load Balancer Controller."
  type        = string
}

variable "load_balancer_service_account_namespace" {
  description = "ServiceAccount namespace for AWS Load Balancer Controller."
  type        = string
}

variable "load_balancer_controller_policy_version" {
  description = "Pinned AWS Load Balancer Controller release used for the official IAM policy JSON."
  type        = string
}

variable "tags" {
  description = "Tags to apply to resources."
  type        = map(string)
}
