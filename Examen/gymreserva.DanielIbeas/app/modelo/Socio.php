<?php
class Socio
{
    private int $codigo_socio;
    private string $nombre;
    private int $contador_asistencias;
    private int $bloqueado;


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
