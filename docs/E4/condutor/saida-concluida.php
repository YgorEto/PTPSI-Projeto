<?php
// Depois de a cancela ler a senha de saída
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Até à próxima';
$pagina = 'saida';

$saida = ultima_saida($ligacao, $_SESSION['id_utilizador']);
if (!$saida) {
    header('Location: /condutor/inicio.php');
    exit;
}
$parque = $saida['parque'];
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
