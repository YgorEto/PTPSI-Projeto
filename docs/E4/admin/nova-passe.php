<?php
// Página do link do email do admin: definir a nova palavra-passe
require __DIR__ . '/../includes/ligacao.php';
require __DIR__ . '/../includes/recuperacao.php';

$titulo = 'rapidSpot · Nova palavra-passe';
// O código vem no link (GET) e depois no formulário (campo escondido)
$codigo = $_GET['codigo'] ?? $_POST['codigo'] ?? '';
$recuperacao = procurar_recuperacao($ligacao, $codigo, 'administrador');
$link_invalido = !$recuperacao;

$erro_nova = '';
$erro_confirmar = '';
$guardado = false;

if (!$link_invalido && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova = $_POST['nova_passe'] ?? '';
    $confirmar = $_POST['confirmar_passe'] ?? '';

    if (strlen($nova) < 8) {
        $erro_nova = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    } elseif ($nova !== $confirmar) {
        $erro_confirmar = 'As palavras-passe não são iguais.';
    } else {
        usar_recuperacao($ligacao, $recuperacao, $nova);
        $guardado = true;
    }
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="entrada-admin">

    <?php include __DIR__ . '/../includes/painel-marca-admin.php'; ?>

    <main class="lado-entrada">
        <div class="cartao-admin cartao-entrada">

            <?php if ($link_invalido): ?>

                <p class="sobretitulo">ADMINISTRAÇÃO DO ESTACIONAMENTO</p>
                <h1 class="titulo-admin">Link inválido ou expirado</h1>
                <p class="texto-cinza mb-4">Este link já foi usado ou passou mais de 1 hora. Peça um novo link para recuperar o acesso.</p>

                <a class="btn btn-rapidspot btn-admin w-100" href="recuperar.php">Pedir novo link</a>

                <p class="mt-4 mb-0">
                    <a class="link-azul fw-normal small" href="login.php">
                        <i class="bi bi-arrow-left me-1"></i> Voltar ao início de sessão
                    </a>
                </p>

            <?php else: ?>

                <p class="sobretitulo">ADMINISTRAÇÃO DO ESTACIONAMENTO</p>
                <h1 class="titulo-admin">Nova palavra-passe</h1>
                <p class="texto-cinza mb-4">Escolha uma nova palavra-passe para a sua conta.</p>

                <form method="post" action="nova-passe.php">
                    <input type="hidden" name="codigo" value="<?= htmlspecialchars($codigo) ?>">
                    <div class="campo<?= $erro_nova ? ' com-erro' : '' ?>">
                        <label class="rotulo" for="nova_passe">Nova palavra-passe</label>
                        <div class="campo-caixa">
                            <input class="form-control" type="password" id="nova_passe" name="nova_passe"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <?php if ($erro_nova): ?>
                            <p class="erro"><?= $erro_nova ?></p>
                        <?php else: ?>
                            <p class="ajuda">Utilize pelo menos 8 caracteres.</p>
                        <?php endif; ?>
                    </div>

                    <div class="campo<?= $erro_confirmar ? ' com-erro' : '' ?>">
                        <label class="rotulo" for="confirmar_passe">Confirmar palavra-passe</label>
                        <div class="campo-caixa">
                            <input class="form-control" type="password" id="confirmar_passe" name="confirmar_passe"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <?php if ($erro_confirmar): ?>
                            <p class="erro"><?= $erro_confirmar ?></p>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-rapidspot btn-admin w-100">Guardar</button>
                </form>

                <p class="mt-4 mb-0">
                    <a class="link-azul fw-normal small" href="login.php">
                        <i class="bi bi-arrow-left me-1"></i> Voltar ao início de sessão
                    </a>
                </p>

            <?php endif; ?>

        </div>

        <p class="texto-cinza small text-center mt-4">rapidSpot · Estacionar com simplicidade.</p>
    </main>

</div>

<?php
aviso('aviso-guardado', 'sucesso', 'Palavra-passe alterada',
    'Já pode iniciar sessão com a nova palavra-passe.',
    '<div class="text-end"><a class="btn btn-rapidspot btn-admin" href="login.php">Iniciar sessão</a></div>',
    'A sua palavra-passe foi guardada com sucesso.', $guardado);

include __DIR__ . '/../includes/rodape.php';
