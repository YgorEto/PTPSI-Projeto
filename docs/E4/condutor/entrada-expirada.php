<?php
// Quando o QR e a senha passam do tempo
$titulo = 'rapidSpot · Entrada expirada';
$pagina = 'entrada';
$id_parque = (int) ($_GET['parque'] ?? 0);
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Entrada expirada</h1>
        <p class="subtitulo">O QR e a senha expiraram. Podes tentar de novo ou voltar ao início.</p>

        <a class="btn btn-rapidspot w-100 mb-3" href="entrada.php?parque=<?= $id_parque ?>&amp;nova=1">Tentar de novo</a>
        <a class="btn btn-secundario texto-link w-100 mb-4" href="inicio.php">Voltar ao início</a>

        <div class="cartao">
            <h2 class="titulo-cartao">O que acontece agora</h2>
            <p class="texto-cinza mb-0">
                Se tentares de novo, a aplicação gera um novo QR e uma nova senha de entrada.
                Também podes voltar ao início e escolher outro estacionamento.
            </p>
        </div>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
