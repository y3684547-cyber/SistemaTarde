<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>FuncionSuma</h1>
    <?php
    $numero1=80;
    $numero2=15;
    sumar(80,15);
    restar(80,15);
    multiplicacion($numero1,$numero2);
    division($numero1,$numero2);
    function sumar($numero1,$numero2){
            //$numero1=80;
            //$numero2=15;
            $resultado=$numero1+$numero2;
            echo "La suma es:$resultado<br>";
    }
    function restar($num1,$num2){
            //$num1=80;
            //$num2=15;
            $resultado=$num1-$num2;
            echo "La resta es:$resultado<br>";
    }
    function multiplicacion($numero1,$numero2)
    {
        $resultado=$numero1*$numero2;
            echo "La multiplicacion es:$resultado<br>";
        
    }
    function division($numero1,$numero2)
    {
        $resultado=$numero1/$numero2;
            echo "La division es:$resultado<br>";
    }
    ?>
</body>
</html>