<?php
// Perfil do condutor
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
exigir_perfil('condutor');

$titulo = 'rapidSpot · Perfil';
$pagina = 'perfil';
$id_utilizador = $_SESSION['id_utilizador'];

// dados atuais
$comando = mysqli_prepare($ligacao, 'SELECT u.nome, u.email, e.codigo FROM utilizador u LEFT JOIN empresa e ON e.id_empresa = u.id_empresa WHERE u.id_utilizador = ?');
mysqli_stmt_bind_param($comando, 'i', $id_utilizador);
mysqli_stmt_execute($comando);
$dados = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

$nome = $dados['nome'];
$email = $dados['email'];
$codigo_empresa = $dados['codigo'] ?? '';
$nome_mostrado = $nome;

$erro_nome = '';
$erro_email = '';
$erro_codigo = '';
$guardado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $codigo_empresa = strtoupper(trim($_POST['codigo_empresa'] ?? ''));
    $id_empresa = null;

    if ($nome === '' || mb_strlen($nome) > 100) {
        $erro_nome = 'Escreve o teu nome (até 100 caracteres).';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $erro_email = 'O email não é válido.';
    } else {
        // o email não pode ser de outra conta
        $comando = mysqli_prepare($ligacao, 'SELECT id_utilizador FROM utilizador WHERE email = ? AND id_utilizador <> ?');
        mysqli_stmt_bind_param($comando, 'si', $email, $id_utilizador);
        mysqli_stmt_execute($comando);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($comando))) {
            $erro_email = 'Já existe uma conta com este email.';
        }
    }

    // código vazio = sem empresa
    if ($codigo_empresa !== '') {
        $comando = mysqli_prepare($ligacao, 'SELECT id_empresa FROM empresa WHERE codigo = ?');
        mysqli_stmt_bind_param($comando, 's', $codigo_empresa);
        mysqli_stmt_execute($comando);
        $empresa = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
        if ($empresa) {
            $id_empresa = $empresa['id_empresa'];
        } else {
            $erro_codigo = 'O código da empresa não existe.';
        }
    }

    if ($erro_nome === '' && $erro_email === '' && $erro_codigo === '') {
        $comando = mysqli_prepare($ligacao, 'UPDATE utilizador SET nome = ?, email = ?, id_empresa = ? WHERE id_utilizador = ?');
        mysqli_stmt_bind_param($comando, 'ssii', $nome, $email, $id_empresa, $id_utilizador);
        mysqli_stmt_execute($comando);
        $_SESSION['nome'] = $nome;
        $nome_mostrado = $nome;
        $guardado = true;
    }
}

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">O teu perfil</h1>
        <p class="subtitulo">Os teus dados, sempre à mão.</p>

        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="avatar-condutor"><?= htmlspecialchars(iniciais($nome_mostrado)) ?></span>
            <div>
                <p class="nome-perfil mb-0"><?= htmlspecialchars($nome_mostrado) ?></p>
                <p class="texto-cinza mb-0">Condutor rapidSpot</p>
            </div>
        </div>

        <form method="post" action="perfil.php">
            <div class="campo<?= $erro_nome ? ' com-erro' : '' ?>">
                <label class="rotulo" for="nome">Nome</label>
                <input class="form-control" type="text" id="nome" name="nome" maxlength="100"
                       value="<?= htmlspecialchars($nome) ?>" autocomplete="name" required>
                <?php if ($erro_nome): ?><p class="erro"><?= $erro_nome ?></p><?php endif; ?>
            </div>

            <div class="campo<?= $erro_email ? ' com-erro' : '' ?>">
                <label class="rotulo" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" maxlength="100"
                       value="<?= htmlspecialchars($email) ?>" autocomplete="email" required>
                <?php if ($erro_email): ?><p class="erro"><?= $erro_email ?></p><?php endif; ?>
            </div>

            <div class="campo<?= $erro_codigo ? ' com-erro' : '' ?>">
                <label class="rotulo" for="codigo_empresa">Código da empresa</label>
                <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa"
                       value="<?= htmlspecialchars($codigo_empresa) ?>" maxlength="16">
                <?php if ($erro_codigo): ?><p class="erro"><?= $erro_codigo ?></p><?php else: ?><p class="ajuda">Deixa vazio se não tens empresa.</p><?php endif; ?>
            </div>

            <button type="submit" class="btn btn-rapidspot w-100 mt-2">Guardar</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="inicio.php">Voltar</a>
        </p>

    </main>
</div>
<?php
aviso('aviso-perfil', 'sucesso', 'Perfil guardado', 'Os teus dados foram atualizados.',
    '<button type="button" class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>',
    '', $guardado);

include __DIR__ . '/../includes/rodape.php';
