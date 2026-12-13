<?php
// QR e senha para sair do parque (dados de teste por agora)
$titulo = 'rapidSpot · Saída';
$pagina = 'saida';

$nome = 'Ana';
$parque = 'Parque do Oriente';
$tipo_senha = 'saída';
$senha = '824 916';

include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Boa viagem, <?= htmlspecialchars($nome) ?></h1>
        <p class="subtitulo mb-3">Apresenta o QR na cancela ou utiliza a senha de saída.</p>

        <p class="local"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= htmlspecialchars($parque) ?></p>

        <?php include __DIR__ . '/../includes/cartao-qr.php'; ?>

        <p class="texto-cinza text-center">A saída fica concluída após a leitura na cancela.</p>

        <a class="btn btn-rapidspot w-100 mb-3" href="vaga.php">Voltar</a>

        <!-- para a demonstração: faz de conta que a cancela leu o QR -->
        <a class="btn btn-secundario w-100" href="saida-concluida.php">Avançar (demonstração)</a>

    </main>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
