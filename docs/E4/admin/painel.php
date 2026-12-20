<?php
// Painel do admin com o resumo das vagas
require __DIR__ . '/../includes/admin.php';

$titulo = 'rapidSpot · Painel';
$pagina = 'painel';

$vagas = $parque ? vagas_do_parque_admin($ligacao, $parque['id_estacionamento']) : [];
$total = count($vagas);
$ocupadas = 0;
foreach ($vagas as $v) {
    if ($v['estado'] === 'ocupada') {
        $ocupadas++;
    }
}
$livres = $total - $ocupadas;
$ocupacao = $total > 0 ? round($ocupadas / $total * 100) : 0;
$pisos = count(array_unique(array_column($vagas, 'piso')));
$texto_pisos = $pisos === 1 ? 'Em 1 piso' : 'Em ' . $pisos . ' pisos';
$obstruidas = $parque ? vagas_obstruidas($ligacao, $parque['id_estacionamento']) : 0;

// hora de entrada: só a hora se foi hoje
function hora_entrada($data)
{
    if ($data === null) {
        return '—';
    }
    $quando = strtotime($data);
    return date('Y-m-d', $quando) === date('Y-m-d') ? date('H:i', $quando) : date('d/m H:i', $quando);
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <?php if (!$parque): ?>
            <h1 class="titulo-admin">Painel do estacionamento</h1>
            <div class="cartao-admin">
                <p class="mb-0">Ainda não tem um estacionamento atribuído.</p>
            </div>
        <?php else: ?>

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="titulo-admin">Painel do estacionamento</h1>
                <p class="texto-cinza mb-0">Uma visão geral das vagas do <?= htmlspecialchars($parque_nome) ?>.</p>
            </div>
            <a class="btn btn-rapidspot btn-admin" href="vagas.php"><i class="bi bi-sliders me-1"></i> Gerir vagas</a>
        </div>

        <?php if ($obstruidas > 2): ?>
            <div class="aviso-obstruidas mb-4">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                <span>Há <?= $obstruidas ?> vagas marcadas como obstruídas. Verifique-as no <a class="link-azul" href="vagas.php">Gerir vagas</a>.</span>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Total de vagas</p>
                        <p class="numero mb-1" data-total="<?= $total ?>"><?= $total ?></p>
                        <p class="texto-cinza mb-0 small"><?= $texto_pisos ?></p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-grid-3x3-gap"></i></span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Vagas livres</p>
                        <p class="numero mb-1" data-livres="<?= $livres ?>"><?= $livres ?></p>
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
                        <p class="texto-cinza mb-0 small"><?= $ocupadas ?> de <?= $total ?> vagas</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-pie-chart"></i></span>
                </div>
            </div>
        </div>

        <div class="cartao-admin">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="titulo-cartao mb-0">Vagas do estacionamento</h2>
                <span class="texto-cinza small">Atualizado hoje às <?= date('H:i') ?></span>
            </div>
            <div class="table-responsive">
                <table class="table tabela-admin mb-0">
                    <thead>
                        <tr><th>Vaga</th><th>Piso</th><th>Estado</th><th>Condutor</th><th>Entrada</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vagas as $v): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($v['numero']) ?></td>
                                <td>Piso <?= htmlspecialchars($v['piso']) ?></td>
                                <td><span class="etiqueta etiqueta-<?= $v['estado'] ?>"><?= ucfirst($v['estado']) ?></span></td>
                                <td><?= $v['condutor'] !== null ? htmlspecialchars($v['condutor']) : '—' ?></td>
                                <td class="texto-cinza"><?= hora_entrada($v['entrou_em']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php include __DIR__ . '/../includes/rodape.php'; ?>
