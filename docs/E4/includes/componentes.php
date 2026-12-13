<?php
// Funções que usamos em várias páginas (o cabecalho.php já inclui este ficheiro)

// Logo do rapidSpot ($claro = true quando o fundo é azul)
function logo($claro = false, $link = '#')
{
    $classe = $claro ? 'logo logo-claro' : 'logo';
    echo '<a class="' . $classe . '" href="' . htmlspecialchars($link) . '">'
        . '<span class="logo-p">P</span> rapidSpot</a>';
}

// "Mariana Costa" fica "MC"
function iniciais($nome)
{
    $partes = preg_split('/\s+/', trim($nome));
    $primeira = mb_substr($partes[0], 0, 1);
    $ultima = count($partes) > 1 ? mb_substr(end($partes), 0, 1) : '';
    return mb_strtoupper($primeira . $ultima);
}

// Data tipo "17 de outubro de 2026"
function data_por_extenso($data = null)
{
    $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho',
              'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    $tempo = $data ? strtotime($data) : time();
    return date('j', $tempo) . ' de ' . $meses[date('n', $tempo) - 1] . ' de ' . date('Y', $tempo);
}

// Aviso por cima da página (modal do Bootstrap)
// $tipo: sucesso, email, erro ou info
// $aberto = true para abrir logo quando a página carrega
function aviso($id, $tipo, $titulo, $texto, $botoes, $destaque = '', $aberto = false, $com_icone = true)
{
    $icones = [
        'sucesso' => 'bi-check-circle',
        'email'   => 'bi-envelope-check',
        'erro'    => 'bi-exclamation-triangle',
        'info'    => 'bi-info-circle',
    ];
    $icone = $icones[$tipo] ?? 'bi-info-circle';
    $classe_aberto = $aberto ? ' aviso-abrir' : '';
    ?>
    <div class="modal fade aviso<?= $classe_aberto ?>" id="<?= htmlspecialchars($id) ?>" tabindex="-1"
         aria-labelledby="<?= htmlspecialchars($id) ?>-titulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?php if ($com_icone): ?>
                    <div class="aviso-icone aviso-<?= $tipo ?>"><i class="bi <?= $icone ?>"></i></div>
                <?php endif; ?>
                <h2 class="aviso-titulo" id="<?= htmlspecialchars($id) ?>-titulo"><?= htmlspecialchars($titulo) ?></h2>
                <?php if ($destaque !== ''): ?>
                    <p class="aviso-destaque<?= $tipo === 'erro' ? ' erro' : '' ?>"><?= htmlspecialchars($destaque) ?></p>
                <?php endif; ?>
                <p class="aviso-texto"><?= htmlspecialchars($texto) ?></p>
                <?= $botoes ?>
            </div>
        </div>
    </div>
    <?php
}
