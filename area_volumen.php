<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Área y Volumen</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Área y Volumen de Figuras</h2>

    <form method="POST">
        <h3>Rectángulo</h3>
        Base: <input type="number" name="base" step="0.01" required><br>
        Altura: <input type="number" name="altura" step="0.01" required><br>
        <button type="submit" name="calc_rect">Calcular</button>
    </form>

    <form method="POST">
        <h3>Cilindro</h3>
        Radio: <input type="number" name="radio" step="0.01" required><br>
        Altura: <input type="number" name="alt" step="0.01" required><br>
        <button type="submit" name="calc_cil">Calcular</button>
    </form>

    <?php
    if (isset($_POST["calc_rect"])) {
        $b = $_POST["base"];
        $h = $_POST["altura"];
        if ($b > 0 && $h > 0) {
            $area = $b * $h;
            $per = 2 * ($b + $h);
            echo "<p>Área del rectángulo: $area</p>";
            echo "<p>Perímetro del rectángulo: $per</p>";
        } else {
            echo "<p class='error'>Los valores deben ser positivos.</p>";
        }
    }

    if (isset($_POST["calc_cil"])) {
        $r = $_POST["radio"];
        $h = $_POST["alt"];
        if ($r > 0 && $h > 0) {
            $area = 2 * M_PI * $r * ($h + $r);
            $vol = M_PI * pow($r, 2) * $h;
            echo "<p>Área del cilindro: $area</p>";
            echo "<p>Volumen del cilindro: $vol</p>";
        } else {
            echo "<p class='error'>Los valores deben ser positivos.</p>";
        }
    }
    ?>
</body>
</html>