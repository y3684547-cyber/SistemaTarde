<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h1>Plantilla de Sueldo</h1>
    <form action="" method="POST">
        <label for="nombre">Ingrese su Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>
        <label for="sueldoBasico">Sueldo Básico:</label>
        <input type="number" id="sueldoBasico" name="sueldoBasico" required>
        <br><br>
        <label for="bonificacion">Bonificación:</label>
        <input type="number" id="bonificacion" name="bonificacion" required>
        <br><br>
        <input type="submit" value="Calcular Sueldo">
        <input type="button" value="Limpiar" onclick="window.location.href=window.location.href;">
        <br><br>
    </form>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $sueldoBasico = $_POST['sueldoBasico'];
        $bonificacion = $_POST['bonificacion'];
            if($sueldoBasico < 0 || $sueldoBasico > 10000 || $bonificacion < 0 || $bonificacion > 10000) {
   
   
                echo "Error: El sueldo básico y la bonificación deben estar entre 0 y 10.000";
            exit;

            }else{
            calcularSueldo($nombre, $sueldoBasico, $bonificacion);
            }
        }
        else {
            $sueldoBasico = 0;
            $bonificacion = 0;
            $nombre = "Desconocido";
        }

        function calcularSueldo($nombre, $sueldoBasico, $bonificacion) {
            $descuentoAFP = $sueldoBasico * 0.13;
            $sueldoTotal = $sueldoBasico + $bonificacion - $descuentoAFP;
            echo "Nombre del Empleado: $nombre<br>";
            echo "Sueldo Básico: $sueldoBasico<br>";
            echo "Bonificación: $bonificacion<br>";
            echo "Descuento AFP (13%): $descuentoAFP<br>";
            echo "Sueldo Total: $sueldoTotal<br>";
        }
    ?>
</body>
</html>