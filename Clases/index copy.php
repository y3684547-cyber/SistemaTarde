<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<h1>Formulario Persona</h1>
<form action=""method="POST">
    <label for="">Nombre</label>
    <input type="text"name="nombre"required>

    <label for="">Telefono</label>
    <input type="text"name="telefono"required>

    <label for="">Edad</label>
    <input type="number"name="edad"required>

    <input type="submit"value="Enviar Datos">
</form>

<?php
include 'persona.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre=($_POST["nombre"]);
    $telefono=($_POST["telefono"]);
    $edad=($_POST["edad"]);
try{
    $persona1=new persona($nombre,$telefono,$edad);
    echo "<br>";
    echo "<div class='resultado'>";
        $persona1->MostrarPersona();
    echo "</div>";
}
catch(Exception $error){
    echo $error->getMessage();
}
}

?>
</body>
</html>
