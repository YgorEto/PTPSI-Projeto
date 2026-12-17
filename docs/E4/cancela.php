<?php
// Cancela simulada: escreve-se a senha e vê-se se abre
require __DIR__ . '/includes/ligacao.php';
require_once __DIR__ . '/includes/cancela.php';

$titulo = 'rapidSpot · Cancela';

$resultado = mysqli_query($ligacao, 'SELECT id_estacionamento, nome FROM estacionamento ORDER BY nome');
$parques = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

$id_parque = (int) ($_POST['parque'] ?? $parques[0]['id_estacionamento']);
$lido = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lido = ler_senha($ligacao, $id_parque, $_POST['senha'] ?? '');
}

include __DIR__ . '/includes/cabecalho.php';
?>
<div class="ecra-condutor">
    <main class="conteudo-condutor">

        <div class="topo-entrada"><?php logo(); ?></div>

        <div class="icone-destaque"><i class="bi bi-sign-stop" aria-hidden="true"></i></div>

        <h1 class="titulo">Cancela</h1>
        <p class="subtitulo">Escreve a senha de entrada ou de saída para abrir a cancela.</p>

        <form method="post" action="cancela.php">
            <div class="campo">
                <label class="rotulo" for="parque">Estacionamento</label>
                <select class="form-select" id="parque" name="parque">
                    <?php foreach ($parques as $p): ?>
                        <option value="<?= $p['id_estacionamento'] ?>" <?= $p['id_estacionamento'] == $id_parque ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label class="rotulo" for="senha">Senha</label>
                <div class="campo-caixa">
                    <input class="form-control" type="text" id="senha" name="senha" inputmode="numeric"
                           placeholder="483 729" autocomplete="off" required>
                    <i class="bi bi-123 icone-campo" aria-hidden="true"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-rapidspot w-100">Ler</button>
        </form>

    </main>
</div>

<?php
if ($lido) {
    $ok = '<button type="button" class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>';
    if ($lido['abre']) {
        $texto = $lido['tipo'] === 'entrada' ? 'Entrada · vaga ' . $lido['vaga'] : 'Saída';
        aviso('resultado', 'sucesso', 'Abre', $texto, $ok, '', true);
    } else {
        aviso('resultado', 'erro', 'Não abre', $lido['motivo'], $ok, '', true);
    }
}

include __DIR__ . '/includes/rodape.php';
