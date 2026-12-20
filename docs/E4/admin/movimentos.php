<?php
// Entradas e saídas do parque, com filtro por dia e por tipo
require __DIR__ . '/../includes/admin.php';

$titulo = 'rapidSpot · Entradas e saídas';
$pagina = 'movimentos';
const POR_PAGINA = 10;

$hoje = date('Y-m-d');

// filtros (se vierem errados fica o dia de hoje e todos os tipos)
$data = $_GET['data'] ?? $hoje;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) || !strtotime($data)) {
    $data = $hoje;
}
$tipo = $_GET['tipo'] ?? 'todos';
if (!in_array($tipo, ['todos', 'entrada', 'saida'])) {
    $tipo = 'todos';
}

$movimentos = [];
$total = 0;
$paginas = 1;
$pagina_atual = max(1, (int) ($_GET['pagina'] ?? 1));
if ($parque) {
    $dados = movimentos($ligacao, $parque['id_estacionamento'], $data, $tipo, $pagina_atual, POR_PAGINA);
    $total = $dados['total'];
    $paginas = max(1, (int) ceil($total / POR_PAGINA));
    // página a mais vai para a última
    if ($pagina_atual > $paginas) {
        $pagina_atual = $paginas;
        $dados = movimentos($ligacao, $parque['id_estacionamento'], $data, $tipo, $pagina_atual, POR_PAGINA);
    }
    $movimentos = $dados['linhas'];
}
$primeiro = $total > 0 ? ($pagina_atual - 1) * POR_PAGINA + 1 : 0;
$ultimo = $primeiro > 0 ? $primeiro + count($movimentos) - 1 : 0;

// link para outra página com os mesmos filtros
function link_pagina($data, $tipo, $numero)
{
    return 'movimentos.php?' . http_build_query(['data' => $data, 'tipo' => $tipo, 'pagina' => $numero]);
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <h1 class="titulo-admin">Entradas e saídas</h1>
        <p class="texto-cinza mb-4">Consulte os movimentos registados no seu estacionamento.</p>

        <?php if (!$parque): ?>
            <div class="cartao-admin">
                <p class="mb-0">Ainda não tem um estacionamento atribuído.</p>
            </div>
        <?php else: ?>

        <div class="cartao-admin">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                <div>
                    <h2 class="mb-1">
                        <?= $data === $hoje ? 'Movimentos de hoje' : 'Movimentos de ' . data_por_extenso($data) ?>
                    </h2>
                    <p class="texto-cinza small mb-0">
                        <?= data_por_extenso($data) ?> · <?= $total ?> <?= $total === 1 ? 'registo' : 'registos' ?>
                    </p>
                </div>

                <!-- os filtros recarregam a página quando mudam -->
                <form method="get" action="movimentos.php" class="filtros-movimentos">
                    <input class="form-control" type="date" name="data" value="<?= $data ?>"
                           aria-label="Dia" onchange="this.form.submit()">
                    <select class="form-select" name="tipo" aria-label="Tipo de movimento" onchange="this.form.submit()">
                        <option value="todos" <?= $tipo === 'todos' ? 'selected' : '' ?>>Todos os tipos</option>
                        <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Entradas</option>
                        <option value="saida" <?= $tipo === 'saida' ? 'selected' : '' ?>>Saídas</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table tabela-admin">
                    <thead>
                        <tr><th>Data</th><th>Hora</th><th>Tipo</th><th>Vaga</th><th>Condutor</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimentos as $m): ?>
                            <tr class="linha-movimento">
                                <td><?= date('d/m/Y', strtotime($m['usada_em'])) ?></td>
                                <td><?= date('H:i', strtotime($m['usada_em'])) ?></td>
                                <td>
                                    <?php if ($m['tipo'] === 'entrada'): ?>
                                        <i class="bi bi-arrow-down-left me-2"></i>Entrada
                                    <?php else: ?>
                                        <i class="bi bi-arrow-up-right me-2"></i>Saída
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($m['numero'] !== null): ?>
                                        <strong><?= htmlspecialchars($m['numero']) ?></strong>
                                        <span class="texto-cinza small">· Piso <?= htmlspecialchars($m['piso']) ?></span>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($m['condutor']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if ($total === 0): ?>
                            <tr><td colspan="5" class="texto-cinza text-center py-4">Não há movimentos registados neste dia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center texto-cinza small mt-3">
                <span>A mostrar <?= $total > 0 ? $primeiro . '–' . $ultimo . ' de ' . $total : '0 de 0' ?> movimentos</span>
                <span class="d-flex align-items-center gap-3">
                    <?php if ($pagina_atual > 1): ?>
                        <a class="link-azul fw-normal" href="<?= htmlspecialchars(link_pagina($data, $tipo, $pagina_atual - 1)) ?>">‹ Anterior</a>
                    <?php endif; ?>
                    <span>Página <?= $pagina_atual ?> de <?= $paginas ?></span>
                    <?php if ($pagina_atual < $paginas): ?>
                        <a class="link-azul fw-normal" href="<?= htmlspecialchars(link_pagina($data, $tipo, $pagina_atual + 1)) ?>">Seguinte ›</a>
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php include __DIR__ . '/../includes/rodape.php'; ?>
