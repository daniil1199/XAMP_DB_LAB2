<?php
// frontend/dashboard.php – Dashboard principal cu KPI-uri live
session_start();
require_once "../config/db.php";
require_once "../backend/dashboard_kpi.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$kpi         = getKPI();
$distributie = getDistributiaFraude();
$evolutie    = getEvolutiaLunara();

// Pregătire date pentru Chart.js
$labels_fraude = json_encode(array_column($distributie, "Denumire"));
$data_fraude   = json_encode(array_column($distributie, "Nr_Cazuri"));
$labels_luni   = json_encode(array_column($evolutie, "Luna"));
$data_suspecte = json_encode(array_column($evolutie, "Suspecte"));
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>Dashboard Antifraud</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f4f6f9;}
.header{background:#1A3A5C;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;}
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;padding:20px;}
.kpi-card{background:#fff;border-radius:8px;padding:20px;text-align:center;
          box-shadow:0 2px 6px rgba(0,0,0,.1);}
.kpi-value{font-size:32px;font-weight:bold;color:#1A3A5C;}
.kpi-label{color:#666;font-size:13px;margin-top:6px;}
.kpi-danger .kpi-value{color:#C0392B;}
.charts{display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:0 20px 20px;}
.chart-card{background:#fff;border-radius:8px;padding:20px;
             box-shadow:0 2px 6px rgba(0,0,0,.1);}
</style></head><body>
<div class="header">
  <div style="display:flex;align-items:center;gap:24px;">
    <span style="font-size:16px;font-weight:bold;">Panou de Control Antifraud</span>
    <nav style="display:flex;gap:4px;">
      <a href="dashboard.php" style="color:#fff;background:rgba(255,255,255,0.15);padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Dashboard</a>
      <a href="alerte.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Alerte</a>
      <a href="dosare.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Dosare</a>
      <a href="rapoarte.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Rapoarte</a>
      <a href="../backend/tranzactii_crud.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">CRUD Tranzactii</a>
    </nav>
  </div>
  <span style="font-size:13px;">
    <?= $_SESSION["nume"] ?> | Rol: <?= $_SESSION["rol"] ?> |
    <a href="../auth/logout.php" style="color:#adf;">Iesire</a>
  </span>
</div>

<div class="kpi-grid">
  <div class="kpi-card kpi-danger">
    <div class="kpi-value"><?= $kpi["Alerte_Active"] ?></div>
    <div class="kpi-label">Alerte Active (Tranzactii Suspecte)</div></div>
  <div class="kpi-card kpi-danger">
    <div class="kpi-value"><?= $kpi["Dosare_Deschise"] ?></div>
    <div class="kpi-label">Dosare Deschise</div></div>
  <div class="kpi-card">
    <div class="kpi-value"><?= number_format($kpi["Valoare_Expusa_MDL"],0,".",",") ?> MDL</div>
    <div class="kpi-label">Valoare Financiara Expusa</div></div>
  <div class="kpi-card">
    <div class="kpi-value"><?= $kpi["KPI1_Rata_Detectie"] ?>%</div>
    <div class="kpi-label">KPI 1 – Rata Detectie (tinta: >90%)</div></div>
</div>

<div class="charts">
  <div class="chart-card">
    <h3>Distributia cazurilor pe tipuri de frauda</h3>
    <canvas id="chartFraude"></canvas></div>
  <div class="chart-card">
    <h3>Evolutia lunara – tranzactii suspecte</h3>
    <canvas id="chartEvolutie"></canvas></div>
</div>

<script>
new Chart(document.getElementById("chartFraude"), {
  type: "bar",
  data: { labels: <?= $labels_fraude ?>,
          datasets:[{label:"Nr cazuri",data:<?= $data_fraude ?>,
                     backgroundColor:"#2E75B6"}]},
  options:{responsive:true,plugins:{legend:{display:false}}}
});
new Chart(document.getElementById("chartEvolutie"), {
  type: "line",
  data: { labels: <?= $labels_luni ?>,
          datasets:[{label:"Tranzactii suspecte",data:<?= $data_suspecte ?>,
                     borderColor:"#C0392B",fill:false,tension:0.3}]},
  options:{responsive:true}
});
</script>
</body></html>
