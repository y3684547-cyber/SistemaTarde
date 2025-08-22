<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Cliente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Formulario Cliente</h1>
<form action="" method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Nit</label>
    <input type="number" name="nit" required>

    <label>Correo</label>
    <input type="email" name="correo" required>

    <input type="submit" value="Enviar Datos">
</form>

<?php
include 'Cliente.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Nombre = $_POST["nombre"];
    $Nit = $_POST["nit"];
    $Correo = $_POST["correo"];

    try {
        $cliente1 = new Cliente($Nombre, $Nit, $Correo);
        echo "<br><div class='resultado'>";
        $cliente1->MostrarCliente();
        echo "</div>";
    } catch (Exception $error) {
        echo $error->getMessage();
    }
}
?>
</body>
</html>
