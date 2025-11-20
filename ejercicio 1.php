<?php
    $alto = $_REQUEST['Alto'];
    $ancho = $_REQUEST['Ancho'];
    echo "Alto: $alto<br>";
    echo "Ancho: $ancho<br><br>";
    for ($i=0;$i<intval(trim($alto));$i++){
        for ($j=0;$j<intval(trim($ancho));$j++){
            echo '* &nbsp;&nbsp;';
        }
        echo '<br>';
    }
    ?>