<?php
    require("connection-details.php");
?> 
<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <a href="index.php">Home</a> |
        <a href="create.php">Neuer Eintrag</a> |
        <a href="edit.php">Bearbeiten</a> |
        <a href="search.php">Suchen</a> |
        <a href="view.php">Drucken</a> ||
        <a href="create.php">Zur&uuml;ck</a>
        <hr>
        
        <?php

        $datum = $_POST['datum'];
        $aufgaben = $_POST['aufgaben'];
        $stunden = $_POST['stunden'];
		
		// Abteilung festlegen 
		$i = 0;
		foreach ($_POST['abteilung'] as $key => $value) {
			if ($i == 0) {
				$abteilung .= $value;
			}
			else {
				$abteilung .= ' und '.$value;
			}
			$i++;
		}
		
        // KW herausfinden
        $date = new DateTime($datum);
        $kw = $date->format("W");
        
        // Erste Null von KW entfernen
        $one = substr($kw, 0, 1);
        if( $one == 0 ) {
            $kw = substr( $kw, 1 );
        }
        
        // Jahr herausfinden
        $dateEins = new DateTime($datum);
        $jahr = $dateEins->format("Y");

        // Wochentag herausfinden
        $zeit = strtotime($datum);
        $wochentag = date("w", $zeit);


        // HIER geht's los!
        $pdo = new PDO('mysql:host=' . HOST . ';dbname=' . DB, USER, PASS);

        $statement2 = $pdo->prepare("SELECT * FROM berichte WHERE datum = ?");
        $statement2->execute(array($datum)); 
        $anzahl_beitraege = $statement2->rowCount();
        $datum2 = date("d.m.Y", strtotime($datum) );
		
        if( $anzahl_beitraege > 5 ){
            echo "FEHLER! Es gibt am ".$datum2." schon Beitr&auml;ge: <b>".$anzahl_beitraege."</b> gefunden!";    
        }
        else {
            if($datum != '' AND $aufgaben != '' AND $stunden != '' AND $abteilung != '') {
                $statement = $pdo->prepare("INSERT INTO berichte (wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche) VALUES (?, ?, ?, ?, ?, ?)");
                $statement->execute(array("$wochentag", "$datum", "$aufgaben", "$stunden", "$abteilung", "$kw")); 

                echo 'Dein Eintrag wurde erfolgreich erfasst! 
                <form method="post" action="bericht.php" name="schicksWeiter">
                <input type="hidden" name="kw-anzahl" value="'.$kw.'">
                <input type="hidden" name="jahr" value="'.$jahr.'">
                <input type="hidden" name="view" value="kw">
                </form>
                <a href="#" onclick="document.schicksWeiter.submit();">Direkt drucken?</a>
                <br><br>';
                
                echo '<a href="http://lucashahn.de/berichte/create.php">Einen neuen Eintrag verfassen?!</a>';
            }
            else {
                echo 'Du musst alle Felder ausf&uuml;llen, um einen Beitrag zu einzuschicken!<br><br>';
                echo '<a href="http://lucashahn.de/berichte/create.php">Versuche es nochmal!</a>';
            }
        }
        
        
        ?>
    </body>
</html>
