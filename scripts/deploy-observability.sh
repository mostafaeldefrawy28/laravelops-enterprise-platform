#!/usr/bin/env sh
set -eu

NAMESPACE="${OBSERVABILITY_NAMESPACE:-observability}"
GRAFANA_ADMIN_USER="${GRAFANA_ADMIN_USER:-admin}"
GRAFANA_ADMIN_PASSWORD="${GRAFANA_ADMIN_PASSWORD:-admin-change-me}"
MYSQL_EXPORTER_PASSWORD="${MYSQL_EXPORTER_PASSWORD:-}"

kubectl create namespace "${NAMESPACE}" --dry-run=client -o yaml | kubectl apply -f -

kubectl -n "${NAMESPACE}" create secret generic grafana-admin \
  --from-literal=admin-user="${GRAFANA_ADMIN_USER}" \
  --from-literal=admin-password="${GRAFANA_ADMIN_PASSWORD}" \
  --dry-run=client -o yaml | kubectl apply -f -

if [ -n "${MYSQL_EXPORTER_PASSWORD}" ]; then
  kubectl -n "${NAMESPACE}" create secret generic mysql-exporter-secret \
    --from-literal=password="${MYSQL_EXPORTER_PASSWORD}" \
    --dry-run=client -o yaml | kubectl apply -f -
else
  printf '%s\n' "MYSQL_EXPORTER_PASSWORD is not set; mysql-exporter will stay pending until mysql-exporter-secret exists."
fi

helm repo add prometheus-community https://prometheus-community.github.io/helm-charts >/dev/null 2>&1 || true
helm repo add grafana https://grafana.github.io/helm-charts >/dev/null 2>&1 || true
helm repo update

# Previous failed installs can leave hook jobs behind. They are safe to recreate.
kubectl -n "${NAMESPACE}" delete job \
  kube-prometheus-stack-admission-create \
  kube-prometheus-stack-admission-patch \
  --ignore-not-found

helm upgrade --install kube-prometheus-stack prometheus-community/kube-prometheus-stack \
  --namespace "${NAMESPACE}" --create-namespace \
  --wait --timeout 10m \
  -f observability/kube-prometheus-stack-values.yaml

helm upgrade --install loki grafana/loki \
  --namespace "${NAMESPACE}" \
  --wait --timeout 10m \
  -f observability/loki-values.yaml

helm upgrade --install promtail grafana/promtail \
  --namespace "${NAMESPACE}" \
  --wait --timeout 10m \
  -f observability/promtail-values.yaml

helm upgrade --install blackbox-exporter prometheus-community/prometheus-blackbox-exporter \
  --namespace "${NAMESPACE}" \
  --wait --timeout 5m \
  -f observability/blackbox-exporter-values.yaml

helm upgrade --install mysql-exporter prometheus-community/prometheus-mysql-exporter \
  --namespace "${NAMESPACE}" \
  --wait --timeout 5m \
  -f observability/mysql-exporter-values.yaml

kubectl apply -k k8s/observability
