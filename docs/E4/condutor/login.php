<?php
// Login do condutor (ainda sem BD)
$titulo = 'rapidSpot · Entrar';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <h1 class="titulo">Bem-Vindo</h1>
        <p class="subtitulo">O teu lugar começa aqui.</p>

        <form method="post" action="login.php">
            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <div class="campo-caixa">
                    <input class="form-control" type="email" id="email" name="email"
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
