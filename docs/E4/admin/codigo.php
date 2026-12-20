<?php
// Código da empresa: ver o atual e trocar por um novo
require __DIR__ . '/../includes/admin.php';

$titulo = 'rapidSpot · Código da empresa';
$pagina = 'codigo';

// empresa do parque (null se o parque não tem empresa)
$empresa = null;
if ($parque && $parque['id_empresa'] !== null) {
    $comando = mysqli_prepare($ligacao, 'SELECT id_empresa, codigo, codigo_atualizado_em FROM empresa WHERE id_empresa = ?');
    mysqli_stmt_bind_param($comando, 'i', $parque['id_empresa']);
    mysqli_stmt_execute($comando);
    $empresa = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

$codigo_novo = '';
$erro = '';
$guardado = false;

if ($empresa && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // passa para maiúsculas para o admin não ter de se preocupar
    $codigo_novo = strtoupper(trim($_POST['codigo'] ?? ''));

    $comando = mysqli_prepare($ligacao, 'SELECT 1 FROM empresa WHERE codigo = ? AND id_empresa <> ?');
    mysqli_stmt_bind_param($comando, 'si', $codigo_novo, $empresa['id_empresa']);
    mysqli_stmt_execute($comando);
    $repetido = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if (!preg_match('/^[A-Z0-9]{6,16}$/', $codigo_novo)) {
        $erro = 'O código tem de ter entre 6 e 16 letras ou algarismos, sem espaços.';
    } elseif ($codigo_novo === $empresa['codigo']) {
        $erro = 'O código novo tem de ser diferente do atual.';
    } elseif ($repetido) {
        $erro = 'Esse código já está a ser usado.';
    } else {
        $comando = mysqli_prepare($ligacao, 'UPDATE empresa SET codigo = ?, codigo_atualizado_em = NOW() WHERE id_empresa = ?');
        mysqli_stmt_bind_param($comando, 'si', $codigo_novo, $empresa['id_empresa']);
        mysqli_stmt_execute($comando);
        $empresa['codigo'] = $codigo_novo;
        $empresa['codigo_atualizado_em'] = date('Y-m-d H:i:s');
        $codigo_novo = '';
        $guardado = true;
    }
}

if ($empresa) {
    $codigo_atual = $empresa['codigo'];
    if ($guardado) {
        $atualizado = 'Código atualizado hoje às ' . date('H:i') . '.';
    } elseif ($empresa['codigo_atualizado_em'] !== null) {
        $atualizado = 'Código atualizado a ' . data_por_extenso($empresa['codigo_atualizado_em']) . '.';
    } else {
        $atualizado = 'O código só é atualizado depois de guardar.';
    }
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <h1 class="titulo-admin">Código da empresa</h1>
        <p class="texto-cinza mb-4">Consulte e atualize o código associado ao seu estacionamento.</p>

        <?php if (!$parque): ?>
            <div class="cartao-admin">
                <p class="mb-0">Ainda não tem um estacionamento atribuído.</p>
            </div>
        <?php elseif (!$empresa): ?>
            <div class="cartao-admin">
                <i class="bi bi-unlock fs-3 texto-azul"></i>
                <h2 class="mt-3 mb-3">Estacionamento aberto a todos</h2>
                <p class="texto-cinza mb-0">O <?= htmlspecialchars($parque_nome) ?> não pertence a nenhuma empresa: qualquer condutor pode entrar, por isso não há código para gerir.</p>
            </div>
        <?php else: ?>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="cartao-admin">
                    <h2 class="mb-3">Código de acesso da empresa</h2>

                    <div class="caixa-clara mb-4">
                        <p class="texto-cinza small mb-1">Código atual</p>
                        <p class="codigo-atual"><?= htmlspecialchars($codigo_atual) ?></p>
                        <p class="texto-cinza small mb-0"><?= htmlspecialchars($parque_nome) ?> · <?= htmlspecialchars($parque_cidade) ?></p>
                    </div>

                    <form method="post" action="codigo.php">
                        <div class="campo<?= $erro ? ' com-erro' : '' ?>">
                            <label class="rotulo" for="codigo">Código novo</label>
                            <input class="form-control" type="text" id="codigo" name="codigo"
                                   value="<?= htmlspecialchars($codigo_novo) ?>" placeholder="EMPRESA27"
                                   pattern="[A-Za-z0-9]{6,16}" maxlength="16" required>
                            <?php if ($erro): ?>
                                <p class="erro"><?= $erro ?></p>
                            <?php else: ?>
                                <p class="ajuda">Utilize entre 6 e 16 letras maiúsculas ou algarismos, sem espaços.</p>
                            <?php endif; ?>
                        </div>

                        <hr class="separador-admin">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="texto-cinza small"><?= $atualizado ?></span>
                            <button type="submit" class="btn btn-rapidspot btn-admin">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cartao-admin">
                    <i class="bi bi-key fs-3 texto-azul"></i>
                    <h2 class="mt-3 mb-3">Um código, a sua empresa</h2>
                    <p class="texto-cinza small">Este código identifica a empresa associada ao <?= htmlspecialchars($parque_nome) ?>. Partilhe-o apenas com pessoas autorizadas.</p>
                    <p class="texto-cinza small mb-0">Ao guardar um novo código, o anterior deixa de servir para novos condutores. Quem já o tem no perfil continua a entrar.</p>
                </div>
            </div>
        </div>

        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
if ($empresa) {
    aviso('aviso-codigo', 'sucesso', 'Código guardado',
        'O novo código é ' . $codigo_atual . '. O código anterior já não está disponível. Partilhe o novo código apenas com pessoas autorizadas.',
        '<div class="text-end"><button type="button" class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Continuar</button></div>',
        'O código da empresa foi atualizado com sucesso.', $guardado);
}

include __DIR__ . '/../includes/rodape.php';
