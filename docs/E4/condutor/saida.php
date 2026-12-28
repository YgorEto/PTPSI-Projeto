<?php
// QR e senha para sair do parque
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/cancela.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Saída';
$pagina = 'saida';
$id_utilizador = $_SESSION['id_utilizador'];

$estadia = estadia_atual($ligacao, $id_utilizador);
if (!$estadia) {
    // a cancela já leu a saída (ou nem chegou a entrar)
    header('Location: ' . (ultima_saida($ligacao, $id_utilizador) ? '/condutor/saida-concluida.php' : '/condutor/inicio.php'));
    exit;
}

$codigo = senha_saida($ligacao, $estadia);

// atalho: faz de conta que a cancela leu o QR
$motivo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lido = ler_senha($ligacao, $estadia['id_parque'], $codigo);
    if ($lido['abre']) {
        header('Location: /condutor/saida-concluida.php');
        exit;
    }
    $motivo = $lido['motivo'];
}

$nome = explode(' ', trim($_SESSION['nome']))[0];
$parque = $estadia['parque'];
$tipo_senha = 'saída';
$qr_texto = $codigo;
$senha = substr($codigo, 0, 3) . ' ' . substr($codigo, 3);

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <!-- quando a cancela ler a senha de saída a página passa sozinha para o fim -->
    <main class="conteudo-condutor" data-esperar="fora" data-ir="saida-concluida.php">

        <h1 class="titulo">Boa viagem, <?= htmlspecialchars($nome) ?></h1>
        <p class="subtitulo mb-3">Apresenta o QR na cancela ou utiliza a senha de saída.</p>

        <p class="local"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque) ?></p>

        <?php include __DIR__ . '/../includes/cartao-qr.php'; ?>

        <p class="texto-cinza text-center">A saída fica concluída após a leitura na cancela.</p>

        <a class="btn btn-rapidspot w-100 mb-3" href="vaga.php">Voltar</a>

        <form method="post" action="saida.php">
            <button type="submit" class="btn btn-secundario w-100">Ler na cancela (demonstração)</button>
        </form>

    </main>
</div>
<script src="/js/qrcode.min.js?v=<?= filemtime(__DIR__ . '/../js/qrcode.min.js') ?>"></script>
<?php
if ($motivo !== '') {
    aviso('nao-abre', 'erro', 'Não abre', $motivo,
        '<button type="button" class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>', '', true);
}
include __DIR__ . '/../includes/rodape.php';
