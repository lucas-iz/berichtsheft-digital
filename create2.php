
<?php
    $tag = $_POST['datum'];

    $datum = DateTime::createFromFormat('Y-m-d', $tag)->format('d.m.Y');
    
?>

<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body style="font-size: 30px;"> 
        <a href="index.php">Home</a> |
        <a href="edit.php">Bearbeiten</a> |
        <a href="search.php">Suchen</a> |
        <a href="view.php">Drucken</a> || 
        <a href="create.php">Eingaben l&ouml;schen</a>
        <hr>
        <h3>Schreib was!</h3>
        <div id="content">
            <form action="eintragen.php" method="post" id="formular">
                <table>
                    <tr>
                        <td>Datum:</td>
                        <td><b><?php echo $datum; ?></b></td>
                        <input type="hidden" name="datum" value="<?php echo $tag; ?>">
                    </tr>
                    <tr>
                        <td>Stunden:</td>
                        <td><input type="number" name="stunden" min="0" max="10" step="0.25" autofocus></td>
                    </tr>
                    <tr>
                        <td>Aufgaben:</td>
                        <td><textarea rows="7" cols="50" name="aufgaben" form="formular"></textarea></td>
                    </tr>
                    <tr>
                        <td>Abteilung:</td>
                        <td>
							<fieldset>
								<table>
									<tr>
										<td>
											<input type="checkbox" name="abteilung[]" value="Werkstatt"> Werkstatt <br>
											<input type="checkbox" name="abteilung[]" value="Waschross"> Waschross <br>
											<input type="checkbox" name="abteilung[]" value="BBS-ROW"> BBS-ROW <br>
											<input type="checkbox" name="abteilung[]" value="FREI"> FREI <br>
											<input type="checkbox" name="abteilung[]" value="Fahren" checked> Fahren <br>
										</td>
										<td>
											<input type="checkbox" name="abteilung[]" value="Schulung"> Schulung <br>
											<input type="checkbox" name="abteilung[]" value="Ausw&auml;rts"> Ausw&auml;rts <br>
											<input type="checkbox" name="abteilung[]" value="B&uuml;ro"> B&uuml;ro <br>
											<input type="checkbox" name="abteilung[]" value="Ausw&auml;rts"> Hof <br>
										</td>
									</tr>
								</table>
							</fieldset>
						</td>
                    </tr>
                </table>
                <br>
                <input type="submit" value="Eintragen!" name="submit" style="font-size: 25px;">
            </form>
        </div>
    </body>
</html>