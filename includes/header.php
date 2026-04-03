<?php
session_start();

if (!isset($_SESSION['inicio'])) {
    $_SESSION['inicio'] = time();
}

$hora_inicio = $_SESSION['inicio'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proyecto PHP</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<script>
    // Hora de inicio desde PHP (en segundos)
    let inicio = <?php echo $hora_inicio; ?>;

    function actualizarTiempo() {
        let ahora = Math.floor(Date.now() / 1000); // tiempo actual en segundos

        let diferencia = ahora - inicio;

        let minutos = Math.floor(diferencia / 60);
        let segundos = diferencia % 60;

        // Formato hora actual
        let fecha = new Date();
        let hora = fecha.toLocaleTimeString();

        document.getElementById("hora_actual").innerText = hora;
        document.getElementById("tiempo_activo").innerText = minutos + " min " + segundos + " seg";
    }

    // Actualizar cada segundo
    setInterval(actualizarTiempo, 1000);

    // Ejecutar al inicio
    actualizarTiempo();
</script>
<body>

<div class="header">
    <h1>Proyecto PHP Dinámico</h1>
    
    <div class="session-bar">
        <p>Hora inicio: <strong><?php echo date("H:i:s", $hora_inicio); ?></strong></p>
        <p>Hora actual: <span id="hora_actual"></span></p>
        <p>Tiempo activo: <span id="tiempo_active"></span></p>
    </div>
</div>