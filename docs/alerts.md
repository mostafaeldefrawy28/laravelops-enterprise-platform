# Alerts

Alert rules live in `k8s/observability/sami-alert-rules.yaml`.

## Current Alerts

- `SamiWebsiteHealthCheckFailed`: `/health` check failed.
- `SamiWebsiteTLSCertificateExpiringSoon`: external TLS certificate expires within 14 days.
- `SamiWebsiteHigh5xxRate`: ingress 5xx rate is above 5%.
- `SamiWebsiteHighLatency`: ingress p95 latency is above 1 second.
- `SamiWebsitePodRestarting`: pod/container restarted recently.
- `SamiWebsiteCPUHigh`: pod CPU usage is above 80% of its limit.
- `SamiWebsiteMemoryHigh`: pod memory usage is above 85% of its limit.
- `SamiWebsiteMySQLDown`: MySQL exporter cannot connect or `mysql_up` is missing.
- `KubernetesNodeDiskPressure`: a node reports disk pressure.
- `SamiWebsitePVCLowFreeSpace`: PVC free space is below 15%.
- `SamiWebsitePVCPendingOrLost`: PVC is pending or lost.

## Receivers

`observability/kube-prometheus-stack-values.yaml` uses a placeholder `placeholder-null` receiver so no secret is committed.

To add Slack, email, or webhook delivery, edit the `alertmanager.config.receivers` section in:

```text
observability/kube-prometheus-stack-values.yaml
```

Recommended production approach:

- Store webhook URLs/passwords in Kubernetes Secrets or External Secrets.
- Mount them into Alertmanager with `alertmanager.alertmanagerSpec.secrets`.
- Reference mounted files from Alertmanager config where the receiver supports `*_file` fields.

## Test Alerts

Create a temporary always-firing rule:

```bash
cat <<'YAML' | kubectl apply -f -
apiVersion: monitoring.coreos.com/v1
kind: PrometheusRule
metadata:
  name: test-alert
  namespace: observability
  labels:
    release: kube-prometheus-stack
spec:
  groups:
    - name: test
      rules:
        - alert: TestAlwaysFiring
          expr: vector(1)
          for: 1m
          labels:
            severity: warning
          annotations:
            summary: "Test alert"
YAML
```

Check Alertmanager:

```bash
kubectl -n observability port-forward svc/kube-prometheus-stack-alertmanager 9093:9093
```

Open `http://localhost:9093`, then remove the test:

```bash
kubectl -n observability delete prometheusrule test-alert
```
