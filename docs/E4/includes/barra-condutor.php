<?php
// Barra de cima do condutor. Definir $pagina antes do include
?>
<header class="barra-condutor">
    <?php logo(true, '/condutor/inicio.php'); ?>
    <nav>
        <?php if (($pagina ?? '') === 'perfil'): ?>
            <a href="/condutor/inicio.php">Início</a>
        <?php else: ?>
            <a href="/condutor/perfil.php">Perfil</a>
        <?php endif; ?>
        <a href="/sair.php">Sair</a>
    </nav>
</header>
