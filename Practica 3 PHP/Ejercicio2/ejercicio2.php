<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $total = 0;
        $numero = 5;
        print "<h2>Jugador 1</h2>\n";
        for ($i = 0; $i < $numero; $i++) {
            $dado = rand(1,6);
            print "<img src ='/ejercicios/Ejercicios tema 2/img/$dado.jpg' height='140'>";
            $total1 = $total1 + $dado;
        } 
        print "<h2>Jugador 2</h2>\n";
        for ($i = 0; $i < $numero; $i++) {
            $dado = rand(1,6);
            print "<img src ='/ejercicios/Ejercicios tema 2/img/$dado.jpg' height='140'>";
            $total2 = $total2 + $dado;
        } 
        print "<h2>Resultado</h2>\n";
        if ($total1 > $total2) {
            print "<br><p>En conjunto, ha ganado el jugador 1 con $total1 puntos</p>";
        }
        else {
            print "<br><p>En conjunto, ha ganado el jugador 2 con $total2 puntos</p>";
        }
    ?>
</body>
</html>