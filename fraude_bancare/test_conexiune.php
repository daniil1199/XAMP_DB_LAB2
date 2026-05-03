<?php
require_once "db_connection.php";

$db = new Database();

$clienti_risc = $db->query("SELECT * FROM v_Profil_Client WHERE Scor_Risc_Calc > 70");

echo "<h2>Clienti cu risc ridicat:</h2>";
echo "<table border=1><tr><th>Nume</th><th>Ocupatie</th><th>Scor Risc</th></tr>";
foreach ($clienti_risc as $row) {
    echo "<tr>",
         "<td>" . htmlspecialchars($row["Nume_Complet"]) . "</td>",
         "<td>" . htmlspecialchars($row["Ocupatie"])    . "</td>",
         "<td>" . $row["Scor_Risc_Calc"]               . "</td>",
         "</tr>";
}
echo "</table>";

$kpi = $db->query("SELECT * FROM v_KPI_Dashboard");
echo "<h2>KPI Dashboard:</h2><pre>";
print_r($kpi[0]);
echo "</pre>";
?>
```

Salvează ca `C:\xampp\htdocs\fraude_bancare\test_conexiune.php`

---

**Pasul 4 – Testează în browser**

Asigură-te că Apache rulează în XAMPP → deschide browser → accesează:
```
http://localhost/fraude_bancare/test_conexiune.php