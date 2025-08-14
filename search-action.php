<?php
	require("connection-details.php");

	$aufgabeLesen = $_POST['suchtext'];
	$kategorie = $_POST['kategorie'];
	$datenbank = 'berichte-SICHERUNG';
?>
<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body style="font-size: 30px;">
    
    <a href="index.php">Home</a> |
    <a href="create.php">Neuer Eintrag</a> |
    <a href="edit.php">Bearbeiten</a> |
    <a href="view.php">Drucken</a> || 
    <a href="edit.php">Eingaben l&ouml;schen</a>
    <hr>
    <!-- <h3>Suchergebnisse</h3> -->
    </html>
		    
		   <?php
			$pdo = new PDO('mysql:host=' . HOST . ';dbname=' . DB, USER, PASS);
		   $sql = "SELECT * FROM berichte WHERE ".$kategorie." LIKE '%".$aufgabeLesen."%' ORDER BY datum DESC";
		   	
		   $counter = $pdo -> prepare($sql);
		   $counter -> execute();
		   $count = $counter -> rowCount();
		    
		   $wochentag = array( "So", "Mo", "Di", "Mi", "Do", "Fr", "Sa" );
			
			echo $count." Ergebnisse f&uumlr <b><i>".$aufgabeLesen."</i></b><font size='3'>&nbsp; in der Kategorie <b><i>".$kategorie."</i></b>:</font><br><br>";
			echo '<a href="search.php" style="font-size: 20pt;">zur&uuml;ck zur Suche</a>';
			echo '<table width="100%" border="1">
				<tr>
					<th width="130px">Datum</th>
					<th>Aufgaben</th>
					<th>Hrs</th>
					<th>Abteilung</th>
					<th>KW</th>
				</tr>';
			foreach ($pdo -> query($sql) as $row) {
				echo '<tr>';
				echo '<td>'.$wochentag[$row['wochentag']].', '.date("d.m.Y",strtotime($row['datum'])).'</td>';
			 	echo '<td>'.$row['aufgaben'].'</td>';
			 	echo '<td>'.$row['stunden'].'</td>';
			   	echo '<td>'.$row['abteilung'].'</td>';
			   	echo '<td>'.$row['kalenderwoche'].'</td>';
			   	echo '</tr>';
			}
			echo '</table>';
		
			?>
		    
	<html></form>
    </body>
</html>