<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
 
    $nombre = $_POST["nombre"];
    $trabajo = $_POST["trabajo"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccicon"];
    $otras = $_POST["otras"];
 
    $linea = $nombre . " " . $trabajo . " " . $telefono . " " . $direccion . " " . $otras . "\n";
 
 
    $archivo = fopen("agenda.txt", "a");
    fwrite($archivo, $linea);
    fclose($archivo);
 
 
    echo "<h2>Contacto dado de alta correctamente</h2>";
    echo "Contacto: " . $linea;
?>
</body>
</html>