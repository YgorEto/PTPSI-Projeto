<?php
// Painel do admin com o resumo das vagas
$titulo = 'rapidSpot · Painel';
$pagina = 'painel';
$admin_nome = 'Mariana Costa';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';
include __DIR__ . '/../includes/cabecalho.php';

// dados de exemplo, depois vêm da base de dados
$vagas = [
    ['A01', 'livre', '', ''],
    ['A02', 'ocupada', 'Ana Martins', '08:42'],
    ['A03', 'ocupada', 'Rui Costa', '09:10'],
    ['A04', 'livre', '', ''],
    ['A05', 'ocupada', 'Joana Pereira', '09:35'],
    ['A06', 'livre', '', ''],
    ['A07', 'ocupada', 'Tiago Lopes', '10:05'],
    ['A08', 'livre', '', ''],
];

$total = count($vagas);
$ocupadas = 0;
foreach ($vagas as $v) {
    if ($v[1] === 'ocupada') {
        $ocupadas++;
    }
}
$livres = $total - $ocupadas;
$ocupacao = round($ocupadas / $total * 100);
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="titulo-admin">Painel do estacionamento</h1>
                <p class="texto-cinza mb-0">Uma visão geral das vagas do <?= htmlspecialchars($parque_nome) ?>.</p>
            </div>
            <a class="btn btn-rapidspot btn-admin" href="vagas.php"><i class="bi bi-sliders me-1"></i> Gerir vagas</a>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Total de vagas</p>
                        <p class="numero mb-1"><?= $total ?></p>
                        <p class="texto-cinza mb-0 small">Vagas no piso 0</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-grid-3x3-gap"></i></span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Vagas livres</p>
                        <p class="numero mb-1"><?= $livres ?></p>
                        <p class="texto-cinza mb-0 small">Disponíveis para estacionar</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-p-square"></i></span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Vagas ocupadas</p>
                        <p class="numero mb-1"><?= $ocupadas ?></p>
                        <p class="texto-cinza mb-0 small">Veículos no estacionamento</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-car-front"></i></span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Ocupação total</p>
                        <p class="numero mb-1"><?= $ocupacao ?>%</p>
                        <p class="texto-cinza mb-0 small"><?= $total ?> vagas no piso 0</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-pie-chart"></i></span>
                </div>
            </div>
        </div>

        <div class="cartao-admin">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="titulo-cartao mb-0">Vagas do estacionamento · Piso 0</h2>
                <span class="texto-cinza small">Atualizado hoje às 10:30</span>
            </div>
            <div class="table-responsive">
                <table class="table tabela-admin mb-0">
                    <thead>
                        <tr><th>Vaga</th><th>Estado</th><th>Condutor</th><th>Entrada</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vagas as [$numero, $estado, $condutor, $hora]): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($numero) ?></td>
                                <td><span class="etiqueta etiqueta-<?= $estado ?>"><?= ucfirst($estado) ?></span></td>
                                <td><?= $condutor !== '' ? htmlspecialchars($condutor) : '—' ?></td>
                                <td class="texto-cinza"><?= $hora !== '' ? $hora : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php include __DIR__ . '/../includes/rodape.php'; ?>
