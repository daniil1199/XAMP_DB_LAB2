<?php
// auth/login.php – Autentificare cu verificare rol
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $parola   = md5(trim($_POST["parola"]));
    $db       = getAUTH();
    $username_safe = $db->escape($username);

    $result = $db->query("
        SELECT U.*, R.Denumire_Rol
        FROM UTILIZATORI U
        JOIN ROLURI R ON U.ID_Rol = R.ID_Rol
        WHERE U.Username = '$username_safe'
          AND U.Parola_Hash = '$parola'
          AND U.Activ = 1
    ");

    if (count($result) === 1) {
        $_SESSION["user_id"]   = $result[0]["ID_User"];
        $_SESSION["username"]  = $result[0]["Username"];
        $_SESSION["rol"]       = $result[0]["Denumire_Rol"];
        $_SESSION["nume"]      = $result[0]["Nume_Complet"];
        $db->execute("UPDATE UTILIZATORI SET Ultima_Autentificare=NOW() WHERE ID_User=".$result[0]["ID_User"]);
        header("Location: ../frontend/dashboard.php");
        exit;
    } else {
        $eroare = "Username sau parola incorecta!";
    }
}
?>
<!DOCTYPE html><html lang="ro"><head>
<meta charset="UTF-8"><title>Login – Sistem Antifraud</title>
<style>
body{font-family:Arial,sans-serif;background:#1A3A5C;display:flex;
     justify-content:center;align-items:center;height:100vh;margin:0;}
.card{background:#fff;padding:40px;border-radius:10px;width:360px;}
h2{color:#1A3A5C;text-align:center;margin-bottom:24px;}
input{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px;box-sizing:border-box;}
button{width:100%;padding:12px;background:#2E75B6;color:#fff;border:none;
       border-radius:4px;font-size:15px;cursor:pointer;}
.error{color:red;text-align:center;margin-bottom:10px;}
</style></head><body>
<div class="card">
  <h2>Sistem Antifraud Bancar</h2>
  <?php if(isset($eroare)) echo "<p class=error>$eroare</p>"; ?>
  <form method="POST">
    <input type="text"     name="username" placeholder="Username" required>
    <input type="password" name="parola"   placeholder="Parola"   required>
    <button type="submit">Autentificare</button>
  </form>
</div></body></html>
