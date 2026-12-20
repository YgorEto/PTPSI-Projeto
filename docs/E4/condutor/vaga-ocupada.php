<?php
// Depois de pedir outra vaga, o condutor escolhe uma livre
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Vaga já ocupada';
$pagina = 'vaga';

$estadia = estadia_atual($ligacao, $_SESSION['id_utilizador']);
if (!$estadia) {
    header('Location: /condutor/inicio.php');
    exit;
}

$indisponivel = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // vaga obstruída continua ocupada (só uma por estadia), as outras ficam livres
    $antiga_ocupada = ultimo_motivo($ligacao, $estadia) === 'ocupada_ou_obstruida'
        && !ja_prendeu_vaga($ligacao, $estadia);
    if (trocar_vaga($ligacao, $estadia, (int) ($_POST['vaga'] ?? 0), $antiga_ocupada)) {
        header('Location: /condutor/vaga.php');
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

        <h1 class="titulo">Vaga já ocupada</h1>
        <p class="subtitulo">Essa vaga já está ocupada</p>

        <form method="post" action="vaga-ocupada.php">
            <?php include __DIR__ . '/../includes/grelha-vagas.php'; ?>

            <p class="linha-check"><i class="bi bi-check-circle" aria-hidden="true"></i> Escolhe uma vaga disponível</p>

            <button type="submit" class="btn btn-rapidspot w-100">Escolher outra</button>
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
