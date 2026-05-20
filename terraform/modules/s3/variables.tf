variable "bucket_name" {
  description = "S3 bucket name."
  type        = string
}

variable "force_destroy" {
  description = "Allow destroying a non-empty bucket."
  type        = bool
}

variable "enable_management_controls" {
  description = "Create S3 public access block, ownership controls, versioning, encryption, and lifecycle configuration."
  type        = bool
}

variable "tags" {
  description = "Tags to apply to resources."
  type        = map(string)
}
