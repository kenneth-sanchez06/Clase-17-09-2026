<?php
session_start();
$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="color:green;">Eres mayor de edad, puedes pasar <?php echo $nombre; ?></h1>
    <p>Felicidades, eres mayor de edad.</p>
    <p><a href="index.html">Volver al formulario</a></p>
</body>
</html>