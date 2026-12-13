<?php
// Perfil do condutor (dados de teste por agora)
$titulo = 'rapidSpot · Perfil';
$pagina = 'perfil';

$nome = 'Ana Martins';
$email = 'ana.martins@exemplo.pt';
$codigo_empresa = 'ORIENTE';

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">O teu perfil</h1>
        <p class="subtitulo">Os teus dados, sempre à mão.</p>

        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="avatar-condutor"><?= iniciais($nome) ?></span>
            <div>
                <p class="nome-perfil mb-0"><?= htmlspecialchars($nome) ?></p>
                <p class="texto-cinza mb-0">Condutor rapidSpot</p>
            </div>
        </div>

        <form method="post" action="perfil.php">
            <div class="campo">
                <label class="rotulo" for="nome">Nome</label>
                <input class="form-control" type="text" id="nome" name="nome"
                       value="<?= htmlspecialchars($nome) ?>" autocomplete="name" required>
            </div>

            <div class="campo">
                <label class="rotulo" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" autocomplete="email" required>
            </div>

            <div class="campo">
                <label class="rotulo" for="codigo_empresa">Código da empresa</label>
                <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa"
                       value="<?= htmlspecialchars($codigo_empresa) ?>" maxlength="16">
            </div>

            <button type="submit" class="btn btn-rapidspot w-100 mt-2">Guardar</button>
        </form>

        <p class="text-center mt-4">
            <a class="link-azul" href="inicio.php">Voltar</a>
        </p>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
