<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }
$bdo = getBDO();
$filtru = $_GET["filtru"] ?? "";
$where = $filtru ? "AND T.Locatie_IP_ATM LIKE '%".$bdo->escape($filtru)."%'" : "";
$alerte = $bdo->query("
    SELECT T.ID_Tranzactie, CONCAT(C.Nume,' ',C.Prenume) AS Client,
           C.Categorie_Risc, T.Suma, T.Locatie_IP_ATM, T.Data_Ora_Tranzactie
    FROM TRANZACTII T
    JOIN CONTURI_BANCARE CB ON T.ID_Cont=CB.ID_Cont
    JOIN CLIENTI C ON CB.ID_Client=C.ID_Client
    WHERE T.Status_Tranzactie='Suspecta' $where
    ORDER BY T.Suma DESC
");
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>Alerte Active</title>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f4f6f9;}
.header{background:#1A3A5C;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
nav a{color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;}
nav a:hover,nav a.activ{background:rgba(255,255,255,0.2);}
.container{padding:20px;}
.toolbar{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.toolbar input{padding:8px 12px;border:1px solid #ccc;border-radius:4px;font-size:13px;width:220px;}
.toolbar button{padding:8px 16px;background:#2E75B6;color:#fff;border:none;border-radius:4px;cursor:pointer;}
.btn-export{padding:8px 16px;background:#27AE60;color:#fff;border-radius:4px;text-decoration:none;font-size:13px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.1);}
th{background:#1A3A5C;color:#fff;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:9px 12px;border-bottom:1px solid #eee;font-size:13px;}
tr:hover{background:#f0f8ff;}
.critic{background:#FADBD8 !important;}
</style></head><body>
<div class="header">
  <div style="display:flex;align-items:center;gap:24px;">
    <span style="font-weight:bold;">Panou de Control Antifraud</span>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="alerte.php" class="activ">Alerte</a>
      <a href="dosare.php">Dosare</a>
      <a href="rapoarte.php">Rapoarte</a>
      <a href="../backend/tranzactii_crud.php">CRUD Tranzactii</a>
    </nav>
  </div>
  <span style="font-size:13px;"><?= $_SESSION["nume"] ?> | <?= $_SESSION["rol"] ?> | <a href="../auth/logout.php" style="color:#adf;">Iesire</a></span>
</div>
<div class="container">
  <h2 style="color:#1A3A5C;">Alerte Active (<?= count($alerte) ?> tranzactii suspecte)</h2>
  <div class="toolbar">
    <form method="GET" style="display:flex;gap:8px;align-items:center;">
      <input name="filtru" placeholder="Filtru locatie..." value="<?= htmlspecialchars($filtru) ?>">
      <button type="submit">Filtreaza</button>
    </form>
    <a href="../backend/export_csv.php?tip=alerte" class="btn-export">Export CSV</a>
  </div>
  <table>
    <tr><th>ID</th><th>Client</th><th>Risc</th><th>Suma</th><th>Locatie</th><th>Data/Ora</th></tr>
    <?php foreach($alerte as $r): ?>
    <tr class="<?= $r["Categorie_Risc"]==="Critic"?"critic":"" ?>">
      <td><?= $r["ID_Tranzactie"] ?></td>
      <td><?= htmlspecialchars($r["Client"]) ?></td>
      <td><?= $r["Categorie_Risc"] ?></td>
      <td><?= number_format($r["Suma"],2) ?> MDL</td>
      <td><?= htmlspecialchars($r["Locatie_IP_ATM"]) ?></td>
      <td><?= $r["Data_Ora_Tranzactie"] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div></body></html>