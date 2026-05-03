<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$bdo = getBDO();
$action = $_GET["action"] ?? "list";
$msg = $_GET["msg"] ?? "";

// CREATE
if ($action === "create" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cont = (int)$_POST["id_cont"];
    $suma    = (float)$_POST["suma"];
    $locatie = $bdo->escape($_POST["locatie"]);
    $status  = $bdo->escape($_POST["status"]);
    $bdo->execute("INSERT INTO TRANZACTII (ID_Cont, Data_Ora_Tranzactie, Suma, Locatie_IP_ATM, Status_Tranzactie)
                   VALUES ($id_cont, NOW(), $suma, '$locatie', '$status')");
    header("Location: tranzactii_crud.php?action=list&msg=created"); exit;
}

// UPDATE
if ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = (int)$_POST["id"];
    $status = $bdo->escape($_POST["status"]);
    $bdo->execute("UPDATE TRANZACTII SET Status_Tranzactie='$status' WHERE ID_Tranzactie=$id");
    header("Location: tranzactii_crud.php?action=list&msg=updated"); exit;
}

// DELETE
if ($action === "delete" && $_SESSION["rol"] === "Administrator") {
    $id = (int)$_GET["id"];
    $bdo->execute("DELETE FROM TRANZACTII WHERE ID_Tranzactie=$id
                   AND ID_Tranzactie NOT IN (SELECT ID_Tranzactie FROM INVESTIGATII_FRAUDA)");
    header("Location: tranzactii_crud.php?action=list&msg=deleted"); exit;
}

// READ
$tranzactii = $bdo->query("
    SELECT T.ID_Tranzactie, CONCAT(C.Nume,' ',C.Prenume) AS Client,
           C.Categorie_Risc, T.Suma, T.Locatie_IP_ATM,
           T.Status_Tranzactie, T.Data_Ora_Tranzactie
    FROM TRANZACTII T
    JOIN CONTURI_BANCARE CB ON T.ID_Cont = CB.ID_Cont
    JOIN CLIENTI C ON CB.ID_Client = C.ID_Client
    ORDER BY T.Data_Ora_Tranzactie DESC
");
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>CRUD Tranzactii</title>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f4f6f9;}
.header{background:#1A3A5C;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.header a{color:#adf;text-decoration:none;}
.container{padding:20px;}
.msg{padding:10px;margin-bottom:16px;border-radius:4px;background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.1);}
th{background:#1A3A5C;color:#fff;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:9px 12px;border-bottom:1px solid #eee;font-size:13px;}
tr:hover{background:#f0f8ff;}
.btn{padding:5px 12px;border:none;border-radius:4px;cursor:pointer;font-size:12px;text-decoration:none;display:inline-block;}
.btn-edit{background:#2E75B6;color:#fff;}
.btn-delete{background:#C0392B;color:#fff;}
.btn-new{background:#27AE60;color:#fff;padding:10px 20px;font-size:14px;margin-bottom:16px;display:inline-block;border-radius:4px;text-decoration:none;}
.badge-suspecta{background:#FADBD8;color:#C0392B;padding:3px 8px;border-radius:10px;font-size:11px;font-weight:bold;}
.badge-finalizata{background:#D5F5E3;color:#1E8449;padding:3px 8px;border-radius:10px;font-size:11px;}
.form-card{background:#fff;padding:24px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.1);max-width:500px;margin-bottom:20px;}
.form-card h3{color:#1A3A5C;margin-top:0;}
.form-group{margin-bottom:14px;}
label{display:block;font-size:13px;color:#444;margin-bottom:4px;}
input,select{width:100%;padding:9px;border:1px solid #ccc;border-radius:4px;font-size:13px;box-sizing:border-box;}
.btn-submit{background:#1A3A5C;color:#fff;padding:10px 24px;border:none;border-radius:4px;cursor:pointer;font-size:14px;}
</style></head><body>

<div class="header">
  <div style="display:flex;align-items:center;gap:24px;">
    <span style="font-weight:bold;">Gestiune Tranzactii – CRUD</span>
    <nav style="display:flex;gap:4px;">
      <a href="../frontend/dashboard.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Dashboard</a>
      <a href="../frontend/alerte.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Alerte</a>
      <a href="../frontend/dosare.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Dosare</a>
      <a href="../frontend/rapoarte.php" style="color:#fff;padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">Rapoarte</a>
      <a href="tranzactii_crud.php" style="color:#fff;background:rgba(255,255,255,0.2);padding:7px 14px;border-radius:4px;text-decoration:none;font-size:13px;">CRUD Tranzactii</a>
    </nav>
  </div>
  <span style="font-size:13px;">
    <?= $_SESSION["nume"] ?> | <?= $_SESSION["rol"] ?> |
    <a href="../auth/logout.php" style="color:#adf;">Iesire</a>
  </span>
</div>

<div class="container">

<?php if ($msg): ?>
<div class="msg">
  <?= $msg === "created" ? "Tranzactie adaugata cu succes!" :
     ($msg === "updated" ? "Status actualizat cu succes!" :
     ($msg === "deleted" ? "Tranzactie stearsa cu succes!" : "")) ?>
</div>
<?php endif; ?>

<?php if ($action === "list"): ?>

  <a href="?action=create" class="btn-new">+ Adauga Tranzactie Noua</a>

  <table>
    <tr>
      <th>ID</th><th>Client</th><th>Risc</th>
      <th>Suma (MDL)</th><th>Locatie</th><th>Status</th>
      <th>Data/Ora</th><th>Actiuni</th>
    </tr>
    <?php foreach($tranzactii as $r): ?>
    <tr>
      <td><?= $r["ID_Tranzactie"] ?></td>
      <td><?= htmlspecialchars($r["Client"]) ?></td>
      <td><?= $r["Categorie_Risc"] ?></td>
      <td><?= number_format($r["Suma"], 2) ?></td>
      <td><?= htmlspecialchars($r["Locatie_IP_ATM"]) ?></td>
      <td>
        <?php if($r["Status_Tranzactie"] === "Suspecta"): ?>
          <span class="badge-suspecta">Suspecta</span>
        <?php else: ?>
          <span class="badge-finalizata"><?= $r["Status_Tranzactie"] ?></span>
        <?php endif; ?>
      </td>
      <td><?= $r["Data_Ora_Tranzactie"] ?></td>
      <td>
        <a href="?action=edit&id=<?= $r["ID_Tranzactie"] ?>" class="btn btn-edit">Edit</a>
        <?php if($_SESSION["rol"] === "Administrator"): ?>
        <a href="?action=delete&id=<?= $r["ID_Tranzactie"] ?>"
           onclick="return confirm('Stergi tranzactia <?= $r["ID_Tranzactie"] ?>?')"
           class="btn btn-delete">Delete</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

<?php elseif ($action === "create"): ?>

  <div class="form-card">
    <h3>Adauga Tranzactie Noua</h3>
    <form method="POST" action="?action=create">
      <div class="form-group">
        <label>ID Cont bancar</label>
        <input type="number" name="id_cont" min="1" max="13" required placeholder="ex: 1">
      </div>
      <div class="form-group">
        <label>Suma (MDL)</label>
        <input type="number" name="suma" step="0.01" required placeholder="ex: 5000.00">
      </div>
      <div class="form-group">
        <label>Locatie / IP</label>
        <input type="text" name="locatie" required placeholder="ex: Chisinau (ATM)">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="Finalizata">Finalizata</option>
          <option value="Suspecta">Suspecta</option>
          <option value="Anulata">Anulata</option>
        </select>
      </div>
      <button type="submit" class="btn-submit">Salveaza</button>
      <a href="?action=list" style="margin-left:12px;color:#666;">Anuleaza</a>
    </form>
  </div>

<?php elseif ($action === "edit"): ?>

  <?php
  $id = (int)$_GET["id"];
  $row = $bdo->query("SELECT * FROM TRANZACTII WHERE ID_Tranzactie=$id");
  $t = $row[0];
  ?>
  <div class="form-card">
    <h3>Editeaza Tranzactia #<?= $id ?></h3>
    <form method="POST" action="?action=update">
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="form-group">
        <label>Suma curenta: <?= number_format($t["Suma"],2) ?> MDL</label>
      </div>
      <div class="form-group">
        <label>Locatie curenta: <?= htmlspecialchars($t["Locatie_IP_ATM"]) ?></label>
      </div>
      <div class="form-group">
        <label>Status nou</label>
        <select name="status">
          <option value="Finalizata" <?= $t["Status_Tranzactie"]==="Finalizata"?"selected":"" ?>>Finalizata</option>
          <option value="Suspecta"   <?= $t["Status_Tranzactie"]==="Suspecta"?"selected":"" ?>>Suspecta</option>
          <option value="Anulata"    <?= $t["Status_Tranzactie"]==="Anulata"?"selected":"" ?>>Anulata</option>
        </select>
      </div>
      <button type="submit" class="btn-submit">Actualizeaza</button>
      <a href="?action=list" style="margin-left:12px;color:#666;">Anuleaza</a>
    </form>
  </div>

<?php endif; ?>

</div></body></html>