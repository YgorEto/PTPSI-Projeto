<?php
// Login do administrador do estacionamento (ainda sem BD)
$titulo = 'rapidSpot · Administração';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="entrada-admin">

    <?php include __DIR__ . '/../includes/painel-marca-admin.php'; ?>

    <main class="lado-entrada">
        <div class="cartao-admin cartao-entrada">
            <p class="sobretitulo">ADMINISTRAÇÃO DO ESTACIONAMENTO</p>
            <h1 class="titulo-admin">Início de sessão</h1>
            <p class="texto-cinza mb-4">Bem-vindo(a) de volta. Entre para gerir o seu estacionamento.</p>

            <form method="post" action="login.php">
                <div class="campo">
                    <label class="rotulo" for="email">Email</label>
                    <div class="campo-caixa">
                        <input class="form-control" type="email" id="email" name="email"
                               placeholder="mariana.costa@parqueboavista.pt" autocomplete="email" required>
                        <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="campo mb-3">
                    <label class="rotulo" for="palavra_passe">Palavra-passe</label>
                    <div class="campo-caixa">
                        <input class="form-control" type="password" id="palavra_passe" name="palavra_passe"
                               autocomplete="current-password" required>
                        <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <p><a class="link-azul fw-normal" href="recuperar.php">Esqueci-me da palavra-passe</a></p>

                <button type="submit" class="btn btn-rapidspot btn-admin w-100">Entrar</button>
            </form>

            <p class="texto-cinza small mt-4 mb-0">Acesso reservado aos administradores do estacionamento.</p>
        </div>

        <p class="texto-cinza small text-center mt-4">rapidSpot · Estacionar com simplicidade.</p>
    </main>

</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
