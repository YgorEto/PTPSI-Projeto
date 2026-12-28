<?php
// Criar conta de um novo condutor.
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';

// Quem já entrou não precisa de criar conta
if (isset($_SESSION['perfil']) && $_SESSION['perfil'] === 'condutor') {
    header('Location: /condutor/inicio.php');
    exit;
}

$erro = '';
$nome = '';
$email = '';
$codigo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $palavra_passe = $_POST['palavra_passe'] ?? '';
    $codigo = strtoupper(trim($_POST['codigo_empresa'] ?? ''));
    $id_empresa = null;

    // 1. Validar os campos
    if ($nome === '' || $email === '' || $palavra_passe === '') {
        $erro = 'Preenche o nome, o email e a palavra-passe.';
    } elseif (mb_strlen($nome) > 100) {
        $erro = 'O nome é demasiado longo.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $erro = 'O email não é válido.';
    } elseif (strlen($palavra_passe) < 8) {
        $erro = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    }

    // 2. O email não pode estar repetido
    if ($erro === '') {
        $comando = mysqli_prepare($ligacao, 'SELECT id_utilizador FROM utilizador WHERE email = ?');
        mysqli_stmt_bind_param($comando, 's', $email);
        mysqli_stmt_execute($comando);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($comando))) {
            $erro = 'Já existe uma conta com este email.';
        }
    }

    // 3. Se indicou um código, a empresa tem de existir
    if ($erro === '' && $codigo !== '') {
        $comando = mysqli_prepare($ligacao, 'SELECT id_empresa FROM empresa WHERE codigo = ?');
        mysqli_stmt_bind_param($comando, 's', $codigo);
        mysqli_stmt_execute($comando);
        $empresa = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
        if ($empresa) {
            $id_empresa = $empresa['id_empresa'];
        } else {
            $erro = 'O código da empresa não existe.';
        }
    }

    // 4. Guardar o condutor e iniciar a sessão
    if ($erro === '') {
        $hash = password_hash($palavra_passe, PASSWORD_DEFAULT);
        $comando = mysqli_prepare($ligacao, "INSERT INTO utilizador (id_empresa, nome, email, palavra_passe, perfil) VALUES (?, ?, ?, ?, 'condutor')");
        mysqli_stmt_bind_param($comando, 'isss', $id_empresa, $nome, $email, $hash);

        if (mysqli_stmt_execute($comando)) {
            session_regenerate_id(true);
            $_SESSION['id_utilizador'] = mysqli_insert_id($ligacao);
            $_SESSION['nome'] = $nome;
            $_SESSION['perfil'] = 'condutor';
            header('Location: /condutor/inicio.php');
            exit;
        }

        $erro = 'Não foi possível criar a conta. Tenta novamente.';
    }
}

$titulo = 'rapidSpot · Criar conta';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <h1 class="titulo">Criar conta</h1>
        <p class="subtitulo">Estacionar pode ser mais simples.</p>

        <?php if ($erro !== '') { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php } ?>

        <form method="post" action="criar-conta.php">
            <div class="campo">
                <label class="rotulo" for="nome">Nome</label>
                <input class="form-control" type="text" id="nome" name="nome" maxlength="100" value="<?= htmlspecialchars($nome) ?>"
                       placeholder="O teu nome" autocomplete="name" required>
            </div>

            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($email) ?>"
                       placeholder="o.teu.email@exemplo.pt" autocomplete="email" required>
            </div>

            <div class="campo">
                <label class="rotulo" for="palavra_passe">Palavra-passe</label>
                <div class="campo-caixa">
                    <input class="form-control" type="password" id="palavra_passe" name="palavra_passe"
                           autocomplete="new-password" minlength="8" required>
                    <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>
            </div>

            <div class="campo">
                <label class="rotulo" for="codigo_empresa">Código da empresa (opcional)</label>
                <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa" value="<?= htmlspecialchars($codigo) ?>"
                       placeholder="CODIGO2026" maxlength="16" autocapitalize="characters">
            </div>

            <button type="submit" class="btn btn-rapidspot w-100 mt-2">Criar conta</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="login.php">Voltar</a>
        </p>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
