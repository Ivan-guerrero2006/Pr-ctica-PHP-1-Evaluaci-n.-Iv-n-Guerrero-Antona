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
    $telefono = $_POST["telefono"];
    $enseñanza = $_POST["Enseñanza"];
    $datos = $_POST["datos"];
    
    if ($_POST["matriculado"] == "on") {
        $matriculado = "está matriculado";
    } else {
        $matriculado = "no está matriculado";
    }
    
    $texto = "El alumno $nombre, con teléfono $telefono, $matriculado en un $enseñanza.";
    
    if ($datos == "pantalla") {
        echo "<p>$texto</p>";
    } else {
        $archivo = fopen("datos.txt", "a");
        fwrite($archivo, $texto . "\n");
        fclose($archivo);
        echo "<p>Datos guardados correctamente.</p>";
        echo '<a href="mostrardatos.php">Mostrar archivo</a>';
    }
    ?>
</body>
</html>