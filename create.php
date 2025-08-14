<?php
    date_default_timezone_set("Europe/Berlin");
    $timestamp = time();
    $datum = date("Y-m-d",$timestamp);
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
        <a href="view.php">Drucken</a>
        <hr>
        <h3>Neuer Eintrag! - F&uuml;r welchen Tag?</h3>
        <div id="content">
            <form action="create2.php" method="post" id="formular">
                <table>
                    <tr>
                        <td style="font-size:20pt;">Datum:</td>
                        <td><input type="date" name="datum" value="<?php echo $datum; ?>" style="font-size:20pt;" autofocus></td>
                    </tr>
                </table>
                <br>
                <input type="submit" value="Eintragen!" name="submit">
            </form>
        </div>
    </body>
</html>