<?php
include("includes/header.php");
include("includes/menu.php");
?>

<div class="contenido">
    <h2>Manejo de Arreglos en PHP</h2>

    <?php
    // Arreglo asociativo de alumnos y sus estatus
    $estudiantes = [
        "Ana" => "Aprobado",
        "Luis" => "Reprobado",
        "César" => "Aprobado",
        "Alondra" => "Aprobado"
    ];
    ?>

    <div class="card-container">
        <div class="quick-card" style="width: 100%; max-width: 800px; margin: 0 auto;">
            <div class="card-icon">📊</div>
            <h2 style="color: var(--accent-blue);">Lista de Estudiantes</h2>
            <p>A continuación se muestra el procesamiento de un arreglo asociativo:</p>

            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left;">
                <thead>
                    <tr style="background-color: var(--bg-light); border-bottom: 2px solid var(--primary-blue);">
                        <th style="padding: 12px;">Nombre del Alumno</th>
                        <th style="padding: 12px;">Estado Académico</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($estudiantes as $nombre => $estado): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px; font-weight: 600;"><?php echo $nombre; ?></td>
                            <td style="padding: 12px;">
                                <span style="
                                    padding: 4px 12px; 
                                    border-radius: 20px; 
                                    font-size: 0.85rem;
                                    color: white;
                                    background-color: <?php echo ($estado == 'Aprobado') ? 'var(--accent-green)' : '#e74c3c'; ?>;
                                ">
                                    <?php echo $estado; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="quick-card" style="margin-top: 2rem; border-left: 5px solid var(--accent-blue);">
        <p>💡 <strong>Dato curioso:</strong> En PHP, los arreglos pueden ser indexados (por números) o asociativos (usando claves personalizadas como nombres).</p>
    </div>
</div>

<?php include("includes/footer.php"); ?>