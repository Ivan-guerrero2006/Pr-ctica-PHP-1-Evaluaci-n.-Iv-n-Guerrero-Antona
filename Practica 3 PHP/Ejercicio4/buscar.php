<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nombreBuscado = $_GET["nombre"];
    $archivo = fopen("agenda.txt", "r");
    $encontrado = false;
 
    echo "<h2>Resultado de búsqueda</h2>";
 
    while (!feof($archivo)) {
        $linea = fgets($archivo);
        $datos = explode(" ", $linea);
 
        // Comprobamos si el nombre coincide exactamente
        if (trim($datos[0]) == $nombreBuscado) {

            echo "Contacto: " . $linea;
            $encontrado = true;
            break;
        }
    }
    fclose($archivo);
 
    if (!$encontrado) {
        echo "<p>Contacto no encontrado.</p>";
    }
?>
</body>
</html>