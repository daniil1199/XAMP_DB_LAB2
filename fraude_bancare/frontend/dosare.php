<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }
$bdo = getBDO();
$dosare = $bdo->query("SELECT * FROM v_Dosare_Active");
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>Dosare Active</title>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f4f6f9;}
.header{background:#1A3A5C;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
nav a{color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;}
nav a:hover{background:rgba(255,255,255,0.15);}
nav a.activ{background:rgba(255,255,255,0.2);}
.container{padding:20px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.1);}
th{background:#1A3A5C;color:#fff;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:9px 12px;border-bottom:1px solid #eee;font-size:13px;}
tr:hover{background:#f0f8ff;}
.badge{padding:3px 8px;border-radius:10px;font-size:11px;font-weight:bold;}
.badge-noua{background:#FEF9E7;color:#D68910;}
.badge-analiza{background:#EBF5FB;color:#2E75B6;}
.badge-escalat{background:#FADBD8;color:#C0392B;}
</style></head><body>
<div class="header">
  <div style="display:flex;align-items:center;gap:24px;">
    <span style="font-weight:bold;">Panou de Control Antifraud</span>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="alerte.php">Alerte</a>
      <a href="dosare.php" class="activ">Dosare</a>
      <a href="rapoarte.php">Rapoarte</a>
      <a href="../backend/tranzactii_crud.php">CRUD Tranzactii</a>
    </nav>
  </div>
  <span style="font-size:13px;"><?= $_SESSION["nume"] ?> | <?= $_SESSION["rol"] ?> | <a href="../auth/logout.php" style="color:#adf;">Iesire</a></span>
</div>
<div class="container">
  <h2 style="color:#1A3A5C;">Dosare Active (<?= count($dosare) ?>)</h2>
  <table>
    <tr><th>ID</th><th>Client</th><th>Tip Frauda</th><th>Severitate</th><th>Investigator</th><th>Data Deschidere</th><th>Status</th></tr>
    <?php foreach($dosare as $r): ?>
    <tr>
      <td><?= $r["ID_Investigatie"] ?></td>
      <td><?= htmlspecialchars($r["Client"]) ?></td>
      <td><?= htmlspecialchars($r["Tip_Frauda"]) ?></td>
      <td><?= $r["Nivel_Severitate"] ?></td>
      <td><?= htmlspecialchars($r["Investigator"]) ?></td>
      <td><?= $r["Data_Deschidere_Caz"] ?></td>
      <td><span class="badge <?= strpos($r["Status_Investigatie"],"Noua")!==false?"badge-noua":(strpos($r["Status_Investigatie"],"Analiza")!==false?"badge-analiza":"badge-escalat") ?>"><?= htmlspecialchars($r["Status_Investigatie"]) ?></span></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div></body></html>