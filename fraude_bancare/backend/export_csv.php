<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$bdo = getBDO();
$tip = $_GET["tip"] ?? "alerte";

if ($tip === "alerte") {
    $data = $bdo->query("
        SELECT T.ID_Tranzactie, CONCAT(C.Nume,' ',C.Prenume) AS Client,
               C.Categorie_Risc, T.Suma, T.Locatie_IP_ATM,
               T.Status_Tranzactie, T.Data_Ora_Tranzactie
        FROM TRANZACTII T
        JOIN CONTURI_BANCARE CB ON T.ID_Cont=CB.ID_Cont
        JOIN CLIENTI C ON CB.ID_Client=C.ID_Client
        WHERE T.Status_Tranzactie='Suspecta'
        ORDER BY T.Suma DESC
    ");
    $filename = "alerte_suspecte_".date("Y-m-d").".csv";
} else {
    $data = $bdo->query("SELECT Status_Tranzactie, COUNT(*) AS Nr, ROUND(SUM(Suma),2) AS Total FROM TRANZACTII GROUP BY Status_Tranzactie");
    $filename = "kpi1_expunere_".date("Y-m-d").".csv";
}

header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=$filename");

$out = fopen("php://output", "w");
if (!empty($data)) {
    fputcsv($out, array_keys($data[0]));
    foreach ($data as $row) fputcsv($out, $row);
}
fclose($out);
exit;
?>