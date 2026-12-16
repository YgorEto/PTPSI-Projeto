<?php
// Recuperar palavra-passe do admin
require __DIR__ . '/../includes/ligacao.php';
require __DIR__ . '/../includes/recuperacao.php';
require __DIR__ . '/../includes/email.php';

$titulo = 'rapidSpot · Recuperar palavra-passe';
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$codigo = '';
if ($enviado) {
    // o aviso aparece sempre, mesmo sem conta
    $codigo = criar_recuperacao($ligacao, trim($_POST['email'] ?? ''), 'administrador');
}

$demonstracao = '';
if ($codigo !== '') {
    $link = $SITE_ENDERECO . '/admin/nova-passe.php?codigo=' . $codigo;
    if ($BREVO_CHAVE === '') {
        // sem Brevo: o botão de demonstração faz de email
        $demonstracao = $link;
    } else {
        enviar_link_recuperacao(trim($_POST['email']), $link);
    }
}
$email = trim($_POST['email'] ?? '');
if ($email === '') {
    $email = 'o seu email';
}
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="entrada-admin">

    <?php include __DIR__ . '/../includes/painel-marca-admin.php'; ?>

    <main class="lado-entrada">
        <div class="cartao-admin cartao-entrada">
            <p class="mb-3">
                <a class="link-azul fw-normal small" href="login.php">
                    <i class="bi bi-arrow-left me-1"></i> Voltar ao início de sessão
                </a>
            </p>
            <h1 class="titulo-admin">Recuperar palavra-passe</h1>
            <p class="texto-cinza mb-4">Introduza o email da sua conta. Enviaremos um link para definir uma nova palavra-passe.</p>

            <form method="post" action="recuperar.php">
                <div class="campo">
                    <label class="rotulo" for="email">Email</label>
                    <div class="campo-caixa">
                        <input class="form-control" type="email" id="email" name="email"
                               placeholder="mariana.costa@parqueboavista.pt" autocomplete="email" required>
                        <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-rapidspot btn-admin w-100">Enviar link</button>
            </form>

            <p class="texto-cinza small mt-4 mb-0">Verifique também a pasta de correio não solicitado.</p>
        </div>

        <p class="texto-cinza small text-center mt-4">rapidSpot · Estacionar com simplicidade.</p>
    </main>

</div>

<?php
aviso('aviso-link', 'email', 'Link enviado',
    'Consulte ' . $email . ' e siga as instruções. Se não encontrar a mensagem, verifique o correio não solicitado.',
    '<div class="d-flex justify-content-end gap-2">'
    . ($demonstracao !== '' ? '<a class="btn btn-secundario texto-link btn-admin" href="' . $demonstracao . '">Abrir o link (demonstração)</a>' : '')
    . '<a class="btn btn-rapidspot btn-admin" href="login.php">Voltar ao início de sessão</a></div>',
    'Enviámos um link para recuperar a sua palavra-passe.', $enviado);

include __DIR__ . '/../includes/rodape.php';
