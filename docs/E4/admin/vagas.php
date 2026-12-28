<?php
// Gerir vagas: acrescentar, tirar, libertar as obstruídas e ver os pedidos de outra vaga
require __DIR__ . '/../includes/admin.php';

$titulo = 'rapidSpot · Gerir vagas';
$pagina = 'vagas';

$motivos = [
    'ocupada_ou_obstruida' => 'A vaga está ocupada ou obstruída',
    'veiculo_nao_cabe'     => 'O veículo não cabe',
    'outro'                => 'Outro',
];
$aviso_ocupada = false;
$aviso_usada = false;

if ($parque) {
    $id_parque = $parque['id_estacionamento'];
    $acao = $_POST['acao'] ?? '';
    $id_vaga = (int) ($_POST['vaga'] ?? 0);

    // pisos que já existem (sem vagas, o piso 0)
    $pisos = array_values(array_unique(array_column(vagas_do_parque_admin($ligacao, $id_parque), 'piso')));
    if (!$pisos) {
        $pisos = [0];
    }

    if ($acao === 'acrescentar' && in_array((int) ($_POST['piso'] ?? -1), array_map('intval', $pisos), true)) {
        acrescentar_vaga($ligacao, $id_parque, (int) $_POST['piso']);
        header('Location: /admin/vagas.php?vaga=' . mysqli_insert_id($ligacao) . '&feito=acrescentada');
        exit;
    }
    if ($acao === 'tirar') {
        $motivo = tirar_vaga($ligacao, $id_parque, $id_vaga);
        if ($motivo === '') {
            header('Location: /admin/vagas.php?feito=retirada');
            exit;
        }
        $aviso_ocupada = $motivo === 'ocupada';
        $aviso_usada = $motivo === 'usada';
    }
    if ($acao === 'libertar' && libertar_vaga($ligacao, $id_parque, $id_vaga)) {
        header('Location: /admin/vagas.php?vaga=' . $id_vaga . '&feito=libertada');
        exit;
    }
    if ($acao === 'analisado') {
        marcar_analisado($ligacao, $id_parque, $id_vaga);
        header('Location: /admin/vagas.php?vaga=' . $id_vaga . '&feito=analisado');
        exit;
    }

    $vagas = vagas_do_parque_admin($ligacao, $id_parque);
    $pedidos = pedidos_por_analisar($ligacao, $id_parque);

    // vaga escolhida na tabela
    $id_selecionada = (int) ($_GET['vaga'] ?? $id_vaga);
    $selecionada = null;
    foreach ($vagas as $v) {
        if ($v['id_vaga'] == $id_selecionada) {
            $selecionada = $v;
        }
    }

    $total = count($vagas);
    $ocupadas = count(array_filter($vagas, fn($v) => $v['estado'] === 'ocupada'));
    $livres = $total - $ocupadas;
    $resumo = $total . ($total === 1 ? ' vaga' : ' vagas') . ' · ' . $livres . ($livres === 1 ? ' livre' : ' livres')
        . ' · ' . $ocupadas . ($ocupadas === 1 ? ' ocupada' : ' ocupadas');
    $resumo_frase = $total . ($total === 1 ? ' vaga' : ' vagas') . ': ' . $livres . ($livres === 1 ? ' livre' : ' livres')
        . ' e ' . $ocupadas . ($ocupadas === 1 ? ' ocupada' : ' ocupadas');

    // aviso depois de uma ação
    $nome_vaga = $selecionada ? 'Vaga ' . $selecionada['numero'] : '';
    $feitos = [
        'acrescentada' => $selecionada ? $nome_vaga . ' acrescentada ao piso ' . $selecionada['piso'] . '.' : '',
        'retirada'     => 'A vaga foi retirada.',
        'libertada'    => $nome_vaga . ' libertada.',
        'analisado'    => 'Pedidos da ' . mb_strtolower($nome_vaga) . ' marcados como analisados.',
    ];
    $feito = $feitos[$_GET['feito'] ?? ''] ?? '';
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <?php if (!$parque): ?>
            <h1 class="titulo-admin">Gerir vagas</h1>
            <div class="cartao-admin">
                <p class="mb-0">Ainda não tem um estacionamento atribuído.</p>
            </div>
        <?php else: ?>

        <div class="mb-4">
            <h1 class="titulo-admin">Gerir vagas</h1>
            <p class="texto-cinza mb-2">Acrescente ou retire as vagas do estacionamento.</p>
            <p class="total-vagas" data-total="<?= $total ?>">O <?= htmlspecialchars($parque_nome) ?> tem <?= $resumo_frase ?>.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cartao-admin">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="mb-0">Vagas</h2>
                        <span class="texto-cinza small"><?= $resumo ?></span>
                    </div>

                    <!-- ao escolher a vaga a página recarrega com ela -->
                    <form method="get" action="vagas.php">
                        <div class="table-responsive">
                            <table class="table tabela-admin tabela-vagas">
                                <thead>
                                    <tr><th>Vaga</th><th>Piso</th><th>Estado</th><th>Condutor</th><th>Entrada</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vagas as $v): ?>
                                        <?php $escolhida = $selecionada && $v['id_vaga'] == $selecionada['id_vaga']; ?>
                                        <tr class="<?= $escolhida ? 'selecionada' : '' ?>">
                                            <td>
                                                <label class="fw-bold">
                                                    <input class="form-check-input me-2" type="radio" name="vaga"
                                                           value="<?= $v['id_vaga'] ?>" <?= $escolhida ? 'checked' : '' ?>
                                                           onchange="this.form.submit()">
                                                    <?= htmlspecialchars($v['numero']) ?>
                                                </label>
                                                <?php if (isset($pedidos[$v['id_vaga']])): ?>
                                                    <i class="bi bi-exclamation-triangle-fill icone-pedido" data-pedido="<?= $v['id_vaga'] ?>"
                                                       title="Pedido por analisar"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td>Piso <?= htmlspecialchars($v['piso']) ?></td>
                                            <td><span class="etiqueta etiqueta-<?= $v['estado'] ?>"><?= ucfirst($v['estado']) ?></span></td>
                                            <td><?= $v['condutor'] !== null ? htmlspecialchars($v['condutor']) : '—' ?></td>
                                            <td class="texto-cinza"><?= hora_entrada($v['entrou_em']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>

                    <p class="texto-cinza small mt-3 mb-0">
                        <i class="bi bi-cursor me-1"></i>
                        <?= $selecionada ? '1 vaga selecionada · Vaga ' . htmlspecialchars($selecionada['numero']) . ' · Piso ' . htmlspecialchars($selecionada['piso']) : 'Nenhuma vaga selecionada' ?>
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cartao-admin mb-4" id="detalhe-vaga">
                    <?php if ($selecionada): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="mb-0">Vaga <?= htmlspecialchars($selecionada['numero']) ?> · Piso <?= htmlspecialchars($selecionada['piso']) ?></h2>
                            <span class="etiqueta etiqueta-<?= $selecionada['estado'] ?>"><?= ucfirst($selecionada['estado']) ?></span>
                        </div>
                        <?php if ($selecionada['condutor'] !== null): ?>
                            <p class="mb-2">Condutor: <?= htmlspecialchars($selecionada['condutor']) ?></p>
                            <p class="texto-cinza mb-3">Entrada: <?= hora_entrada($selecionada['entrou_em']) ?></p>
                        <?php elseif ($selecionada['estado'] === 'ocupada'): ?>
                            <p class="texto-cinza mb-3">Ocupada sem nenhum condutor registado</p>
                        <?php else: ?>
                            <p class="texto-cinza mb-3">Sem veículo neste momento</p>
                        <?php endif; ?>

                        <?php foreach ($pedidos[$selecionada['id_vaga']] ?? [] as $p): ?>
                            <div class="caixa-clara pedido mb-3">
                                <p class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill icone-pedido me-1"></i> <?= $motivos[$p['motivo']] ?></p>
                                <?php if ($p['descricao'] !== null): ?>
                                    <p class="mb-1">"<?= htmlspecialchars($p['descricao']) ?>"</p>
                                <?php endif; ?>
                                <p class="texto-cinza small mb-0"><?= htmlspecialchars($p['condutor']) ?> · <?= date('d/m H:i', strtotime($p['criado_em'])) ?></p>
                            </div>
                        <?php endforeach; ?>

                        <form method="post" action="vagas.php">
                            <input type="hidden" name="vaga" value="<?= $selecionada['id_vaga'] ?>">
                            <?php if ($selecionada['estado'] === 'ocupada' && $selecionada['condutor'] === null): ?>
                                <button type="submit" name="acao" value="libertar" class="btn btn-rapidspot btn-admin w-100 mb-2">
                                    <i class="bi bi-unlock me-1"></i> Libertar vaga
                                </button>
                            <?php endif; ?>
                            <?php if (isset($pedidos[$selecionada['id_vaga']])): ?>
                                <button type="submit" name="acao" value="analisado" class="btn btn-secundario btn-admin w-100 mb-2">
                                    <i class="bi bi-check2 me-1"></i> Marcar como analisado
                                </button>
                            <?php endif; ?>
                        </form>

                        <a class="link-azul fw-normal" href="#" data-bs-toggle="modal" data-bs-target="#aviso-estado">
                            <i class="bi bi-info-circle me-1"></i> Estado da vaga
                        </a>
                    <?php else: ?>
                        <h2>Nenhuma vaga</h2>
                        <p class="texto-cinza mb-0">Selecione uma vaga na tabela para ver os detalhes.</p>
                    <?php endif; ?>
                </div>

                <div class="cartao-admin">
                    <h2 class="mb-3">Organizar vagas</h2>
                    <form method="post" action="vagas.php">
                        <div class="d-flex gap-2 mb-3">
                            <select class="form-select" name="piso" aria-label="Piso da vaga nova">
                                <?php foreach ($pisos as $piso): ?>
                                    <option value="<?= (int) $piso ?>">Piso <?= (int) $piso ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="acao" value="acrescentar" class="btn btn-secundario btn-admin text-nowrap">
                                <i class="bi bi-plus-lg me-1"></i> Acrescentar vaga
                            </button>
                        </div>
                    </form>
                    <form method="post" action="vagas.php">
                        <input type="hidden" name="vaga" value="<?= $selecionada['id_vaga'] ?? 0 ?>">
                        <button type="submit" name="acao" value="tirar" class="btn btn-secundario btn-admin w-100 mb-3"<?= $selecionada ? '' : ' disabled' ?>>
                            <i class="bi bi-dash-lg me-1"></i> Tirar vaga
                        </button>
                    </form>
                    <p class="texto-cinza small mb-0">Só é possível retirar vagas livres que nunca foram usadas.</p>
                </div>
            </div>
        </div>

        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
if ($parque) {
    $fechar = '<div class="text-end"><button type="button" class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">';

    if ($selecionada) {
        $nome = 'Vaga ' . $selecionada['numero'] . ' · Piso ' . $selecionada['piso'];
        $caixa = '<div class="caixa-clara d-flex justify-content-between mb-4"><strong>' . htmlspecialchars($nome) . '</strong>'
            . '<strong>' . ucfirst($selecionada['estado']) . '</strong></div>';

        if ($selecionada['condutor'] !== null) {
            $texto = 'O condutor ' . $selecionada['condutor'] . ' entrou às ' . hora_entrada($selecionada['entrou_em']) . '. A vaga não está disponível para retirar.';
        } elseif ($selecionada['estado'] === 'ocupada') {
            $texto = 'A vaga está ocupada sem nenhum condutor registado (por exemplo, obstruída). Pode libertá-la se já estiver desimpedida.';
        } else {
            $texto = 'Não há nenhum veículo nesta vaga.';
        }
        aviso('aviso-estado', 'info', 'Estado da vaga', $texto, $caixa . $fechar . 'Fechar</button></div>',
            'A ' . mb_strtolower($nome) . ' está ' . $selecionada['estado'] . '.');

        if ($aviso_ocupada) {
            aviso('aviso-ocupada', 'erro', 'Vaga ocupada',
                'Aguarde que a vaga fique livre e tente novamente.',
                $fechar . 'Voltar à gestão de vagas</button></div>',
                'Não é possível retirar a ' . mb_strtolower($nome) . '.', true);
        }
        if ($aviso_usada) {
            aviso('aviso-usada', 'erro', 'Vaga com histórico',
                'Esta vaga tem entradas registadas e não pode ser retirada.',
                $fechar . 'Voltar à gestão de vagas</button></div>',
                'Não é possível retirar a ' . mb_strtolower($nome) . '.', true);
        }
    }

    if ($feito !== '') {
        aviso('aviso-guardadas', 'sucesso', 'Vagas guardadas',
            'O ' . $parque_nome . ' tem ' . $resumo_frase . '.',
            $fechar . 'Continuar</button></div>', $feito, true);
    }
}

include __DIR__ . '/../includes/rodape.php';
