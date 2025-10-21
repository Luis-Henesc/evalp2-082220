<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Bienvenido <?= $_SESSION["usuario"] ?></h2>
    <a href="area_volumen.php">Cálculo de área y volumen</a><br>
    <a href="triangulos.php">Clasificación de triángulos</a><br>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>