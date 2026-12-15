<?php
// Página do link do email: definir a nova palavra-passe
require __DIR__ . '/../includes/ligacao.php';
require __DIR__ . '/../includes/recuperacao.php';

$titulo = 'rapidSpot · Nova palavra-passe';
// O código vem no link (GET) e depois no formulário (campo escondido)
$codigo = $_GET['codigo'] ?? $_POST['codigo'] ?? '';
$recuperacao = procurar_recuperacao($ligacao, $codigo, 'condutor');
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
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <?php if ($link_invalido): ?>

            <div class="icone-destaque"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></div>

            <h1 class="titulo">Link inválido ou expirado</h1>
            <p class="subtitulo">Este link já foi usado ou passou mais de 1 hora. Pede um novo link para recuperares o acesso.</p>

            <a class="btn btn-rapidspot w-100" href="recuperar.php">Pedir novo link</a>

            <p class="text-center mt-4">
                <a class="link-azul" href="login.php">Voltar</a>
            </p>

        <?php else: ?>

            <div class="icone-destaque"><i class="bi bi-shield-lock" aria-hidden="true"></i></div>

            <h1 class="titulo">Nova palavra-passe</h1>
            <p class="subtitulo">Escolhe uma nova palavra-passe para a tua conta.</p>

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
                        <p class="ajuda">Usa pelo menos 8 caracteres.</p>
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

                <button type="submit" class="btn btn-rapidspot w-100">Guardar</button>
            </form>

            <p class="text-center mt-4">
                <a class="link-azul" href="login.php">Voltar</a>
            </p>

        <?php endif; ?>

    </main>
</div>

<?php
aviso('aviso-guardado', 'sucesso', 'Palavra-passe alterada',
    'Já podes iniciar sessão com a nova palavra-passe.',
    '<a class="btn btn-rapidspot w-100" href="login.php">Iniciar sessão</a>',
    '', $guardado);

include __DIR__ . '/../includes/rodape.php';
