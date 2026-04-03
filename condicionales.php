<?php
include("includes/header.php");
include("includes/menu.php");
?>

<div class="contenido">
    <h2>Estructuras de Control: Condicionales</h2>

    <?php
    // Variables de prueba para las condiciones
    $numero = 10;
    $dia = "Lunes";
    $hora = date("H"); // Obtiene la hora actual (00 a 23)
    ?>

    <div class="card-container">
        <div class="quick-card">
            <div class="card-icon">🔢</div>
            <h3>Comparación Numérica</h3>
            <p><strong>Valor:</strong> <?php echo $numero; ?></p>
            <p><strong>Resultado:</strong> 
                <?php 
                if ($numero > 10) {
                    echo "Es mayor a 10";
                } elseif ($numero == 10) {
                    echo "Es igual a 10";
                } else {
                    echo "Es menor a 10";
                }
                ?>
            </p>
            <small style="background: #e3f2fd; color: #1976d2; padding: 2px 6px; border-radius: 4px; align-self: flex-start; margin-top: 10px;">if / else</small>
        </div>

        <div class="quick-card">
            <div class="card-icon">📅</div>
            <h3>Estado del Día</h3>
            <p><strong>Hoy es:</strong> <?php echo $dia; ?></p>
            <p><strong>Mensaje:</strong> 
                <?php 
                if ($dia == "Lunes") {
                    echo "Inicio de semana";
                } else {
                    echo "Día laboral";
                }
                ?>
            </p>
        </div>

        <div class="quick-card">
            <div class="card-icon">☀️</div>
            <h3>Saludo por Horario</h3>
            <p><strong>Hora:</strong> <?php echo $hora; ?>:00</p>
            <p><strong>Saludo:</strong> 
                <?php 
                if ($hora < 12) {
                    echo "¡Buenos días!";
                } elseif ($hora < 19) {
                    echo "¡Buenas tardes!";
                } else {
                    echo "¡Buenas noches!";
                }
                ?>
            </p>
            <small style="background: #fff3e0; color: #e65100; padding: 2px 6px; border-radius: 4px; align-self: flex-start; margin-top: 10px;">elseif</small>
        </div>

        <div class="quick-card">
            <div class="card-icon">🔀</div>
            <h3>Estructura Switch</h3>
            <p><strong>Día evaluado:</strong> <?php echo $dia; ?> 
                <small style="background: #f3e5f5; color: #7b1fa2; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">switch</small>
            </p>
            <p><strong>Actividad recomendada:</strong> 
            <?php 
            switch ($dia) {
                case "Lunes":
                    echo "Organizar la agenda semanal.";
                    break;
                case "Viernes":
                    echo "Revisión de entregas finales.";
                    break;
                case "Sábado":
                case "Domingo":
                    echo "Descanso y desconexión.";
                    break;
                default:
                    echo "Continuar con el desarrollo del proyecto.";
                    break;
            }
            ?>
        </p>
    </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>