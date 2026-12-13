<?php
// Entradas e saídas do parque, com filtro por dia e por tipo
$titulo = 'rapidSpot · Entradas e saídas';
$pagina = 'movimentos';
$admin_nome = 'Mariana Costa';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';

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

// dados de exemplo, só há movimentos no dia de hoje (hora, tipo, vaga)
$exemplo = [
    ['10:22', 'saida', 'A08'],
    ['10:05', 'entrada', 'A07'],
    ['09:48', 'saida', 'A04'],
    ['09:35', 'entrada', 'A05'],
    ['09:10', 'entrada', 'A03'],
    ['08:56', 'saida', 'A01'],
    ['08:42', 'entrada', 'A02'],
    ['08:30', 'saida', 'A06'],
];

$movimentos = [];
if ($data === $hoje) {
    foreach ($exemplo as $m) {
        if ($tipo === 'todos' || $m[1] === $tipo) {
            $movimentos[] = $m;
        }
    }
}
$total = count($movimentos);

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <h1 class="titulo-admin">Entradas e saídas</h1>
        <p class="texto-cinza mb-4">Consulte os movimentos registados no seu estacionamento.</p>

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
                        <tr><th>Data</th><th>Hora</th><th>Tipo</th><th>Vaga</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimentos as [$hora, $tipo_mov, $vaga]): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($data)) ?></td>
                                <td><?= $hora ?></td>
                                <td>
                                    <?php if ($tipo_mov === 'entrada'): ?>
                                        <i class="bi bi-arrow-down-left me-2"></i>Entrada
                                    <?php else: ?>
                                        <i class="bi bi-arrow-up-right me-2"></i>Saída
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= $vaga ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if ($total === 0): ?>
                            <tr><td colspan="4" class="texto-cinza text-center py-4">Não há movimentos registados neste dia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between texto-cinza small mt-3">
                <span>A mostrar <?= $total > 0 ? '1–' . $total . ' de ' . $total : '0 de 0' ?> movimentos</span>
                <span>Página 1 de 1</span>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php include __DIR__ . '/../includes/rodape.php'; ?>
