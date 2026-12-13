<?php
// Editar perfil do admin (nome, email e palavra-passe)
$titulo = 'rapidSpot · Editar perfil';
$pagina = 'perfil';
$admin_nome = 'Mariana Costa';
$admin_email = 'mariana.costa@parqueboavista.pt';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';

$erros = [];
$guardado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? '';

    if ($nome === '') {
        $erros['nome'] = 'Introduza o seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Introduza um email válido.';
    }
    // a palavra-passe só muda se escrever uma nova
    if ($passe !== '' && strlen($passe) < 8) {
        $erros['palavra_passe'] = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    }

    $admin_email = $email;
    if ($nome !== '') {
        $admin_nome = $nome;
    }
    $guardado = empty($erros);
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
                                       value="<?= htmlspecialchars($admin_email) ?>" autocomplete="email" required>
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

                    <p class="fw-bold texto-azul mb-1">Parque da Boavista</p>
                    <p class="texto-cinza small">Avenida da Boavista, Porto</p>
                    <p class="texto-cinza small mb-0">O seu perfil permite gerir vagas, consultar movimentos e atualizar o código da empresa.</p>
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
