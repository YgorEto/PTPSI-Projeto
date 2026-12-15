<?php
// Página inicial do condutor (parques ainda com dados de teste)
require __DIR__ . '/../includes/sessao.php';
exigir_perfil('condutor');

// ?estado=cheio mostra o parque cheio, ?estado=codigo abre o pedido do código
$titulo = 'rapidSpot · Início';
$pagina = 'inicio';
$estado = $_GET['estado'] ?? '';

$nome = $_SESSION['nome'];
$parques = ['Parque do Oriente', 'Parque TechRibatejo'];
$total_vagas = 20;
$livres = $estado === 'cheio' ? 0 : 12;
$ocupadas = $total_vagas - $livres;
$percentagem = round($livres / $total_vagas * 100);

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Olá, <?= htmlspecialchars($nome) ?></h1>
        <p class="subtitulo">Vamos encontrar o teu lugar?</p>

        <div class="campo">
            <label class="rotulo" for="parque">Estacionamento</label>
            <select class="form-select" id="parque" name="parque">
                <?php foreach ($parques as $parque): ?>
                    <option><?= htmlspecialchars($parque) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="cartao mb-4">
            <div class="caixa-clara ilustracao-lotacao mb-3">
                <span class="linha-vaga"></span>
                <i class="bi bi-car-front" aria-hidden="true"></i>
                <span class="linha-vaga"></span>
                <span class="p-azul">P</span>
            </div>
            <p class="texto-cinza mb-1">Disponibilidade atual</p>
            <p class="lotacao-numeros"><?= $livres ?> vagas livres · <?= $ocupadas ?> ocupadas</p>
            <div class="barra-lotacao"><span style="width: <?= $percentagem ?>%"></span></div>
        </div>

        <?php if ($livres === 0): ?>
            <p class="texto-cheio">Cheio</p>
        <?php else: ?>
            <a class="btn btn-rapidspot w-100" href="entrada.php">
                <i class="bi bi-arrow-right"></i> Entrar no estacionamento
            </a>
            <p class="texto-cinza text-center mt-3">A seguir, terás um QR e uma senha para apresentar na entrada.</p>
        <?php endif; ?>

    </main>
</div>

<?php
// pedido do código quando o parque é de uma empresa
$formulario_codigo = '
    <form method="post" action="entrada.php">
        <div class="campo">
            <label class="rotulo" for="codigo_empresa">Código da empresa</label>
            <input class="form-control" type="text" id="codigo_empresa" name="codigo_empresa"
                   placeholder="Introduz o código" maxlength="16" required>
        </div>
        <button type="submit" class="btn btn-rapidspot w-100 mb-3">Continuar</button>
        <button type="button" class="btn btn-secundario w-100" data-bs-dismiss="modal">Cancelar</button>
    </form>';

aviso('aviso-codigo', 'info', 'Pedir código da empresa',
    'Introduz o código fornecido pela tua empresa para continuar.',
    $formulario_codigo, '', $estado === 'codigo', false);

include __DIR__ . '/../includes/rodape.php';
