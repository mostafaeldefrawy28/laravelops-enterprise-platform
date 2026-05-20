variable "repository_name" {
  description = "ECR repository name."
  type        = string
}

variable "image_tag_mutability" {
  description = "ECR image tag mutability."
  type        = string
}

variable "lifecycle_keep_count" {
  description = "Number of recent images to keep."
  type        = number
}

variable "tags" {
  description = "Tags to apply to resources."
  type        = map(string)
}
