# Runtime Validation and Release Backlog

The local platform case study is complete. The following items block any production-readiness or cloud-deployment claim.

| Priority | Blocker | Required evidence to close |
| --- | --- | --- |
| P0 | Previously exposed GitLab credential revocation is unconfirmed | Repository owner confirms revocation for the specific credential and reviews relevant account/project audit events |
| P0 | Old kubeconfig client credential rotation is unconfirmed | Cluster owner revokes or rotates the embedded client credential, issues a clean kubeconfig, and confirms affected access has been reviewed |
| P0 | Remote Git history has not been verified for sensitive blobs | Authorized owner follows GitLab sensitive-blob procedures, verifies relevant refs/forks/backups, and records completion without exposing the blob |
| P0 | Final remediation has not completed a GitLab pipeline | A feature-branch or merge-request pipeline runs on an approved Docker-capable Runner and every required job plus `gate:required` completes successfully |
| P0 | Container scan needs GitLab confirmation | Reproduce the pinned Trivy 0.76.0 exact-image scan on the approved GitLab Runner and retain the report |
| P1 | Import frontend has no dependency lockfile | Confirm whether it is still used; then retire it or generate a reviewed lockfile, build it independently, and add it to NPM audit coverage |
| P1 | AWS overlay contains placeholders | Replace ECR digest, RDS endpoint, region, DNS, certificate, IAM role, and bucket placeholders through a reviewed environment configuration process |
| P1 | Kubernetes secret delivery for AWS is missing | Implement and test External Secrets or Secrets Store CSI with least-privilege access; no plaintext Secret in Git |
| P1 | Sessions are file-backed | Move sessions to a tested shared backend before increasing replicas beyond one |
| P1 | Uploads use ephemeral local storage | Install a supported S3 filesystem adapter and verify upload, read, deletion, IRSA, and failure behavior before claiming persistence |
| P1 | Production migration procedure is not approved | Define a controlled, target-verified, observable manual release step that blocks promotion on skipped or failed migrations |
| P1 | No RDS, ALB, DNS, TLS, or ECR runtime evidence | Perform an approved non-production AWS validation only after security blockers are closed; retain outputs without secrets |
| P2 | Observability assets are unverified | Install in an isolated environment and demonstrate metrics, logs, alerts, dashboard access, and alert delivery |
| P2 | Backup and restore are unverified | Complete a disposable backup/restore drill with recovery evidence and defined retention expectations |
| P2 | Local orphan PVC remains intentionally preserved | Confirm data disposition before any deletion; this does not block the current local smoke result |

## Publication boundary

The repository can be published as a portfolio case study only if its description states:

- local Docker Compose and Minikube validation were performed;
- AWS and Argo CD behavior are design-only;
- the current PHPUnit, Composer, NPM, migration, health, and Trivy results were produced locally;
- GitLab has not reproduced the final remediation;
- credential rotation is not yet confirmed;
- no production deployment occurred.

Do not add release, deployment, or performance-improvement claims until the matching evidence exists.
