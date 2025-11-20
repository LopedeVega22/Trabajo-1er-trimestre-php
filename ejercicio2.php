<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
</head>
<body>
    <?php
    $dado11=rand(1,6);
    $dado12=rand(1,6);
    $dado13=rand(1,6);
    $dado14=rand(1,6);
    $dado15=rand(1,6);
    $dado21=rand(1,6);
    $dado22=rand(1,6);
    $dado23=rand(1,6);
    $dado24=rand(1,6);
    $dado25=rand(1,6);
    echo "<h3>Jugador 1</h3> <img src='../img/$dado11.jpg' height=100><img src='../img/$dado12.jpg' height=100><img src='../img/$dado13.jpg' height=100><img src='../img/$dado14.jpg' height=100><img src='../img/$dado15.jpg' height=100>";
    echo "<h3>Jugador 2</h3> <img src='../img/$dado21.jpg' height=100><img src='../img/$dado22.jpg' height=100><img src='../img/$dado23.jpg' height=100><img src='../img/$dado24.jpg' height=100><img src='../img/$dado25.jpg' height=100>";
    $jugador1= $dado11 + $dado12 + $dado13 + $dado14 + $dado15;
    $jugador2 = $dado21 + $dado22 + $dado23 + $dado24 + $dado25;
    if ($jugador1<$jugador2){
        echo "<br><br>En conjunto, ha ganado el jugador <b>2<b>";
    }
    elseif ($jugador2<$jugador1){
        echo "<br><br>En conjunto, ha ganado el jugador <b>1<b>";
    }
    else {
        echo "<br><br><b>Ambos jugadores tienen la misma puntuacion<b>";
    }
    ?>
</body>
</html>