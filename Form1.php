<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Formulario</h1>
    <form action="" method="post">
        <input type="texto" name="Nombre">
        <input type="submit"value="Enviar">
    </form>
    <?php
        $Nombre=$_POST["Nombre"];
        echo"Hola,me llamo $Nombre";
    ?>
</body>
</html>