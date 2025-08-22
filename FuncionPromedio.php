<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Notas Finales</h1>
    <form method="POST"action="">
    
    <label for="nota1">Nombre:</label>
     <input type="text"name="nombre"required>
     <br><br>
    <label for="nota1">Nota1:</label>
     <input type="number"id="nota1"name="nota1"required>
     <br><br>
    <label for="notas">Nota2:</label>
     <input type="number"id="nota2"name="nota2"required>
     <br><br>
     <label for="nota">Nota3:</label>
     <input type="number"id="nota2"name="nota3"required>

     <input type="submit" value="Calcular nota final">
     <input type="reset" value="Limpiar">
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $nota1 = $_POST['nota1'];
        $nota2 = $_POST['nota2'];
        $nota3 =  $_POST["nota3"];
        if($nota1<0||$nota1>100||$nota2<0||$nota2>100||$nota3<0||$nota3>100){
        echo"Por Favor,ingresar valores numericos validos.";
        exit;
    }
    else{
    CalcularNotaFinal($nota1,$nota2,$nota3);
    }
    }else{
        $nota1=0;
        $nota2=0;
        $nota3=0;
    }
    function CalcularNotaFinal($nota1,$nota2,$nota3){
        $resultado=($nota1+$nota2+$nota3)/3;
        echo"La nota Final es:$resultado<br>";
        if($resultado>=61){
            echo"Felicidades Has aprobado el curso.";
        }
        else{
            echo"Lo siento no has aprobado el curso.";
        }
    }
    ?>
</body>
</html>