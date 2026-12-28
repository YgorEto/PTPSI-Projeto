<?php
// QR e senha para entrar no parque
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/senha.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · A tua entrada';
$pagina = 'entrada';
$id_utilizador = $_SESSION['id_utilizador'];

// já está estacionado: não pede outra entrada
if (estadia_atual($ligacao, $id_utilizador)) {
    header('Location: /condutor/vaga.php');
    exit;
}
$id_parque = (int) ($_GET['parque'] ?? 0);

// o parque tem de existir
$comando = mysqli_prepare($ligacao,
    "SELECT e.nome, e.id_empresa, u.id_empresa AS minha_empresa,
            (SELECT COUNT(*) FROM vaga v WHERE v.id_estacionamento = e.id_estacionamento AND v.estado = 'livre') AS livres
     FROM estacionamento e, utilizador u
     WHERE e.id_estacionamento = ? AND u.id_utilizador = ?");
mysqli_stmt_bind_param($comando, 'ii', $id_parque, $id_utilizador);
mysqli_stmt_execute($comando);
$parque = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

// sem empresa ou da minha empresa, e com vagas livres
$pode_entrar = $parque
    && ($parque['id_empresa'] === null || $parque['id_empresa'] == $parque['minha_empresa'])
    && $parque['livres'] > 0;
if (!$pode_entrar) {
    header('Location: /condutor/inicio.php');
    exit;
}

$id_condutor = id_condutor($ligacao, $id_utilizador, $id_parque);

// passou o tempo: só se gera outra com "Tentar de novo"
if (!isset($_GET['nova']) && senha_expirada($ligacao, $id_condutor)) {
    header('Location: /condutor/entrada-expirada.php?parque=' . $id_parque);
    exit;
}

$dados = senha_entrada($ligacao, $id_condutor, $id_parque);

$tipo_senha = 'entrada';
$qr_texto = $dados['codigo'];
$senha = substr($dados['codigo'], 0, 3) . ' ' . substr($dados['codigo'], 3);
$segundos = $dados['segundos'];
$tempo = intdiv($segundos, 60) . ':' . sprintf('%02d', $segundos % 60);

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <!-- quando a cancela ler a senha (noutro aparelho) a página passa sozinha para a vaga -->
    <main class="conteudo-condutor" data-esperar="dentro" data-ir="vaga.php">

        <h1 class="titulo">A tua entrada</h1>
        <p class="subtitulo mb-3">Apresenta o QR na cancela ou utiliza a senha de entrada.</p>

        <p class="local"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque['nome']) ?></p>

        <?php include __DIR__ . '/../includes/cartao-qr.php'; ?>

        <div class="cartao validade">
            <i class="bi bi-clock" aria-hidden="true"></i> Válido
            <span data-segundos="<?= $segundos ?>" data-expira="entrada-expirada.php?parque=<?= $id_parque ?>"><?= $tempo ?></span>
        </div>
    </main>
</div>
<script src="/js/qrcode.min.js?v=<?= filemtime(__DIR__ . '/../js/qrcode.min.js') ?>"></script>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
