<?php
class Cliente {
    private $Nombre;
    private $Nit;   
    private $Correo;

    public function __construct($Nombre=null, $Nit=null, $Correo=null) {
        $this->setNombre($Nombre);
        $this->setNit($Nit);
        $this->setCorreo($Correo);
    }

    public function setNombre($Nombre) {
        if (is_string($Nombre) && !empty(trim($Nombre)) && !ctype_digit($Nombre)) {
            $this->Nombre = $Nombre;
        } else {
            throw new Exception("El Nombre no debe contener solo números.");
        }
    }
    public function getNombre() {
        return $this->Nombre;
    }

    public function setNit($Nit) {
        if (!empty(trim($Nit)) && ctype_digit($Nit)) {
            $this->Nit = $Nit;
        } else {
            throw new Exception("El NIT debe contener solo números y no debe estar vacío.");
        }
    }
    public function getNit() {
        return $this->Nit;
    }

    public function setCorreo($Correo) {
        if (filter_var($Correo, FILTER_VALIDATE_EMAIL)) {
            $this->Correo = $Correo;
        } else {
            throw new Exception("Por favor, ingrese un correo electrónico válido.");
        }
    }
    public function getCorreo() {
        return $this->Correo;
    }

    public function MostrarCliente() {
        echo 'Nombre: ' . $this->Nombre . '<br>';
        echo 'NIT: ' . $this->Nit . '<br>';
        echo 'Correo: ' . $this->Correo . '<br>';
    }
}
?>


