<?php
// Código da empresa: ver o atual e trocar por um novo
$titulo = 'rapidSpot · Código da empresa';
$pagina = 'codigo';
$admin_nome = 'Mariana Costa';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';

// código de exemplo, depois vem da BD
$codigo_atual = 'BOAVISTA26';
$atualizado = 'Código atualizado a 2 de outubro de 2026.';

$codigo_novo = '';
$erro = '';
$guardado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // passa para maiúsculas para o admin não ter de se preocupar
    $codigo_novo = strtoupper(trim($_POST['codigo'] ?? ''));

    if (!preg_match('/^[A-Z0-9]{6,16}$/', $codigo_novo)) {
        $erro = 'O código tem de ter entre 6 e 16 letras ou algarismos, sem espaços.';
    } elseif ($codigo_novo === $codigo_atual) {
        $erro = 'O código novo tem de ser diferente do atual.';
    } else {
        $codigo_atual = $codigo_novo;
        $atualizado = 'Código atualizado hoje às ' . date('H:i') . '.';
        $codigo_novo = '';
        $guardado = true;
    }
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <h1 class="titulo-admin">Código da empresa</h1>
        <p class="texto-cinza mb-4">Consulte e atualize o código associado ao seu estacionamento.</p>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="cartao-admin">
                    <h2 class="mb-3">Código de acesso da empresa</h2>

                    <div class="caixa-clara mb-4">
                        <p class="texto-cinza small mb-1">Código atual</p>
                        <p class="codigo-atual"><?= htmlspecialchars($codigo_atual) ?></p>
                        <p class="texto-cinza small mb-0">Parque da Boavista · Porto</p>
                    </div>

                    <form method="post" action="codigo.php">
                        <div class="campo<?= $erro ? ' com-erro' : '' ?>">
                            <label class="rotulo" for="codigo">Código novo</label>
                            <input class="form-control" type="text" id="codigo" name="codigo"
                                   value="<?= htmlspecialchars($codigo_novo) ?>" placeholder="BOAVISTA27"
                                   pattern="[A-Za-z0-9]{6,16}" maxlength="16" required>
                            <?php if ($erro): ?>
                                <p class="erro"><?= $erro ?></p>
                            <?php else: ?>
                                <p class="ajuda">Utilize entre 6 e 16 letras maiúsculas ou algarismos, sem espaços.</p>
                            <?php endif; ?>
                        </div>

                        <hr class="separador-admin">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="texto-cinza small">
                                <?= $guardado ? $atualizado : 'O código só é atualizado depois de guardar.' ?>
                            </span>
                            <button type="submit" class="btn btn-rapidspot btn-admin">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cartao-admin">
                    <i class="bi bi-key fs-3 texto-azul"></i>
                    <h2 class="mt-3 mb-3">Um código, a sua empresa</h2>
                    <p class="texto-cinza small">Este código identifica a empresa associada ao Parque da Boavista. Partilhe-o apenas com pessoas autorizadas.</p>
                    <p class="texto-cinza small mb-0">Ao guardar um novo código, o anterior deixa de estar disponível.</p>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
aviso('aviso-codigo', 'sucesso', 'Código guardado',
    'O novo código é ' . $codigo_atual . '. O código anterior já não está disponível. Partilhe o novo código apenas com pessoas autorizadas.',
    '<div class="text-end"><button type="button" class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Continuar</button></div>',
    'O código da empresa foi atualizado com sucesso.', $guardado);

include __DIR__ . '/../includes/rodape.php';
