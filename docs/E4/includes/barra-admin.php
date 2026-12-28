<?php
// Menu do admin. Antes do include definir $pagina, $admin_nome, $parque_nome e $parque_cidade
$menu = [
    'painel'     => ['Painel', '/admin/painel.php'],
    'vagas'      => ['Gerir vagas', '/admin/vagas.php'],
    'movimentos' => ['Entradas e saídas', '/admin/movimentos.php'],
    'codigo'     => ['Código da empresa', '/admin/codigo.php'],
    'perfil'     => ['Editar perfil', '/admin/perfil.php'],
];
?>
<header class="barra-admin">
    <?php logo(true, '/admin/painel.php'); ?>
    <!-- no telemóvel os links ficam escondidos atrás deste botão -->
    <button type="button" class="botao-menu" aria-label="Menu" aria-expanded="false"><i class="bi bi-list"></i></button>
    <nav>
        <?php foreach ($menu as $chave => [$nome, $link]): ?>
            <a href="<?= $link ?>" class="<?= ($pagina ?? '') === $chave ? 'ativo' : '' ?>"><?= $nome ?></a>
        <?php endforeach; ?>
        <a href="/sair.php?de=admin">Sair</a>
    </nav>
</header>
<div class="subbarra-admin">
    <div>
        <i class="bi bi-geo-alt texto-azul me-2"></i>
        <strong class="texto-azul"><?= htmlspecialchars($parque_nome ?? '') ?></strong>
        <span class="texto-cinza ms-2"><?= htmlspecialchars($parque_cidade ?? '') ?></span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="texto-cinza"><?= htmlspecialchars($admin_nome ?? '') ?> · Administrador(a)</span>
        <span class="avatar"><?= iniciais($admin_nome ?? '?') ?></span>
    </div>
</div>
