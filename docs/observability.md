# Observability

This project uses Helm for third-party observability tools and Kustomize for app-specific monitors, probes, dashboards, and alert rules.

## Components

- kube-prometheus-stack: Prometheus, Grafana, Alertmanager, kube-state-metrics, node-exporter, and default Kubernetes dashboards.
- Loki: log storage.
- Promtail: Kubernetes container log collection.
- Blackbox exporter: uptime checks for `/health`.
- MySQL exporter: MySQL metrics.
- Nginx Ingress metrics: scraped with a ServiceMonitor.

Kafka is intentionally not part of this setup. Add it only when the app has a clear event-streaming requirement.

## Prerequisites

```bash
helm repo add prometheus-community https://prometheus-community.github.io/helm-charts
helm repo add grafana https://grafana.github.io/helm-charts
helm repo update
kubectl create namespace observability --dry-run=client -o yaml | kubectl apply -f -
```

Create the Grafana admin secret. Do not commit the real password:

```bash
kubectl -n observability create secret generic grafana-admin \
  --from-literal=admin-user='admin' \
  --from-literal=admin-password='replace-with-strong-password'
```

## Install Or Upgrade

Recommended scripted install:

```bash
GRAFANA_ADMIN_PASSWORD='replace-with-strong-password' \
MYSQL_EXPORTER_PASSWORD='replace-with-exporter-password' \
sh scripts/deploy-observability.sh
```

If `MYSQL_EXPORTER_PASSWORD` is omitted, the script still installs the stack, but `mysql-exporter` will not become ready until `mysql-exporter-secret` exists.

Manual install:

```bash
helm upgrade --install kube-prometheus-stack prometheus-community/kube-prometheus-stack \
  --namespace observability --create-namespace \
  --wait --timeout 10m \
  -f observability/kube-prometheus-stack-values.yaml

helm upgrade --install loki grafana/loki \
  --namespace observability \
  --wait --timeout 10m \
  -f observability/loki-values.yaml

helm upgrade --install promtail grafana/promtail \
  --namespace observability \
  -f observability/promtail-values.yaml

helm upgrade --install blackbox-exporter prometheus-community/prometheus-blackbox-exporter \
  --namespace observability \
  -f observability/blackbox-exporter-values.yaml

helm upgrade --install mysql-exporter prometheus-community/prometheus-mysql-exporter \
  --namespace observability \
  -f observability/mysql-exporter-values.yaml

kubectl apply -k k8s/observability
```

## MySQL Exporter Secret

Create a restricted MySQL user first:

```sql
CREATE USER 'exporter'@'%' IDENTIFIED BY 'replace-with-strong-password';
GRANT PROCESS, REPLICATION CLIENT, SELECT ON *.* TO 'exporter'@'%';
FLUSH PRIVILEGES;
```

Then create the Kubernetes secret in the `observability` namespace:

```bash
kubectl -n observability create secret generic mysql-exporter-secret \
  --from-literal=password='replace-with-exporter-password'
```

## Nginx Ingress Metrics

The `k8s/observability/nginx-ingress-servicemonitor.yaml` expects the ingress controller metrics service to exist in the `ingress-nginx` namespace with a `metrics` port.

If you installed ingress-nginx with Helm, enable metrics:

```bash
helm upgrade --install ingress-nginx ingress-nginx/ingress-nginx \
  --namespace ingress-nginx --create-namespace \
  --set controller.metrics.enabled=true \
  --set controller.metrics.serviceMonitor.enabled=false
```

Keep `controller.metrics.serviceMonitor.enabled=false` if you use the ServiceMonitor from this repo.

## Laravel Metrics

The Laravel app currently has `/health` but no Prometheus `/metrics` endpoint. The placeholder ServiceMonitor is at:

```text
k8s/observability/laravel-servicemonitor.example.yaml
```

Enable it only after adding a Prometheus-compatible Laravel metrics package or custom endpoint. Until then, app availability is monitored with Blackbox exporter and ingress metrics.

## Access Grafana

```bash
kubectl -n observability port-forward svc/kube-prometheus-stack-grafana 3000:80
```

Open `http://localhost:3000`. The username and password are stored in the `grafana-admin` secret.

## View Logs

In Grafana:

1. Open Explore.
2. Select the `Loki` datasource.
3. Run:

```logql
{namespace="sami-website", app="sami-laravel-app"}
```

Useful filters:

```logql
{namespace="sami-website", app="sami-laravel-app"} |= "error"
{namespace="sami-website", container="mysql"}
{namespace="sami-website", environment="production"}
```

## Verify Targets

```bash
kubectl -n observability port-forward svc/kube-prometheus-stack-prometheus 9090:9090
```

Open `http://localhost:9090/targets` and check:

- kube-state-metrics
- node-exporter
- nginx-ingress-controller
- mysql-exporter
- blackbox `sami-website-health`

## Useful Checks

```bash
kubectl -n observability get pods
kubectl -n observability get servicemonitors,probes,prometheusrules
kubectl -n observability logs ds/promtail --tail=100
kubectl -n observability port-forward svc/kube-prometheus-stack-alertmanager 9093:9093
```

Alertmanager is available at `http://localhost:9093`.
