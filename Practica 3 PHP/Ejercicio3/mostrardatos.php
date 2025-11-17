<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $archivo = "datos.txt";
    
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        echo "<pre>$contenido</pre>";
    } else {
        echo "<p>El archivo no existe.</p>";
    }
    ?>
 
</body>
</html>