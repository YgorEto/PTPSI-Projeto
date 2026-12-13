<?php
// Depois de a cancela ler a senha de saída
$titulo = 'rapidSpot · Até à próxima';
$pagina = 'saida';
$parque = 'Parque do Oriente';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor text-center">

        <div class="ilustracao-saida">
            <i class="bi bi-car-front" aria-hidden="true"></i>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </div>

        <h1 class="titulo">Até à próxima</h1>
        <p class="subtitulo">A tua saída está concluída. Obrigado por estacionares com a rapidSpot.</p>

        <div class="cartao text-start mb-4">
            <p class="local mb-0"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque) ?></p>
            <hr>
            <div class="d-flex justify-content-between">
                <span class="texto-cinza">Estacionamento</span>
                <strong class="texto-azul">Concluído</strong>
            </div>
        </div>

        <a class="btn btn-rapidspot w-100" href="inicio.php">Voltar ao início</a>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
