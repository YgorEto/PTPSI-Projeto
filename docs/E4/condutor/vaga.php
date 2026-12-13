<?php
// Vaga dada ao condutor depois de entrar (dados de teste por agora)
// ?estado=confirmada depois de carregar em "Estacionei na vaga"
$titulo = 'rapidSpot · Minha vaga';
$pagina = 'vaga';
$confirmada = ($_GET['estado'] ?? '') === 'confirmada';

$parque = 'Parque do Oriente';
$vaga = 12;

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
                <span><?= $vaga ?></span>
                <span class="linha-vaga"></span>
            </div>
            <p class="vaga-texto">A tua vaga: <?= $vaga ?></p>
            <?php if ($confirmada): ?>
                <p class="vaga-confirmada"><i class="bi bi-check-circle" aria-hidden="true"></i> Vaga confirmada</p>
            <?php endif; ?>
        </div>

        <?php if (!$confirmada): ?>
            <a class="btn btn-rapidspot w-100 mb-3" href="vaga.php?estado=confirmada">Estacionei na vaga <?= $vaga ?></a>
        <?php endif; ?>
        <a class="btn btn-secundario w-100 mb-3" href="escolher-vaga.php">Estacionei noutra vaga</a>
        <button type="button" class="btn btn-secundario w-100 mb-3" data-bs-toggle="modal" data-bs-target="#aviso-outra-vaga">
            Pedir outra vaga
        </button>
        <a class="btn btn-rapidspot w-100" href="saida.php">Sair do estacionamento</a>

    </main>
</div>

<?php
aviso('aviso-outra-vaga', 'sucesso', 'Pedir outra vaga',
    'Queres pedir outra vaga? A vaga ' . $vaga . ' mantém-se atribuída até receberes uma nova indicação.',
    '<a class="btn btn-rapidspot w-100 mb-3" href="vaga-ocupada.php">Pedir nova vaga</a>'
    . '<button type="button" class="btn btn-secundario w-100" data-bs-dismiss="modal">Cancelar</button>');

include __DIR__ . '/../includes/rodape.php';
