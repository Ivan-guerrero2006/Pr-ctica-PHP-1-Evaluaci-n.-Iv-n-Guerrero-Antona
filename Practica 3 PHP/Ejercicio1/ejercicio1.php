<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $alto = $_REQUEST['numero1'];
        $ancho = $_REQUEST['numero2'];
        print "<h1>Triángulo de asteriscos</h1>";
        print "Alto: ".$alto."<br><br>";
        print "Ancho: ".$ancho."<br><br>";
        for ($i = 1; $i <= $alto; $i++) {
            for ($j = 1; $j <= $ancho; $j++) {
                print "*";
            }
            print "<br>";
        } 
        print "</p>";
    ?>
</body>
</html>