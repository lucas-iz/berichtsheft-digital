<?php

$datum = $_POST['datum'];
$aufgaben = $_POST['aufgaben'];
$stunden = $_POST['stunden'];
$abteilung = implode(", ", $_POST['abteilung']);

?>

<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body style="font-size: 30px;">
    
    <a href="index.php">Home</a> |
    <a href="create.php">Neuer Eintrag</a> |
    <a href="search.php">Suchen</a> |
    <a href="view.php">Drucken</a>
    <hr>
    <h3>Was soll ge&auml;ndert werden?</h3>
    <table width="100%"><tr valign="middle"><td width="50%">
            <b>Datum:</b><br>
            <?php echo $datum; ?><br><br>
            <b>Aufgaben:</b><br>
            <?php echo $aufgaben; ?><br><br>
            <b>Stunden:</b><br>
            <?php echo $stunden; ?><br><br>
            <b>Abteilung:</b><br>
            <?php echo $abteilung; ?><br><br>
        
        <form action="edit3.php" method="POST">
            <input type="hidden" name="datum" value="$datum">
            <input type="hidden" name="aufgaben" value="$aufgaben">
            <input type="hidden" name="stunden" value="$stunden">
            <input type="hidden" name="abteilung" value="$abteilung">
            <input type="password" name="password">
            <input type="submit" value="&Auml;ndern!">
        </form>

    
        </td><td width="50%" align="center">
            <b><font size="6" color="red">Kontrolliere die Angaben und best&auml;tige mit dem Passwort die &Auml;nderung</font></b>
        </td></tr></table>
        
    </body>
</html>