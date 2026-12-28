<?php
// Editar perfil do admin (nome, email e palavra-passe)
require __DIR__ . '/../includes/admin.php';

$titulo = 'rapidSpot · Editar perfil';
$pagina = 'perfil';

$comando = mysqli_prepare($ligacao, 'SELECT email FROM utilizador WHERE id_utilizador = ?');
mysqli_stmt_bind_param($comando, 'i', $id_admin);
mysqli_stmt_execute($comando);
$admin_email = mysqli_fetch_assoc(mysqli_stmt_get_result($comando))['email'];

$erros = [];
$guardado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? '';

    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros['nome'] = 'Introduza o seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $erros['email'] = 'Introduza um email válido.';
    } else {
        $comando = mysqli_prepare($ligacao, 'SELECT 1 FROM utilizador WHERE email = ? AND id_utilizador <> ?');
        mysqli_stmt_bind_param($comando, 'si', $email, $id_admin);
        mysqli_stmt_execute($comando);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($comando))) {
            $erros['email'] = 'Esse email já está a ser usado.';
        }
    }
    // a palavra-passe só muda se escrever uma nova
    if ($passe !== '' && strlen($passe) < 8) {
        $erros['palavra_passe'] = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    }

    if (!$erros) {
        $comando = mysqli_prepare($ligacao, 'UPDATE utilizador SET nome = ?, email = ? WHERE id_utilizador = ?');
        mysqli_stmt_bind_param($comando, 'ssi', $nome, $email, $id_admin);
        mysqli_stmt_execute($comando);
        if ($passe !== '') {
            $hash = password_hash($passe, PASSWORD_DEFAULT);
            $comando = mysqli_prepare($ligacao, 'UPDATE utilizador SET palavra_passe = ? WHERE id_utilizador = ?');
            mysqli_stmt_bind_param($comando, 'si', $hash, $id_admin);
            mysqli_stmt_execute($comando);
        }
        // a barra já mostra o nome novo
        $_SESSION['nome'] = $nome;
        $admin_nome = $nome;
        $admin_email = $email;
        $guardado = true;
    }
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <h1 class="titulo-admin">Editar perfil</h1>
        <p class="texto-cinza mb-4">Mantenha os seus dados de administrador atualizados.</p>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="cartao-admin">
                    <h2 class="mb-3">Dados pessoais</h2>

                    <form method="post" action="perfil.php">
                        <div class="campo<?= isset($erros['nome']) ? ' com-erro' : '' ?>">
                            <label class="rotulo" for="nome">Nome</label>
                            <div class="campo-caixa">
                                <input class="form-control" type="text" id="nome" name="nome"
                                       value="<?= htmlspecialchars($_POST['nome'] ?? $admin_nome) ?>" autocomplete="name" required>
                                <i class="bi bi-person icone-campo" aria-hidden="true"></i>
                            </div>
                            <?php if (isset($erros['nome'])): ?>
                                <p class="erro"><?= $erros['nome'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="campo<?= isset($erros['email']) ? ' com-erro' : '' ?>">
                            <label class="rotulo" for="email">Email</label>
                            <div class="campo-caixa">
                                <input class="form-control" type="email" id="email" name="email"
                                       value="<?= htmlspecialchars($_POST['email'] ?? $admin_email) ?>" autocomplete="email" required>
                                <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
                            </div>
                            <?php if (isset($erros['email'])): ?>
                                <p class="erro"><?= $erros['email'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="campo<?= isset($erros['palavra_passe']) ? ' com-erro' : '' ?>">
                            <label class="rotulo" for="palavra_passe">Palavra-passe</label>
                            <div class="campo-caixa">
                                <input class="form-control" type="password" id="palavra_passe" name="palavra_passe"
                                       placeholder="••••••••••••" autocomplete="new-password">
                                <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                            <?php if (isset($erros['palavra_passe'])): ?>
                                <p class="erro"><?= $erros['palavra_passe'] ?></p>
                            <?php else: ?>
                                <p class="ajuda">Para alterar, introduza uma nova palavra-passe com pelo menos 8 caracteres.</p>
                            <?php endif; ?>
                        </div>

                        <hr class="separador-admin">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="texto-cinza small">As alterações aplicam-se à sua conta de acesso.</span>
                            <button type="submit" class="btn btn-rapidspot btn-admin">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cartao-admin">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar avatar-grande"><?= iniciais($admin_nome) ?></span>
                        <div>
                            <h2 class="mb-1"><?= htmlspecialchars($admin_nome) ?></h2>
                            <p class="texto-cinza mb-0">Administrador(a)</p>
                        </div>
                    </div>

                    <hr class="separador-admin">

                    <?php if ($parque): ?>
                        <p class="fw-bold texto-azul mb-1"><?= htmlspecialchars($parque_nome) ?></p>
                        <p class="texto-cinza small"><?= htmlspecialchars($parque['morada']) ?>, <?= htmlspecialchars($parque_cidade) ?></p>
                    <?php else: ?>
                        <p class="texto-cinza small">Ainda não tem um estacionamento atribuído.</p>
                    <?php endif; ?>
                    <?php if ($parque && $parque['id_empresa'] !== null): ?>
                        <p class="texto-cinza small mb-0">O seu perfil permite gerir vagas, consultar movimentos e atualizar o código da empresa.</p>
                    <?php else: ?>
                        <!-- parque sem empresa não tem código -->
                        <p class="texto-cinza small mb-0">O seu perfil permite gerir vagas e consultar movimentos.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
aviso('aviso-perfil', 'sucesso', 'Perfil guardado',
    'O perfil de ' . $admin_nome . ' está atualizado. Utilize ' . $admin_email . ' para aceder à sua conta.',
    '<div class="text-end"><button type="button" class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Continuar</button></div>',
    'Os seus dados foram guardados com sucesso.', $guardado);

include __DIR__ . '/../includes/rodape.php';
