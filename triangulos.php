<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clasificación de Triángulos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Clasificación de Triángulos</h2>

    <form method="POST">
        Lado A: <input type="number" name="a" step="0.01" required><br>
        Lado B: <input type="number" name="b" step="0.01" required><br>
        Lado C: <input type="number" name="c" step="0.01" required><br>
        <button type="submit" name="calc">Clasificar</button>
    </form>

    <?php
    if (isset($_POST["calc"])) {
        $a = $_POST["a"];
        $b = $_POST["b"];
        $c = $_POST["c"];

        if ($a > 0 && $b > 0 && $c > 0) {
            if ($a + $b > $c && $a + $c > $b && $b + $c > $a) {
                if ($a == $b && $b == $c) {
                    $tipo = "Equilátero";
                } elseif ($a == $b || $a == $c || $b == $c) {
                    $tipo = "Isósceles";
                } else {
                    $tipo = "Escaleno";
                }
                echo "<p>El triángulo es: <strong>$tipo</strong></p>";
            } else {
                echo "<p class='error'>No cumple la desigualdad triangular.</p>";
            }
        } else {
            echo "<p class='error'>Todos los lados deben ser positivos.</p>";
        }
    }
    ?>
</body>
</html>