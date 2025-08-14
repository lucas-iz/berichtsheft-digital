<?php 
require("connection-details.php");

$datum = $_POST['datum'];
$aufgaben = $_POST['aufgaben'];
$stunden = $_POST['stunden'];
$abteilung = $_POST['abteilung'];
$password = $_POST['password'];
    

if($password == EDIT_PASSWORD) {
    $pdo = new PDO('mysql:host=' . HOST . ';dbname=' . DB, USER, PASS);
    $statement = $pdo->prepare("UPDATE berichte SET aufgaben = :aufgaben_neu, stunden = :stunden_neu, abteilung = :abteilung_neu WHERE datum = :datum_set");
    $statement->execute(array('aufgaben_neu' => '$aufgaben', 'stunden_neu' => '$stunden', 'abteilung_neu' => '$abteilung', 'datum_set' => '$datum'));

    echo "Die Daten wurden erfolgreich ge&auml;ndert!";
}
else {
    echo "Das Passwort war nicht korrekt!";
}
        
?>