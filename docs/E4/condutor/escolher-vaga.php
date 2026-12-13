<?php
// O condutor diz em que vaga estacionou (dados de teste por agora)
$titulo = 'rapidSpot · Escolher outra vaga';
$pagina = 'vaga';

$vaga_atribuida = 12;
$vaga_escolhida = 14;
$ocupadas = [1, 3, 5, 7, 9, 11, 16, 20];
$vagas = [];
for ($i = 1; $i <= 20; $i++) {
    $vagas[$i] = in_array($i, $ocupadas) ? 'ocupada' : 'livre';
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Escolher outra vaga</h1>
        <p class="subtitulo">Seleciona a vaga onde estacionaste.</p>

        <form method="post" action="vaga.php?estado=confirmada">
            <?php include __DIR__ . '/../includes/grelha-vagas.php'; ?>

            <p class="linha-check">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <span id="vaga-selecionada">Vaga <?= $vaga_escolhida ?> selecionada</span>
            </p>

            <button type="submit" class="btn btn-rapidspot w-100">Confirmar</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="vaga.php">Voltar</a>
        </p>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
