<?php
include("includes/header.php");
include("includes/menu.php");
?>

<div class="contenido">
    <h2>Control de Sesiones PHP</h2>

    <div class="card-container">
        <div class="quick-card">
            <div class="card-icon">🔐</div>
            <h2 style="color: var(--accent-blue);">Estado de la Sesión</h2>
            
            <div style="background: var(--bg-light); padding: 15px; border-radius: 8px; margin-top: 10px;">
                <p><strong>ID de Sesión:</strong> <br>
                <code style="color: var(--primary-blue); font-size: 0.9rem;"><?php echo session_id(); ?></code></p>
                
                <p><strong>Hora de inicio:</strong> <br>
                <span><?php echo $_SESSION['inicio'] ?? 'No iniciada'; ?></span></p>
            </div>

            <p style="margin-top: 15px;">Las sesiones permiten mantener datos del usuario a través de diferentes páginas del sitio.</p>
        </div>

        <div class="quick-card" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
            <div class="card-icon">🚀</div>
            <h3>¿Quieres empezar de nuevo?</h3>
            <p>Al reiniciar la sesión, se borrarán todas las variables temporales guardadas actualmente.</p>
            
            <a href="logout.php" class="btn-restart">REINICIAR SESIÓN</a>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>