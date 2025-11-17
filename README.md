# BlackCat Metrics Portal

Repo zprostředkující metriky/hodnocení projektů (usage, uptime, security posture). Integruje analytics/observability, governance a AI agent.

## Stage 1 – Foundation ✅

- **Konfigurace** – `config/example.metrics.php` podporuje `${env:}` / `${file:}` a sdílené profily z `blackcat-config`, definuje metriky, úložiště logů a Prometheus soubor.
- **Runtime / CLI** – `bin/metrics <config>` nabízí `metric:list`, `metric:record`, `metric:metrics`, `metric:serve`. Záznamy se ukládají do NDJSON souborů (`var/*.ndjson`).
- **Telemetry** – `MetricsCollector` zapisuje counters do `var/metrics.prom`, takže `blackcat-observability`/Prometheus je lze okamžitě číst.
- **Testing** – `tests/SmokeTest.php` ověřuje, že záznam metriky vytvoří log i prom counter.

```bash
export BLACKCAT_METRICS_CONFIG=blackcat-metrics/config/example.metrics.php

php bin/metrics $BLACKCAT_METRICS_CONFIG metric:list
php bin/metrics $BLACKCAT_METRICS_CONFIG metric:record auth_uptime '{"value":99.95}'
php bin/metrics $BLACKCAT_METRICS_CONFIG metric:metrics
```

NDJSON logy (`var/auth_uptime.ndjson`…) lze importovat do `blackcat-observability` nebo `blackcat-analytics` pro další zpracování.
