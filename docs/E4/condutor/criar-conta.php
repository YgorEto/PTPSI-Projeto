<?php
// Ecrã de criar conta (ainda não grava na BD)
$titulo = 'rapidSpot · Criar conta';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <h1 class="titulo">Criar conta</h1>
        <p class="subtitulo">Estacionar pode ser mais simples.</p>

        <form method="post" action="criar-conta.php">
            <div class="campo">
                <label class="rotulo" for="nome">Nome</label>
                <input class="form-control" type="text" id="nome" name="nome"
                       placeholder="Ana Martins" autocomplete="name" required>
            </div>

            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       placeholder="ana.martins@exemplo.pt" autocomplete="email" required>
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
                <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa"
                       placeholder="ORIENTE" maxlength="16" autocapitalize="characters">
            </div>

            <button type="submit" class="btn btn-rapidspot w-100 mt-2">Criar conta</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="login.php">Voltar</a>
        </p>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
