<?php 
    require("connection-details.php");

    $view = $_POST['view'];
    $kwAnzahl = $_POST['kw-anzahl'];
    $jahr = $_POST['jahr'];
    echo $vonDatum = $_POST['vonDatum'];
    echo $bisDatum = $_POST['bisDatum'];
    $nummerGegeben = $_POST['nummerGegeben'];
    $datumGegeben = $_POST['datumGegeben'];

    if($kwAnzahl < 10){
        $kwAnzahl = '0'.$kwAnzahl;
    }

    //$jahrKurz = substr($jahr,2); bei 2017 -> 17 / bei 2018 -> 18

    $a = '2017-07-31';
    $o = '2017-08-06';
    $nachweisNr = 1;
    
    if($view=='datum'){
        $datum = strtotime($datumGegeben);
        $calendarWeek = date('W', $datum);
        $year = substr($datumGegeben, 0, 4);
        
        $timestamp_montag = strtotime("{$year}-W{$calendarWeek}");
        $timestamp_sonntag = strtotime("{$year}-W{$calendarWeek}-7");
        $anfang = date("Y-m-d", $timestamp_montag);
        $ende = date("Y-m-d", $timestamp_sonntag);
        
        $date = new DateTime($anfang);
        $kalenderwoche = $date->format("W");
        
        while($a < $anfang) {
            $aa = new DateTime($a);
            $aa->add(new DateInterval('P7D'));
            $a = $aa->format('Y-m-d') . "\n";
            $oo = new DateTime($o);
            $oo->add(new DateInterval('P7D'));
            $o = $oo->format('Y-m-d') . "\n";

            $nachweisNr++;
        }
    }
    elseif($view=='kw'){
        $kalenderwoche = $kwAnzahl;
        $anfang = date("Y-m-d", strtotime("".$jahr."W".$kwAnzahl.""));
        $ende = date("Y-m-d", strtotime("".$jahr."-W".$kwAnzahl."-7"));
        
        while($a < $anfang) {
            $aa = new DateTime($a);
            $aa->add(new DateInterval('P7D'));
            $a = $aa->format('Y-m-d') . "\n";
            $oo = new DateTime($o);
            $oo->add(new DateInterval('P7D'));
            $o = $oo->format('Y-m-d') . "\n";

            $nachweisNr++;
        }
        
    }
    elseif($view=='nummer'){
        
        while($nachweisNr < $nummerGegeben) {
            
            $aa = new DateTime($a);
            $aa->add(new DateInterval('P7D'));
            $a = $aa->format('Y-m-d') . "\n";
            $anfang = $aa->format('Y-m-d') . "\n";
            $oo = new DateTime($o);
            $oo->add(new DateInterval('P7D'));
            $o = $oo->format('Y-m-d') . "\n";
            $ende = $oo->format('Y-m-d') . "\n";

            $nachweisNr++;
            
            $date = new DateTime($anfang);
            $kalenderwoche = $date->format("W");
        }
        
    }
    else {
        $anfang = "2017-09-04";
        $ende = "2017-09-10"; 
        $kalenderwoche = 'X';
    }

    $gesamtHRS = 0;

    $pdo = new PDO('mysql:host=' . HOST . ';dbname=' . DB, USER, PASS);

    $montag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE `wochentag` = '1' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $dienstag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '2' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $mittwoch = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '3' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $donnerstag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '4' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $freitag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '5' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $samstag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '6' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";
    $sonntag = "SELECT wochentag,datum,aufgaben,stunden,abteilung,kalenderwoche FROM berichte WHERE wochentag = '0' AND `datum` >= '".$anfang."' AND `datum` <= '".$ende."' ";

    if( $anfang >= '2017-08-01' AND $anfang <= '2018-07-31' ) {
        if( $ende <= '2018-07-31' ) {
            $azubiJahr = '1';      
        }
        else {
            $azubiJahr = '1/2';
        }
    }
    elseif( $anfang >= '2018-08-01' AND $anfang <= '2019-07-31' ) {
        if( $ende <= '2019-07-31' ) {
            $azubiJahr = '2';      
        }
        else {
            $azubiJahr = '2/3';
        }
    }
    elseif( $anfang >= '2019-08-01' AND $anfang <= '2020-07-31' ) {
        $azubiJahr = '3';
    }
    elseif( $anfang == '2017-07-31' ) {
        $azubiJahr = '1';
    }
    
    
    
    
?>
<html>
    <head>
        <title>Berichtsheft</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        
        <table width="1260" height="1782" id="outside-table">
        <tr>
        <td valign="top" height="210">

            <table width="100%">
                <tr>
                    <td valign="top" width="50%" id="kopf-links" align="center">
                        Ausbildungsnachweis <br>Nr. <?php echo $nachweisNr; ?>
                        <br><br>
                        <div id="leiste" align="center">
                            <a href="view.php">Zur&uuml;ck</a> | 
                            <a href="edit.php">Bearbeiten</a> | 
                            <a href="create.php">Neu</a> |
                            <a href="#" onclick="window.print()">Drucken</a>
                        </div>
                    </td>
                    <td id="kopf-rechts">
                        <b>Name: </b>Lucas Hahn <br><br>
                        <b>F&uuml;r die Woche vom: </b><?php echo date("d.m.Y", strtotime($anfang) ); ?> <b>bis: </b><?php echo date("d.m.Y", strtotime($ende) ); ?> <br><br>
                        <b>Ausbildungsjahr:</b> <?php echo $azubiJahr; ?> / <b>KW:</b> <?php echo $kalenderwoche ?>
                    </td>
                </tr>
            </table>

        </td></tr>
        <tr><td valign="top" height="1272">

            <table border="1" width="100%" height="100%">
                <tr height="50">
                    <td width="30"> &nbsp; </td>
                    <td id="first-row" width="642"> Ausgef&uuml;hrte T&auml;tigkeiten, Unterricht, usw. </td>
                    <td id="first-row" width="60"> Gesamt-<br>stunden </td>
                    <td id="first-row" width="22X"> Ausbildungsabteilung </td>
                </tr>
                <?php foreach ($pdo->query($montag) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Montag<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
                <?php foreach ($pdo->query($dienstag) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Dienstag<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
                <?php foreach ($pdo->query($mittwoch) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Mittwoch<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
                <?php foreach ($pdo->query($donnerstag) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Donnerstag<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
                <?php foreach ($pdo->query($freitag) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Freitag<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
                <?php foreach ($pdo->query($samstag) as $row) {
                    $gesamtHRS = $gesamtHRS + $row['stunden'];
                echo '<tr>
                    <td id="first-col"> Samstag<br>'.date("d.m.Y",strtotime($row['datum'])).' </td>
                    <td id="taten"> '.$row['aufgaben'].' </td>
                    <td id="groesser"> '.$row['stunden'].' </td>
                    <td id="groesser"> '.$row['abteilung'].' </td>
                </tr>';
                } ?>
            </table>
            <br><div width="100%" align="right"><font size="5"><b>Wochenstunden: </b><?php echo $gesamtHRS; ?></font></div>
        </td></tr>
        <tr><td valign="top" height="300">

            <table width="100%" height="100%">
                <tr>
                    <td id="unterschrift">
                            <br><br><br><br><br>
                        <hr>
                        <h4>Datum und Unterschrift des Auszubildenden</h4>
                    </td>
                    <td id="unterschrift">
                            <br><br><br><br><br>
                        <hr>
                        <h4>Datum und Unterschrift des Ausbilders</h4>
                    </td>
                </tr>
            </table>

        </td></tr></table>
</body>
</html>	
