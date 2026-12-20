<?php
// O condutor diz em que vaga estacionou
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Escolher outra vaga';
$pagina = 'vaga';

$estadia = estadia_atual($ligacao, $_SESSION['id_utilizador']);
if (!$estadia) {
    header('Location: /condutor/inicio.php');
    exit;
}

$indisponivel = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trocar_vaga($ligacao, $estadia, (int) ($_POST['vaga'] ?? 0), false)) {
        header('Location: /condutor/vaga.php?estado=confirmada');
        exit;
    }
    $indisponivel = true;
}

$vagas = vagas_parque($ligacao, $estadia['id_parque']);
$id_vaga_atribuida = $estadia['id_vaga'];
$vaga_atribuida = $estadia['numero'];

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Escolher outra vaga</h1>
        <p class="subtitulo">Seleciona a vaga onde estacionaste.</p>

        <form method="post" action="escolher-vaga.php">
            <?php include __DIR__ . '/../includes/grelha-vagas.php'; ?>

            <p class="linha-check">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <span id="vaga-selecionada">Escolhe uma vaga livre</span>
            </p>

            <button type="submit" class="btn btn-rapidspot w-100">Confirmar</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="vaga.php">Voltar</a>
        </p>

    </main>
</div>
<?php
if ($indisponivel) {
    aviso('vaga-indisponivel', 'erro', 'Vaga indisponível', 'Essa vaga já não está livre. Escolhe outra.',
        '<button type="button" class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>', '', true);
}
include __DIR__ . '/../includes/rodape.php';
