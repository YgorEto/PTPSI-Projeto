<?php
// Login do condutor.
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';

// Quem já entrou não precisa de ver o login
if (isset($_SESSION['perfil']) && $_SESSION['perfil'] === 'condutor') {
    header('Location: /condutor/inicio.php');
    exit;
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $palavra_passe = $_POST['palavra_passe'] ?? '';

    // Procura o condutor pelo email
    $comando = mysqli_prepare($ligacao, "SELECT id_utilizador, nome, palavra_passe, perfil FROM utilizador WHERE email = ? AND perfil = 'condutor'");
    mysqli_stmt_bind_param($comando, 's', $email);
    mysqli_stmt_execute($comando);
    $utilizador = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if ($utilizador && password_verify($palavra_passe, $utilizador['palavra_passe'])) {
        session_regenerate_id(true);
        $_SESSION['id_utilizador'] = $utilizador['id_utilizador'];
        $_SESSION['nome'] = $utilizador['nome'];
        $_SESSION['perfil'] = $utilizador['perfil'];
        header('Location: /condutor/inicio.php');
        exit;
    }

    $erro = 'Email ou palavra-passe incorretos.';
}

$titulo = 'rapidSpot · Entrar';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <h1 class="titulo">Bem-Vindo</h1>
        <p class="subtitulo">O teu lugar começa aqui.</p>

        <?php if ($erro !== '') { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php } ?>

        <form method="post" action="login.php">
            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <div class="campo-caixa">
                    <input class="form-control" type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($email) ?>"
                           placeholder="ana.martins@exemplo.pt" autocomplete="email" required>
                    <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
                </div>
            </div>

            <div class="campo">
                <label class="rotulo" for="palavra_passe">Palavra-passe</label>
                <div class="campo-caixa">
                    <input class="form-control" type="password" id="palavra_passe" name="palavra_passe"
                           autocomplete="current-password" required>
                    <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-rapidspot w-100">
                <i class="bi bi-arrow-right"></i> Entrar
            </button>
        </form>

        <p class="text-center mt-4 mb-5">
            <a class="link-azul" href="recuperar.php">Esqueci-me da palavra-passe</a>
        </p>

        <p class="text-center texto-cinza mb-2">Ainda não tens conta?</p>
        <a class="btn btn-secundario w-100 mb-4" href="criar-conta.php">Criar conta</a>

        <div class="cartao cartao-slogan">
            <i class="bi bi-car-front" aria-hidden="true"></i>
            <span>Menos voltas. Mais caminho.</span>
        </div>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
