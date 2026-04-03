<?php
include("includes/header.php");
include("includes/menu.php");
?>

<div class="contenido">
    <h2>Estructuras de Control: Bucles</h2>

    <?php
    // Datos para el bucle foreach
    $frutas = ["Manzana", "Pera", "Uva", "Naranja", "Sandía"];
    ?>

    <div class="card-container">
        <div class="quick-card">
            <div class="card-icon">🔢</div>
            <h2 style="color: var(--accent-blue);">Ciclo For</h2>
            <p>Generando una lista del 1 al 5:</p>
            <ul style="list-style: none; padding: 0;">
                <?php for($i = 1; $i <= 5; $i++): ?>
                    <li style="margin-bottom: 5px;">
                        <span class="badge" style="background: var(--primary-blue); color: white; padding: 2px 8px; border-radius: 4px;">Valor: <?php echo $i; ?></span>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>

        <div class="quick-card">
            <div class="card-icon">🔄</div>
            <h2 style="color: var(--accent-blue);">Ciclo While</h2>
            <p>Contador hasta que sea 5:</p>
            <ul style="list-style: none; padding: 0;">
                <?php 
                $j = 1;
                while($j <= 5): 
                ?>
                    <li style="margin-bottom: 5px;">
                        <strong>Iteración:</strong> <?php echo $j; ?>
                    </li>
                <?php 
                $j++;
                endwhile; 
                ?>
            </ul>
        </div>

        <div class="quick-card">
            <div class="card-icon">🍎</div>
            <h2 style="color: var(--accent-blue);">Ciclo Foreach</h2>
            <p>Recorriendo un arreglo de frutas:</p>
            <ul style="list-style: none; padding: 0;">
                <?php foreach($frutas as $fruta): ?>
                    <li style="padding: 5px; border-bottom: 1px solid #eee;">
                        ✨ <?php echo $fruta; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="quick-card" style="margin-top: 2rem; width: 100%; border-left: 5px solid var(--accent-green);">
        <p>💡 <strong>Nota técnica:</strong> Los bucles permiten ejecutar un bloque de código varias veces. El <code>foreach</code> es ideal para trabajar con arreglos en PHP.</p>
    </div>
</div>

<?php include("includes/footer.php"); ?>