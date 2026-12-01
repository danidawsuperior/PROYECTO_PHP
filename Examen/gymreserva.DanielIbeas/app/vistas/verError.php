<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error en la Reserva</title>
     <link rel="stylesheet" href="../estilos.css">
    
</head>
<body>
    <div class="container">
        <img src="../logo.png"  class="logo-img">
        <h2>ERROR AL RESERVA TU CLASE</h2>
        <?=  $mensajeError ?>
    <!-- COMPLETAR INDICAR MENSAJE DE ERROR -->
    <!-- Forma correcta de hacer un botón que vuelva a la ventana anterior
      <button onclick="window.history.back()"> Volver</button> -->
    
    <div class="button-group">
        <a href="../index.html" >Volver al inicio</a>
    </div>

</body>
</html>