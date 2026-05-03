<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }
$bdo = getBDO();
$dwh = getDWH();
$kpi1 = $bdo->query("SELECT Status_Tranzactie, COUNT(*) AS Nr, ROUND(SUM(Suma),2) AS Total FROM TRANZACTII GROUP BY Status_Tranzactie");
$kpi2 = $bdo->query("SELECT CONCAT(INV.Nume,' ',INV.Prenume) AS Investigator, COUNT(*) AS Nr_Dosare, ROUND(AVG(DATEDIFF(CURDATE(),I.Data_Deschidere_Caz)),1) AS Zile_Mediu FROM INVESTIGATII_FRAUDA I JOIN INVESTIGATORI INV ON I.ID_Investigator=INV.ID_Investigator GROUP BY INV.ID_Investigator");
$fact = $dwh->query("SELECT DC.Categorie_Risc, SUM(F.Nr_Tranzactii_Suspecte) AS Total_Suspecte, ROUND(SUM(F.Suma_Expusa),2) AS Suma_Totala FROM Fact_Fraude_DWH F JOIN Dim_Client DC ON F.ID_Client=DC.ID_Client_DWH GROUP BY DC.Categorie_Risc ORDER BY Suma_Totala DESC");
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>Rapoarte</title>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f4f6f9;}
.header{background:#1A3A5C;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
nav a{color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;}
nav a:hover,nav a.activ{background:rgba(255,255,255,0.2);}
.container{padding:20px;}
.grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;}
.card{background:#fff;border-radius:8px;padding:20px;box-shadow:0 2px 6px rgba(0,0,0,.1);}
.card h3{color:#1A3A5C;margin-top:0;font-size:15px;}
table{width:100%;border-collapse:collapse;}
th{background:#1A3A5C;color:#fff;padding:8px 10px;text-align:left;font-size:12px;}
td{padding:8px 10px;border-bottom:1px solid #eee;font-size:12px;}
.btn-export{display:inline-block;padding:6px 14px;background:#27AE60;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;margin-bottom:10px;}
</style></head><body>
<div class="header">
  <div style="display:flex;align-items:center;gap:24px;">
    <span style="font-weight:bold;">Panou de Control Antifraud</span>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="alerte.php">Alerte</a>
      <a href="dosare.php">Dosare</a>
      <a href="rapoarte.php" class="activ">Rapoarte</a>
      <a href="../backend/tranzactii_crud.php">CRUD Tranzactii</a>
    </nav>
  </div>
  <span style="font-size:13px;"><?= $_SESSION["nume"] ?> | <?= $_SESSION["rol"] ?> | <a href="../auth/logout.php" style="color:#adf;">Iesire</a></span>
</div>
<div class="container">
  <div class="grid">
    <div class="card">
      <h3>KPI 1 – Expunere financiara pe status</h3>
      <a href="../backend/export_csv.php?tip=kpi1" class="btn-export">Export CSV</a>
      <table><tr><th>Status</th><th>Nr</th><th>Total MDL</th></tr>
      <?php foreach($kpi1 as $r): ?>
      <tr><td><?= $r["Status_Tranzactie"] ?></td><td><?= $r["Nr"] ?></td><td><?= number_format($r["Total"],2) ?></td></tr>
      <?php endforeach; ?>
      </table>
    </div>
    <div class="card">
      <h3>KPI 2 – Timp mediu solutionare pe investigator</h3>
      <table><tr><th>Investigator</th><th>Dosare</th><th>Zile mediu</th></tr>
      <?php foreach($kpi2 as $r): ?>
      <tr><td><?= htmlspecialchars($r["Investigator"]) ?></td><td><?= $r["Nr_Dosare"] ?></td><td><?= $r["Zile_Mediu"] ?></td></tr>
      <?php endforeach; ?>
      </table>
    </div>
    <div class="card">
      <h3>DWH – Suma expusa pe categorie risc</h3>
      <table><tr><th>Categorie</th><th>Nr Suspecte</th><th>Suma MDL</th></tr>
      <?php foreach($fact as $r): ?>
      <tr><td><?= $r["Categorie_Risc"] ?></td><td><?= $r["Total_Suspecte"] ?></td><td><?= number_format($r["Suma_Totala"],2) ?></td></tr>
      <?php endforeach; ?>
      </table>
    </div>
  </div>
</div></body></html>