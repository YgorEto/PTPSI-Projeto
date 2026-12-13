<?php
// Gerir vagas: acrescentar, tirar e ver o estado de cada vaga
// Ainda sem BD: a lista vai num campo escondido e só se perde ao sair da página
$titulo = 'rapidSpot · Gerir vagas';
$pagina = 'vagas';
$admin_nome = 'Mariana Costa';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';

// dados de exemplo (estado, condutor, hora de entrada)
$exemplo = [
    'A01' => ['livre', '', ''],
    'A02' => ['ocupada', 'Ana Martins', '08:42'],
    'A03' => ['ocupada', 'Rui Costa', '09:10'],
    'A04' => ['livre', '', ''],
    'A05' => ['ocupada', 'Joana Pereira', '09:35'],
    'A06' => ['livre', '', ''],
    'A07' => ['ocupada', 'Tiago Lopes', '10:05'],
    'A08' => ['livre', '', ''],
];

// lista de vagas que vem do formulário (só aceita A01, A02, ...)
if (isset($_POST['lista'])) {
    $lista = [];
    foreach (explode(',', $_POST['lista']) as $n) {
        if (preg_match('/^A\d{2}$/', $n)) {
            $lista[] = $n;
        }
    }
} else {
    $lista = array_keys($exemplo);
}

$selecionada = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['vaga'] ?? '') : 'A03';
if (!in_array($selecionada, $lista)) {
    $selecionada = '';
}

$acao = $_POST['acao'] ?? '';
$aviso_ocupada = false;
$aviso_guardadas = false;

if ($acao === 'acrescentar') {
    // a nova vaga fica com o número mais baixo que não existe (se tirar a A01, volta a ser a A01)
    $numero = 1;
    while (in_array(sprintf('A%02d', $numero), $lista)) {
        $numero++;
    }
    $nova = sprintf('A%02d', $numero);
    $lista[] = $nova;
    sort($lista);
    $selecionada = $nova;
} elseif ($acao === 'tirar' && $selecionada !== '') {
    $estado = $exemplo[$selecionada][0] ?? 'livre';
    if ($estado === 'ocupada') {
        $aviso_ocupada = true;
    } else {
        $lista = array_values(array_diff($lista, [$selecionada]));
        $selecionada = '';
    }
} elseif ($acao === 'guardar') {
    $aviso_guardadas = true;
}

// juntar os dados de cada vaga (as novas ficam livres)
$vagas = [];
$ocupadas = 0;
foreach ($lista as $n) {
    $vagas[$n] = $exemplo[$n] ?? ['livre', '', ''];
    if ($vagas[$n][0] === 'ocupada') {
        $ocupadas++;
    }
}
$total = count($vagas);
$livres = $total - $ocupadas;
$resumo = $total . ($total === 1 ? ' vaga' : ' vagas') . ' · ' . $livres . ($livres === 1 ? ' livre' : ' livres')
    . ' · ' . $ocupadas . ($ocupadas === 1 ? ' ocupada' : ' ocupadas');
// a mesma coisa em frase, para o topo da página
$resumo_frase = $total . ($total === 1 ? ' vaga' : ' vagas') . ': ' . $livres . ($livres === 1 ? ' livre' : ' livres')
    . ' e ' . $ocupadas . ($ocupadas === 1 ? ' ocupada' : ' ocupadas');

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">
        <form method="post" action="vagas.php">
            <input type="hidden" name="lista" value="<?= htmlspecialchars(implode(',', $lista)) ?>">

            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h1 class="titulo-admin">Gerir vagas</h1>
                    <p class="texto-cinza mb-2">Acrescente ou retire as vagas do estacionamento.</p>
                    <p class="total-vagas">O <?= htmlspecialchars($parque_nome) ?> tem <?= $resumo_frase ?>.</p>
                </div>
                <button type="submit" name="acao" value="guardar" class="btn btn-rapidspot btn-admin">Guardar alterações</button>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="cartao-admin">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="mb-0">Vagas · Piso 0</h2>
                            <span class="texto-cinza small"><?= $resumo ?></span>
                        </div>

                        <div class="table-responsive">
                            <table class="table tabela-admin tabela-vagas">
                                <thead>
                                    <tr><th>Vaga</th><th>Estado</th><th>Condutor</th><th>Entrada</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vagas as $numero => [$estado, $condutor, $hora]): ?>
                                        <tr class="<?= $numero === $selecionada ? 'selecionada' : '' ?>">
                                            <td>
                                                <label class="fw-bold">
                                                    <!-- ao escolher a vaga a página recarrega com ela -->
                                                    <input class="form-check-input me-2" type="radio" name="vaga"
                                                           value="<?= $numero ?>" <?= $numero === $selecionada ? 'checked' : '' ?>
                                                           onchange="this.form.submit()">
                                                    <?= $numero ?>
                                                </label>
                                            </td>
                                            <td><span class="etiqueta etiqueta-<?= $estado ?>"><?= ucfirst($estado) ?></span></td>
                                            <td><?= $condutor !== '' ? htmlspecialchars($condutor) : '—' ?></td>
                                            <td class="texto-cinza"><?= $hora !== '' ? $hora : '—' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <p class="texto-cinza small mt-3 mb-0">
                            <i class="bi bi-cursor me-1"></i>
                            <?= $selecionada !== '' ? '1 vaga selecionada · ' . $selecionada : 'Nenhuma vaga selecionada' ?>
                        </p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cartao-admin mb-4">
                        <?php if ($selecionada !== ''): ?>
                            <?php [$estado, $condutor, $hora] = $vagas[$selecionada]; ?>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="mb-0">Vaga <?= $selecionada ?></h2>
                                <span class="etiqueta etiqueta-<?= $estado ?>"><?= ucfirst($estado) ?></span>
                            </div>
                            <?php if ($estado === 'ocupada'): ?>
                                <p class="mb-2">Condutor: <?= htmlspecialchars($condutor) ?></p>
                                <p class="texto-cinza mb-3">Entrada hoje às <?= $hora ?></p>
                            <?php else: ?>
                                <p class="texto-cinza mb-3">Sem veículo neste momento</p>
                            <?php endif; ?>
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
                        <button type="submit" name="acao" value="acrescentar" class="btn btn-secundario btn-admin w-100 mb-3">
                            <i class="bi bi-plus-lg me-1"></i> Acrescentar vaga
                        </button>
                        <button type="submit" name="acao" value="tirar" class="btn btn-secundario btn-admin w-100 mb-3">
                            <i class="bi bi-dash-lg me-1"></i> Tirar vaga
                        </button>
                        <p class="texto-cinza small mb-0">Só é possível retirar vagas que estejam livres.</p>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
$fechar = '<div class="text-end"><button type="button" class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">';

if ($selecionada !== '') {
    [$estado, $condutor, $hora] = $vagas[$selecionada];
    $caixa = '<div class="caixa-clara d-flex justify-content-between mb-4"><strong>Vaga ' . $selecionada . ' · Piso 0</strong>'
        . '<strong>' . ucfirst($estado) . '</strong></div>';

    if ($estado === 'ocupada') {
        aviso('aviso-estado', 'info', 'Estado da vaga',
            'O condutor ' . $condutor . ' entrou hoje, ' . date('d/m/Y') . ', às ' . $hora . '. A vaga não está disponível para retirar.',
            $caixa . $fechar . 'Fechar</button></div>',
            'A vaga ' . $selecionada . ' está ocupada.');

        aviso('aviso-ocupada', 'erro', 'Vaga ocupada',
            'Esta vaga está ocupada pelo condutor ' . $condutor . '. Aguarde a saída do veículo e tente novamente quando a vaga estiver livre.',
            $fechar . 'Voltar à gestão de vagas</button></div>',
            'Não é possível retirar a vaga ' . $selecionada . '.', $aviso_ocupada);
    } else {
        aviso('aviso-estado', 'info', 'Estado da vaga',
            'Não há nenhum veículo nesta vaga. Pode retirá-la se for preciso.',
            $caixa . $fechar . 'Fechar</button></div>',
            'A vaga ' . $selecionada . ' está livre.');
    }
}

aviso('aviso-guardadas', 'sucesso', 'Vagas guardadas',
    'O ' . $parque_nome . ' tem ' . $resumo_frase . '.',
    $fechar . 'Continuar</button></div>',
    'As alterações às vagas foram guardadas com sucesso.', $aviso_guardadas);

include __DIR__ . '/../includes/rodape.php';
