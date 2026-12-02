<?php
//Seri mejor ponerlo en accesoDatos y en proreserva
if (isset($_COOKIE['consultas'])) {
    $mensajeError = "Lo sentimos, solo se puede realizar una actualización por dia";
} else {
    setcookie("consultas", date("d/m/Y"), time() + 3600 * 24);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Error en la Reserva</title>
    <link rel="stylesheet" href="../estilos.css">

</head>

<body>
    <div class="container">
        <img src="../logo.png" class="logo-img">
        <h2>ACTIVIDAD RESERVADA </h2>

        <!-- COMPLETAR  DATOS DE LA RESERVA -->
        Muchas gracias <b><?= $comprobarSocio->nombre ?></b><BR>
        Se ha reservador su clase <b><?= $verClases->actividad ?></b><br>
        En la sala <b><?= $verClases->instalacion ?></b><br>

        <button onclick="window.history.back()"> Volver</button> 

</body>

</html>