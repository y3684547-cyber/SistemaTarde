<?php
class persona {
    //Atributos
private $nombre;
private $telefono;   
private $edad;
// Metodos construtor
public function __construct($nombre=null,$telefono=null,$edad=null){
    $this->setNombre($nombre);
    $this->setTelefono($telefono);
    $this->setEdad($edad);
}
//Metodos set y get
public function setNombre($nombre){
    if (is_string($nombre)&& !empty(trim($nombre)) &&!ctype_digit($nombre)){
        $this->nombre =$nombre;
}
else{
    throw new Exception("El Nombre no debe estar con solo numeros." );
}

}
public function getNombre(){
    return $this->nombre;
}
public function setTelefono($telefono){
    if(!empty(trim($telefono))&& ctype_digit($telefono)){
    }else{
        throw new Exception("El Telefono debe contener solo numeros y no debe estar vacio.");
    }
}
public function getTelefono(){
    return $this->telefono;
}

public function setEdad($edad){
    if(is_numeric($edad)&&($edad>0)){
        $this->edad=$edad;
    }else{
        throw new Exception("La edad no puede ser numero Negativo.");
    }
}
public function getEdad(){
    return $this->edad;
}
//mostrar datos en la pantalla
public function mostrarPersona(){
echo'Nombre:'.$this->nombre.'<br>';
echo'Telefono:'.$this->telefono.'<br>';
echo'Edad:'.$this->edad.'<br>';
}
public function EsMayorEdad(){
    if($this->edad>18){
        echo("Es Mayor de Edad!!!!");
    }
    else{
        echo("Es Menor de Edad!!!");
    }
}
}
?>