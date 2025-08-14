<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body style="font-size: 30px;">
    
    <a href="index.php">Home</a> |
    <a href="create.php">Neuer Eintrag</a> |
    <a href="edit.php">Bearbeiten</a> |
    <a href="view.php">Drucken</a>
    <hr>
    <h3>Was m&ouml;chtest du finden?</h3>
    <form action="search-action.php" method="post" name="search" id="search">
	    <input type="text" name="suchtext" width="50" placeholder="Suchtext" style="font-size: 30pt;"><br><br>
		<label>Kategorie:</label><br>
		<fieldset>
			<input type="radio" id="kat-datum" name="kategorie" value="Datum">
			<label for="kat-datum"> Datum</label> 
			<input type="radio" id="kat-aufgaben" name="kategorie" value="Aufgaben">
			<label for="kat-aufgaben"> Aufgaben</label>
			<input type="radio" id="kat-hrs" name="kategorie" value="Stunden">
			<label for="kat-hrs"> Stunden</label> 
			<input type="radio" id="kat-abteilung" name="kategorie" value="Abteilung">
			<label for="kat-abteilung"> Abteilung</label> 
			<input type="radio" id="kat-kw" name="kategorie" value="Kalenderwoche">
			<label for="kat-kw"> Kalenderwoche</label> 
		</fieldset><br><br>
	    <button type="submit" name="submit">Suchen</button>
	</form>
    </body>
</html>