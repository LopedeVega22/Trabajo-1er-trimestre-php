<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Contacto</title>
</head>
<body>
    <h1>Buscar Contacto</h1>
    <form action="" method="post">
        Nombre o teléfono a buscar: <input type="text" name="busqueda" required>
        <input type="submit" value="Buscar">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $busqueda = trim($_POST['busqueda']); // Nombre o teléfono a buscar
    $archivo = 'contactos.txt';

    if (file_exists($archivo)) {
        $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $resultados = [];
        $totalLineas = count($lineas);

        for ($i = 0; $i < $totalLineas; $i++) {
            $datos = explode(',', $lineas[$i]);
            // Comparar nombre y teléfono (ignora mayúsculas/minúsculas)
            if (stripos($datos[0], $busqueda) !== false || stripos($datos[2], $busqueda) !== false) {
                $resultados[] = $datos;
            }
        }

        if (count($resultados) > 0) {
            echo "<h2>Resultados encontrados:</h2>";
            echo "<ul>";
            $totalResultados = count($resultados);
            for ($j = 0; $j < $totalResultados; $j++) {
                echo "<li>Nombre: {$resultados[$j][0]}, Trabajo: {$resultados[$j][1]}, Teléfono: {$resultados[$j][2]}, Dirección: {$resultados[$j][3]}, Otras: {$resultados[$j][4]}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No se encontraron contactos con esos datos.</p>";
        }
    } else {
        echo "<p>No existe el archivo de contactos.</p>";
    }
}
?>

<!-- Enlace para volver a la agenda virtual -->
<p><a href="agendavirtual.php">Volver a la Agenda Virtual</a></p>

</body>
</html>