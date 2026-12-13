<?php
// QR e senha para entrar no parque (dados de teste por agora)
$titulo = 'rapidSpot · A tua entrada';
$pagina = 'entrada';

$parque = 'Parque do Oriente';
$tipo_senha = 'entrada';
$senha = '483 729';
$tempo = '4:59';

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">A tua entrada</h1>
        <p class="subtitulo mb-3">Apresenta o QR na cancela ou utiliza a senha de entrada.</p>

        <p class="local"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque) ?></p>

        <?php include __DIR__ . '/../includes/cartao-qr.php'; ?>

        <div class="cartao validade">
            <i class="bi bi-clock" aria-hidden="true"></i> Válido <?= htmlspecialchars($tempo) ?>
        </div>

        <!-- para a demonstração: faz de conta que a cancela leu o QR -->
        <a class="btn btn-rapidspot w-100" href="vaga.php">Avançar (demonstração)</a>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
