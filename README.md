# UTS Praktikum Pemrograman Lanjut - P11 (Application Monitoring)

NIM: 24-535872-SV  
Nama: Tegar  
Repository: [uts-pl-24-535872-SV-24321](https://github.com/Too-ETGY/uts-pl-24-535872-SV-24321)

---

## Architecture & Observability Stack

This project integrates a complete containerized observability stack alongside the Laravel 11 backend, Vue 3 / Nginx frontend, and MySQL 8.4 database:
1. **Prometheus v2.53.0**: Scrapes application metrics, system metrics, and container metrics.
2. **Grafana v10.4.1**: Visualizes metrics via a pre-provisioned custom dashboard (`UTS Application Monitoring`).
3. **cAdvisor v0.52.0**: Collects container-level CPU and memory resource usage.
4. **Node Exporter v1.6.1**: Collects host/node system metrics.
5. **Prometheus Alerting**: Configured with `ApplicationDown` alert rule (`for: 2m`) with actionable annotations.

---

## Running the Application & Monitoring Stack

1. **Copy environment variables**:
   ```bash
   cp .env.example .env
   # Configure your strong passwords in .env (including GRAFANA_ADMIN_PASSWORD)
   ```

2. **Start all services with Docker Compose**:
   ```bash
   docker compose up -d --build
   ```

3. **Access Services**:
   - **Frontend App**: `http://localhost:8080`
   - **Backend API**: `http://localhost:8000/api/notes`
   - **Prometheus UI**: `http://localhost:9090` (Check Targets at `/targets`, Alerts at `/alerts`)
   - **Grafana UI**: `http://localhost:3000` (Login with `admin` and your `${GRAFANA_ADMIN_PASSWORD}`)
   - **cAdvisor**: `http://localhost:8081`
   - **Node Exporter**: `http://localhost:9100/metrics`

---

## Verification & Testing

- **Verify Prometheus Targets**: Open `http://localhost:9090/targets` and confirm all 4 targets (`laravel-app`, `cadvisor`, `node-exporter`, `prometheus`) are **UP**.
- **Trigger Alert**:
  ```bash
  docker compose stop backend
  ```
  Wait >2 minutes and check `http://localhost:9090/alerts` to observe `ApplicationDown` transition to **FIRING**.
- **Restore Service**:
  ```bash
  docker compose start backend
  ```
