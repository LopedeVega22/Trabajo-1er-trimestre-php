<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Agenda Virtual PHP</h3>
    <h1>Contactos</h1>
    <p>Para guardar presione el boton</p>
    <form action="agendavirtual.php" method="post">
        Nombre:<input type="text" name="nombre" required><br>
        Trabajo:<input type="text" name="trabajo"><br>
        Telefono:<input type="text" name="telefono"><br>
        Direccion:<input type="text" name="direccion"><br>
        Otras:<input type="text" name="otras"><br>
        <input type="submit"><input type="reset">
    </form><br>
    <a href="contactos.php">Mostrar contactos</a>
    <a href="Busqueda.php">Buscar contacto</a>
    <?php
        $nombre = $_POST['nombre'];
        $trabajo = $_POST['trabajo'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $otras = $_POST['otras'];

        $archivo = 'contactos.txt';

        if (!file_exists($archivo)) {
            $nuevo = fopen($archivo, 'w');
            fclose($nuevo);
        }

        $file = fopen($archivo, 'a');
        fwrite($file, "$nombre,$trabajo,$telefono,$direccion,$otras" . PHP_EOL);
        fclose($file);
    ?>
</body>
</html>
