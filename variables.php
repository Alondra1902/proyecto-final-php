<?php include 'includes/header.php'; ?>
<?php include 'includes/menu.php'; ?>

<main>
         class="contenido">
    <h2>Variables en PHP</h2>

    <?php
    // Definición de variables
    $nombre = "Cesar";
    $edad = 21;
    $altura = 1.60;
    $activo = true;
    $colores = ["rojo", "verde", "azul"];

    function saludar($nombre) {
        return "Hola $nombre";
    }
    ?>

    <div class="card-container">
        <div class="quick-card">
            <div class="card-icon">👤</div>
            <h3>Datos del Alumno</h3>
            <p><strong>Nombre:</strong> <?php echo $nombre; ?> 
                <small style="background: #e3f2fd; color: #1976d2; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">string</small></p>
            <p><strong>Edad:</strong> <?php echo $edad; ?> años 
                <small style="background: #fff3e0; color: #e65100; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">int</small></p>
            <p><strong>Estatura:</strong> <?php echo $altura; ?> m 
                <small style="background: #f1f8e9; color: #33691e; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">float</small></p>
            <p><strong>Estado:</strong> <?php echo $activo ? "Activo" : "Inactivo"; ?> 
                <small style="background: #f3e5f5; color: #7b1fa2; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">boolean</small></p>
        </div>

        <div class="quick-card">
            <div class="card-icon">⚙️</div>
            <h3>Funciones y Cálculos</h3>
            <p><strong>Saludo:</strong> <?php echo saludar($nombre); ?> 
                <small style="background: #e3f2fd; color: #1976d2; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">string (return)</small></p>
            <p><strong>Elementos en Array:</strong> <?php echo count($colores); ?> colores 
                <small style="background: #efebe9; color: #4e342e; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">array / int</small></p>
            <p><strong>Fecha actual:</strong> <?php echo date("d/m/Y"); ?> 
                <small style="background: #fff3e0; color: #e65100; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">date()</small></p>
            
            <div class="nota-tecnica" style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
                <p><small>💡 <strong>Nota técnica:</strong> Se utilizó <code>count()</code> para medir el arreglo y una función personalizada para el saludo.</small></p>
            </div>
        </div>
    </div>
</div>
</main>

<?php include 'includes/footer.php'; ?>