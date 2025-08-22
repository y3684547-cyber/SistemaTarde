<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Saludo</h1>
    <?php
     $nombre="Juan";
    saludar($nombre);
    $numero1="Paola";
    saludar($numero1);
//programar la funcion saludar
    function saludar($num){
        echo" Hola $num ,Bienvenido a mi pagina web!<br><br>"; 
    }
    ?>
</body>
</html>