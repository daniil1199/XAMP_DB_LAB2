<?php
// backend/dashboard_kpi.php – Calculeaza KPI-urile din BD operationala
require_once "../config/db.php";

function getKPI() {
    $bdo = getBDO();
    $kpi = $bdo->query("SELECT * FROM v_KPI_Dashboard");
    return $kpi[0];
}

function getAlerte() {
    $bdo = getBDO();
    return $bdo->query("SELECT * FROM v_Alerte_Active LIMIT 10");
}

function getDosareActive() {
    $bdo = getBDO();
    return $bdo->query("SELECT * FROM v_Dosare_Active");
}

function getDistributiaFraude() {
    $bdo = getBDO();
    return $bdo->query("
        SELECT TF.Denumire, COUNT(I.ID_Investigatie) AS Nr_Cazuri
        FROM TIPURI_FRAUDA TF
        LEFT JOIN INVESTIGATII_FRAUDA I ON TF.ID_Tip_Frauda = I.ID_Tip_Frauda
        GROUP BY TF.Denumire ORDER BY Nr_Cazuri DESC
    ");
}

function getEvolutiaLunara() {
    $bdo = getBDO();
    return $bdo->query("
        SELECT MONTH(Data_Ora_Tranzactie) AS Luna,
               COUNT(*) AS Total,
               SUM(CASE WHEN Status_Tranzactie='Suspecta' THEN 1 ELSE 0 END) AS Suspecte
        FROM TRANZACTII
        GROUP BY MONTH(Data_Ora_Tranzactie) ORDER BY Luna",
    );
}
?>
