<?php
$salida= $_POST['salida'];
$nombre= $_POST['nombre'];
$matricula = $_POST['matricula'];
$telefono = $_POST['telefono'];
$archivo= 'datos.txt';
$ense= $_POST['ense'];
if($salida=='a'){
    if($matricula){
        print 'El alumno '. $nombre. ' ,con telefono '. $telefono. ' ,está matriculado en '. $ense;
    }
    else{
        print 'El alumno '. $nombre. ' ,con telefono '. $telefono. ' aún no esta matriculado.';
    }
}
else{
   $archivo = 'datos.txt';
    if (!file_exists($archivo)){
        fopen($archivo, 'w');
    }
    $file = fopen($archivo, 'a');
    if($matricula){
        fwrite($file, "$nombre,$telefono,matriculado,$ense". PHP_EOL);
    }
    else{
        fwrite($file, "$nombre,$telefono,no matriculado". PHP_EOL);
    }
    fclose($file);
    echo "<a href='mostrardatos.php'>mostrar datos </a>";
}
?>