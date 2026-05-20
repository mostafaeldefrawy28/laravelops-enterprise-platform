# Runbooks

Use these commands as first-response checks. Replace namespaces only if you intentionally deploy to different ones.

## Application Down

```bash
kubectl -n sami-website get pods,svc,ingress
kubectl -n sami-website describe deploy sami-laravel-app
kubectl -n sami-website logs deploy/sami-laravel-app --tail=200
kubectl -n sami-website rollout status deploy/sami-laravel-app
```

Check Grafana Explore:

```logql
{namespace="sami-website", app="sami-laravel-app"} |= "error"
```

If the newest rollout caused the issue:

```bash
kubectl -n sami-website rollout undo deploy/sami-laravel-app
```

## High 5xx Rate

```bash
kubectl -n sami-website logs deploy/sami-laravel-app --tail=300
kubectl -n sami-website get events --sort-by=.lastTimestamp | tail -50
kubectl -n ingress-nginx logs deploy/ingress-nginx-controller --tail=200
```

Check database health:

```bash
kubectl -n sami-website exec statefulset/sami-mysql -- mysqladmin ping -uroot -p"${MYSQL_ROOT_PASSWORD}"
```

## High Latency

```bash
kubectl -n sami-website top pods
kubectl -n sami-website describe hpa sami-laravel-app
kubectl -n sami-website describe deploy sami-laravel-app
```

Look for slow database calls or storage pressure in Grafana.

## Pod Restarts

```bash
kubectl -n sami-website describe pod -l app=sami-laravel-app
kubectl -n sami-website logs deploy/sami-laravel-app --previous --tail=200
```

Common causes: bad config, missing secret, OOMKilled, failed dependency, or failed migration.

## CPU Or Memory High

```bash
kubectl -n sami-website top pods
kubectl -n sami-website describe hpa sami-laravel-app
kubectl -n sami-website describe deploy sami-laravel-app
```

If pressure is sustained, increase resources or max replicas after confirming the database can handle more traffic.

## MySQL Down

```bash
kubectl -n sami-website get statefulset,pod,pvc -l app=sami-mysql
kubectl -n sami-website describe statefulset sami-mysql
kubectl -n sami-website logs statefulset/sami-mysql --tail=200
```

Check PVC and node health before deleting pods.

## Disk Or PVC Pressure

```bash
kubectl get nodes
kubectl describe node replace-with-node
kubectl -n sami-website get pvc
kubectl -n sami-website describe pvc mysql-data-sami-mysql-0
```

Increase PVC size only if the storage class supports expansion. Take a backup before storage changes.

## Certificate Expiry

```bash
kubectl -n sami-website describe ingress sami-laravel-app
kubectl -n sami-website get secret sami-website-tls
kubectl get clusterissuer
kubectl -n cert-manager logs deploy/cert-manager --tail=200
```

Confirm DNS points to the ingress and HTTP-01/ACME traffic is reachable.
