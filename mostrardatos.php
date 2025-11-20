<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
<h1>Lista de Correos</h1>
<?php
    $archivo = 'datos.txt';
    //Leer el contenido del archivo y mostrarlo
    $contenido = file_get_contents($archivo);
    echo "<pre>" . $contenido . "</pre>";
?>
</body>
</html>