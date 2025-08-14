<?php
// Code-Schnipsel //


// Wochentage - Von Datum zu Zahl
$zeit = strtotime("2017-09-08");
echo $zahl = date("w", $zeit);

// Wochentage - Von Zahl zu Word
$wochentage = array("Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag");
echo $wochentage[$zahl];

// Datum zu Kalenderwoche
$date = new DateTime("2012-09-09");
$kw = $date->format("W");

// Datum zu Jahr
$date = new DateTime("2012-09-09");
$jahr = $date->format("Y");

// Datenbank - Verbindung
$pdo = new PDO('mysql:host=localhost;dbname=datenbank', 'username', 'password');
$sql = "SELECT spalten FROM tabelle WHERE bedingung";

// Datenbank - Abrufen aller Zeilen mit erfüllter bedingung
foreach ($pdo->query($sql) as $row) {
    echo $row['spalte1'], $row['spalte2'];
}

// Datenbank - Eintrag hinzufügen
$statement = $pdo->prepare("INSERT INTO tabelle (spalte1, spalte2, splate3) VALUES ("$spalte1", ?, ?)");
$statement->execute(array('wert1', 'wert2', 'wert3')); 

?>