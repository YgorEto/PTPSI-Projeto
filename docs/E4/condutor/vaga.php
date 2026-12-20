<?php
// Vaga dada ao condutor depois de entrar
// ?estado=confirmada depois de carregar em "Estacionei na vaga"
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Minha vaga';
$pagina = 'vaga';
$confirmada = ($_GET['estado'] ?? '') === 'confirmada';

$estadia = estadia_atual($ligacao, $_SESSION['id_utilizador']);
if (!$estadia) {
    header('Location: /condutor/inicio.php');
    exit;
}
$parque = $estadia['parque'];
$vaga = $estadia['numero'];

// pedir outra vaga
$motivos = [
    'ocupada_ou_obstruida' => 'A vaga está ocupada ou obstruída',
    'veiculo_nao_cabe'     => 'O meu veículo não cabe',
    'outro'                => 'Outro',
];
$motivo = $_POST['motivo'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$erro_pedido = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (pedir_outra_vaga($ligacao, $estadia, $motivo, $descricao)) {
        header('Location: /condutor/vaga-ocupada.php');
        exit;
    }
    $erro_pedido = isset($motivos[$motivo]) ? 'A descrição pode ter até 255 caracteres.' : 'Escolhe o motivo.';
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Minha vaga</h1>
        <?php if ($confirmada): ?>
            <p class="subtitulo">Tudo pronto. Bom estacionamento!</p>
        <?php else: ?>
            <p class="subtitulo">Segue até à vaga que te atribuímos.</p>
        <?php endif; ?>

        <div class="cartao mb-4">
            <p class="local"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque) ?></p>
            <div class="caixa-clara numero-vaga">
                <span class="linha-vaga"></span>
                <span><?= htmlspecialchars($vaga) ?></span>
                <span class="linha-vaga"></span>
            </div>
            <p class="vaga-texto">A tua vaga: <?= htmlspecialchars($vaga) ?></p>
            <?php if ($confirmada): ?>
                <p class="vaga-confirmada"><i class="bi bi-check-circle" aria-hidden="true"></i> Vaga confirmada</p>
            <?php endif; ?>
        </div>

        <?php if (!$confirmada): ?>
            <a class="btn btn-rapidspot w-100 mb-3" href="vaga.php?estado=confirmada">Estacionei na vaga <?= htmlspecialchars($vaga) ?></a>
        <?php endif; ?>
        <a class="btn btn-secundario w-100 mb-3" href="escolher-vaga.php">Estacionei noutra vaga</a>
        <button type="button" class="btn btn-secundario w-100 mb-3" data-bs-toggle="modal" data-bs-target="#aviso-outra-vaga">
            Pedir outra vaga
        </button>
        <a class="btn btn-rapidspot w-100" href="saida.php">Sair do estacionamento</a>

    </main>
</div>

<?php
// motivo e descrição dentro do aviso
ob_start();
?>
<form method="post" action="vaga.php" class="pedido-vaga">
    <fieldset class="campo<?= $erro_pedido !== '' && !isset($motivos[$motivo]) ? ' com-erro' : '' ?>">
        <legend class="rotulo">Motivo</legend>
        <?php foreach ($motivos as $valor => $texto): ?>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="motivo" id="motivo-<?= $valor ?>" value="<?= $valor ?>"
                       required<?= $motivo === $valor ? ' checked' : '' ?>>
                <label class="form-check-label" for="motivo-<?= $valor ?>"><?= $texto ?></label>
            </div>
        <?php endforeach; ?>
    </fieldset>
    <div class="campo">
        <label class="rotulo" for="descricao">Descrição (opcional)</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="2" maxlength="255"><?= htmlspecialchars($descricao) ?></textarea>
    </div>
    <?php if ($erro_pedido !== ''): ?>
        <p class="erro-pedido"><?= htmlspecialchars($erro_pedido) ?></p>
    <?php endif; ?>
    <button type="submit" class="btn btn-rapidspot w-100 mb-3">Pedir nova vaga</button>
    <button type="button" class="btn btn-secundario w-100" data-bs-dismiss="modal">Cancelar</button>
</form>
<?php
aviso('aviso-outra-vaga', 'sucesso', 'Pedir outra vaga',
    'Queres pedir outra vaga? A vaga ' . $vaga . ' mantém-se atribuída até receberes uma nova indicação.',
    ob_get_clean(), '', $erro_pedido !== '');

include __DIR__ . '/../includes/rodape.php';
