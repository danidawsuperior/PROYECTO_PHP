<?php
class Clase
{
    private int $codigo_clase;
    private string $actividad;
    private string $instalacion;
    private float $precio_sesion;
    private int $plazas_libres;

    
    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        } else {
            return "Atributo ERROR";
        }
    }

    public function __set(string $name, $value)
    {
        if (property_exists($this, $name)) {
            $this->$name = $value;
        } else {
            throw new Exception(" SET error de atributo");
        }
    }
}
