<?php
    date_default_timezone_set("Europe/Berlin");
    $timestamp = time();
    $datum = date("Y-m-d",$timestamp);

    // KW und Jahr herausfinden
    $date = new DateTime($datum);
    $kw = $date->format("W");
    $jahr = $date->format("Y");

    // Erste Null von KW entfernen
    $one = substr($kw, 0, 1);

    if( $one == 0 ) {
        $kw = substr( $kw, 1 );
    }
?>

<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
        <link rel="stylesheet" href="style2.css">
    </head>
    <body style="padding: 9px 8px 9px 8px">
        <a href="index.php">Home</a> |
        <a href="create.php">Neuer Eintrag</a> |
        <a href="edit.php">Bearbeiten</a> |
        <a href="search.php">Suchen</a>
        
        <hr>
        <h3>Welchen Bericht m&ouml;chtest du sehen?</h3>
        
        <form method="post" action="bericht.php">
  
          <h4>W&auml;hle wonach du suchen m&ouml;chtest!</h4>
          <div>
            <div>
              <input type="radio" name="view" value="kw" id="choice-kalenderwoche" required>
              <label for="choice-kalenderwoche">Kalenderwoche</label>

              <div class="reveal-if-active">
                <table>
                    <tr>
                        <th><label for="welche-kw">KW</label></th>
                        <td><input type="number" maxlength="2" name="kw-anzahl" value="<?php echo $kw; ?>" id="welche-kw" class="require-if-active" data-require-pair="#choice-kalenderwoche"></td>
                    </tr>
                    <tr>
                        <th>Jahr</th>
                        <td><input type="number" name="jahr" maxlength="4" value="<?php echo $jahr; ?>"></td>
                    </tr>
                </table>  
              </div>
            </div>

            <div>
              <input type="radio" name="view" value="nummer" id="choice-nummer">
              <label for="choice-nummer">Ausbildungsnachweis-Nr.</label>

              <div class="reveal-if-active">
                <table>
                    <tr>
                        <th><label for="welche-nummer">#</label></th>
                        <td><input type="number" maxlength="2" name="nummerGegeben" id="welche-nummer" class="require-if-active" data-require-pair="#choice-nummer"></td>
                    </tr>
                  </table>
              </div>
            </div>
              
            <div>
                <input type="radio" name="view" value="datum" id="choice-datum">
                <label for="choice-datum">Datum</label>

              <div class="reveal-if-active">
                <table>
                    <tr>
                        <th><label for="welches-datum">KW</label></th>
                        <td><input type="date" name="datumGegeben" min="2017-08-01" id="welches-datum" class="require-if-active" data-require-pair="#choice-datum"></td>
                    </tr>
                </table>  
              </div>
            </div>
          </div>

          <div>
            <input type="submit" value="Bericht anzeigen!">
          </div>

        </form>
        <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
        <script  src="java.js"></script>
        
    </body>
</html>