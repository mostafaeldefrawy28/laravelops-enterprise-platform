# Backup And Restore

The MySQL backup CronJob is defined in `k8s/mysql-backup.yaml`.

It is intentionally created with:

```yaml
suspend: true
```

This prevents failed production jobs until the S3-compatible destination and credentials are configured.

## Configure Backups

Set these values in `k8s/configmap.yaml`:

- `BACKUP_S3_BUCKET`: bucket name.
- `BACKUP_S3_PREFIX`: object prefix, default `mysql/sami-website`.
- `BACKUP_S3_ENDPOINT`: optional S3-compatible endpoint, for example LocalStack or MinIO.
- `BACKUP_RETENTION_DAYS`: documented retention target. Enforce deletion with bucket lifecycle rules.

Create the backup credentials secret from the example:

```bash
kubectl -n sami-website create secret generic sami-backup-s3 \
  --from-literal=AWS_ACCESS_KEY_ID='replace-with-s3-access-key' \
  --from-literal=AWS_SECRET_ACCESS_KEY='replace-with-s3-secret-key' \
  --from-literal=AWS_DEFAULT_REGION='us-east-1'
```

Then enable the CronJob:

```bash
kubectl -n sami-website patch cronjob sami-mysql-backup -p '{"spec":{"suspend":false}}'
```

## Run A Manual Backup Test

```bash
kubectl -n sami-website create job --from=cronjob/sami-mysql-backup sami-mysql-backup-test
kubectl -n sami-website logs job/sami-mysql-backup-test -f
kubectl -n sami-website delete job sami-mysql-backup-test
```

Verify the uploaded object:

```bash
aws s3 ls "s3://replace-with-bucket/mysql/sami-website/"
```

For S3-compatible storage:

```bash
aws --endpoint-url "https://replace-with-s3-endpoint" s3 ls "s3://replace-with-bucket/mysql/sami-website/"
```

## Restore Procedure

Download the backup:

```bash
aws s3 cp s3://replace-with-bucket/mysql/sami-website/replace-with-backup.sql.gz /tmp/restore.sql.gz
```

Copy it into the MySQL pod:

```bash
MYSQL_POD="$(kubectl -n sami-website get pod -l app=sami-mysql -o jsonpath='{.items[0].metadata.name}')"
kubectl -n sami-website cp /tmp/restore.sql.gz "${MYSQL_POD}:/tmp/restore.sql.gz"
```

Restore into the configured database:

```bash
kubectl -n sami-website exec -it "${MYSQL_POD}" -- sh -lc '
  gzip -dc /tmp/restore.sql.gz |
  mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}"
'
```

Run migrations after restore:

```bash
kubectl -n sami-website delete job sami-laravel-migrate --ignore-not-found
kubectl -n sami-website create job --from=job/sami-laravel-migrate sami-laravel-migrate-restore-test
```

If your cluster does not support creating a Job from another Job, rerun the normal deployment or apply `k8s/migration-job.yaml`.

## Restore Test Checklist

- Restore into a staging namespace first.
- Confirm `/health` returns 200.
- Confirm the Laravel homepage and admin panel load.
- Confirm recent database rows exist.
- Confirm no destructive migration is pending before production restore.
- Record the backup object name, restore start time, restore finish time, and validation result.
