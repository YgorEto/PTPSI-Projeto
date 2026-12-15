<?php
// Recuperar palavra-passe
// Ainda não envia o email: o botão de demonstração abre o link que seria enviado
require __DIR__ . '/../includes/ligacao.php';
require __DIR__ . '/../includes/recuperacao.php';

$titulo = 'rapidSpot · Recuperar palavra-passe';
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$codigo = '';
if ($enviado) {
    // Se o email não tiver conta, o aviso aparece na mesma (não se revela quem tem conta)
    $codigo = criar_recuperacao($ligacao, trim($_POST['email'] ?? ''), 'condutor');
}

// Botão que faz de email (só aparece se a conta existir)
$demonstracao = '';
if ($codigo !== '') {
    $demonstracao = 'nova-passe.php?codigo=' . $codigo;
}
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <div class="icone-destaque"><i class="bi bi-key" aria-hidden="true"></i></div>

        <h1 class="titulo">Recuperar palavra-passe</h1>
        <p class="subtitulo">Indica o email da tua conta para recuperares o acesso.</p>

        <form method="post" action="recuperar.php">
            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <div class="campo-caixa">
                    <input class="form-control" type="email" id="email" name="email"
                           placeholder="ana.martins@exemplo.pt" autocomplete="email" required>
                    <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-rapidspot w-100">Enviar link</button>
        </form>

        <p class="text-center mt-4 mb-5">
            <a class="link-azul" href="login.php">Voltar</a>
        </p>

        <p class="texto-cinza">O link permite definir uma nova palavra-passe de forma segura.</p>

    </main>
</div>

<?php
aviso('aviso-link', 'email', 'Link enviado', 'Enviámos um link para o teu email',
    '<button type="button" class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>'
    . ($demonstracao !== '' ? '<a class="btn btn-secundario texto-link w-100 mt-2" href="' . $demonstracao . '">Abrir o link (demonstração)</a>' : ''),
    '', $enviado);

include __DIR__ . '/../includes/rodape.php';
