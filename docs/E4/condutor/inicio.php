<?php
// Página inicial do condutor
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Início';
$pagina = 'inicio';
$id_utilizador = $_SESSION['id_utilizador'];
// só o primeiro nome, como na saída
$nome = explode(' ', trim($_SESSION['nome']))[0];

// se já estiver estacionado mostra a vaga em vez do botão de entrar
$estadia = estadia_atual($ligacao, $id_utilizador);

// empresa do condutor (pode não ter)
$comando = mysqli_prepare($ligacao, 'SELECT id_empresa FROM utilizador WHERE id_utilizador = ?');
mysqli_stmt_bind_param($comando, 'i', $id_utilizador);
mysqli_stmt_execute($comando);
$minha_empresa = mysqli_fetch_assoc(mysqli_stmt_get_result($comando))['id_empresa'];

// todos os parques
$resultado = mysqli_query($ligacao, 'SELECT id_estacionamento, id_empresa, nome FROM estacionamento ORDER BY nome');
$parques = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

// parque escolhido: o do endereço, senão onde estou estacionado, senão o da minha empresa, senão o 1.º sem empresa
$id_escolhido = (int) ($_GET['parque'] ?? $_POST['parque'] ?? ($estadia['id_parque'] ?? 0));
$parque = null;
foreach ($parques as $p) {
    if ($p['id_estacionamento'] == $id_escolhido) {
        $parque = $p;
    }
}
if (!$parque) {
    $parque = $parques[0];
    foreach ($parques as $p) {
        if ($p['id_empresa'] === null) {
            $parque = $p;
            break;
        }
    }
    foreach ($parques as $p) {
        if ($minha_empresa !== null && $p['id_empresa'] == $minha_empresa) {
            $parque = $p;
        }
    }
}
$id_parque = $parque['id_estacionamento'];

// pedido do código da empresa
$erro_codigo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = strtoupper(trim($_POST['codigo_empresa'] ?? ''));

    $comando = mysqli_prepare($ligacao, 'SELECT id_empresa FROM empresa WHERE codigo = ?');
    mysqli_stmt_bind_param($comando, 's', $codigo);
    mysqli_stmt_execute($comando);
    $empresa = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if ($empresa && $empresa['id_empresa'] == $parque['id_empresa']) {
        // fica guardado no perfil
        $comando = mysqli_prepare($ligacao, 'UPDATE utilizador SET id_empresa = ? WHERE id_utilizador = ?');
        mysqli_stmt_bind_param($comando, 'ii', $empresa['id_empresa'], $id_utilizador);
        mysqli_stmt_execute($comando);
        header('Location: /condutor/entrada.php?parque=' . $id_parque);
        exit;
    }
    $erro_codigo = 'O código não é desta empresa.';
}

// lotação do parque
$comando = mysqli_prepare($ligacao, "SELECT COUNT(*) AS total, SUM(estado = 'livre') AS livres FROM vaga WHERE id_estacionamento = ?");
mysqli_stmt_bind_param($comando, 'i', $id_parque);
mysqli_stmt_execute($comando);
$lotacao = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
$total_vagas = (int) $lotacao['total'];
$livres = (int) $lotacao['livres'];
$ocupadas = $total_vagas - $livres;
$percentagem = $total_vagas > 0 ? round($livres / $total_vagas * 100) : 0;

// parque sem empresa ou da minha empresa: entra logo
$pode_entrar = $parque['id_empresa'] === null || $parque['id_empresa'] == $minha_empresa;

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Olá, <?= htmlspecialchars($nome) ?></h1>
        <p class="subtitulo">Vamos encontrar o teu lugar?</p>

        <form method="get" action="inicio.php" class="campo">
            <label class="rotulo" for="parque">Estacionamento</label>
            <select class="form-select" id="parque" name="parque" onchange="this.form.submit()">
                <?php foreach ($parques as $p): ?>
                    <option value="<?= $p['id_estacionamento'] ?>"<?= $p['id_estacionamento'] == $id_parque ? ' selected' : '' ?>>
                        <?= htmlspecialchars($p['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="cartao mb-4">
            <div class="caixa-clara ilustracao-lotacao mb-3">
                <span class="linha-vaga"></span>
                <i class="bi bi-car-front" aria-hidden="true"></i>
                <span class="linha-vaga"></span>
                <span class="p-azul">P</span>
            </div>
            <p class="texto-cinza mb-1">Disponibilidade atual</p>
            <p class="lotacao-numeros">
                <?= $livres ?> <?= $livres === 1 ? 'vaga livre' : 'vagas livres' ?> · <?= $ocupadas ?> <?= $ocupadas === 1 ? 'ocupada' : 'ocupadas' ?></p>
            <div class="barra-lotacao"><span style="width: <?= $percentagem ?>%"></span></div>
        </div>

        <?php if ($estadia): ?>
            <a class="btn btn-rapidspot w-100" href="vaga.php">
                <i class="bi bi-p-square"></i> Ver a minha vaga
            </a>
            <p class="texto-cinza text-center mt-3">
                Estás estacionado na vaga <?= htmlspecialchars($estadia['numero']) ?> (piso <?= (int) $estadia['piso'] ?>) do <?= htmlspecialchars($estadia['parque']) ?>.
            </p>
        <?php elseif ($livres === 0): ?>
            <p class="texto-cheio">Cheio</p>
        <?php else: ?>
            <?php if ($pode_entrar): ?>
                <a class="btn btn-rapidspot w-100" href="entrada.php?parque=<?= $id_parque ?>">
                    <i class="bi bi-arrow-right"></i> Entrar no estacionamento
                </a>
            <?php else: ?>
                <button type="button" class="btn btn-rapidspot w-100" data-bs-toggle="modal" data-bs-target="#aviso-codigo">
                    <i class="bi bi-arrow-right"></i> Entrar no estacionamento
                </button>
            <?php endif; ?>
            <p class="texto-cinza text-center mt-3">A seguir, terás um QR e uma senha para apresentar na entrada.</p>
        <?php endif; ?>

    </main>
</div>

<?php
// pedido do código quando o parque é de outra empresa
$formulario_codigo = '
    <form method="post" action="inicio.php">
        <input type="hidden" name="parque" value="' . $id_parque . '">
        <div class="campo' . ($erro_codigo ? ' com-erro' : '') . '">
            <label class="rotulo" for="codigo_empresa">Código da empresa</label>
            <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa"
                   placeholder="Introduz o código" maxlength="16" required>
            ' . ($erro_codigo ? '<p class="erro">' . $erro_codigo . '</p>' : '') . '
        </div>
        <button type="submit" class="btn btn-rapidspot w-100 mb-3">Continuar</button>
        <button type="button" class="btn btn-secundario w-100" data-bs-dismiss="modal">Cancelar</button>
    </form>';

aviso('aviso-codigo', 'info', 'Pedir código da empresa',
    'Introduz o código fornecido pela tua empresa para continuar.',
    $formulario_codigo, '', $erro_codigo !== '', false);

include __DIR__ . '/../includes/rodape.php';
