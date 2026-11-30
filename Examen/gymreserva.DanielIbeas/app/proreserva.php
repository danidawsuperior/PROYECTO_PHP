<?php
require_once "modelo/AccesoDatos.php";

// REMPLAZAR Y COMPLETAR EL CÓDIGO

$mensajeError = "";
$codSocio = htmlspecialchars(($_POST['codigo_socio']));
$clase = htmlspecialchars($_POST['actividad']);
$plazasSocio = htmlspecialchars($_POST['plazas']);
$ac = AccesoDatos::initModelo();
$comprobarSocio = $ac->comprobarSocio($codSocio);
$verClases = $ac->verClases($clase);


/*
if (!isset($comprobarSocio) || $comprobarSocio == "") {
    // Manejar el caso en que no se reciban los datos esperados
    $mensajeError = "Error: Debe introducir un número de socio.";
    include_once ("vistas/verError.php");
}*/

if (!$comprobarSocio) {
    // Manejar el caso en que no existe el codigo de socio
    $mensajeError = "Error: No existe ningún socio asociado a ese código en el sistema.";
    include_once ("vistas/verError.php");
    die();
}


if(($verClases->plazas_libres) >= $plazasSocio){
    $decrementarPlazasClases = $ac->decrementarPlazasDisponibles($clase);
    
} else {
    // Manejar el caso en que no existe plazas en la actividad
    $mensajeError = "Error: No quedan plazas disponibles para esa actividad.";
    include_once ("vistas/verError.php");
    die();

}

if(($comprobarSocio->bloqueado) ){
     // Manejar el caso en que el socio este bloqueado
    $mensajeError = "Error: No puede acceder, usted está bloqueado.";
    include_once ("vistas/verError.php");
    die();
}



include_once("vistas/verReserva.php");
$aumentarAsistencia = $ac->aumentarAsistencia($codSocio);
