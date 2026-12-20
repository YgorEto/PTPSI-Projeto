<?php
// Grelha para escolher uma vaga
// Antes do include definir $vagas (linhas de vagas_parque), $id_vaga_atribuida e $vaga_atribuida (número)
$id_vaga_escolhida = $id_vaga_escolhida ?? null;

// separa por piso quando há mais de um
$por_piso = [];
foreach ($vagas as $v) {
    $por_piso[$v['piso']][] = $v;
}
?>
<div class="cartao mb-4">
    <div class="legenda-vagas">
        <span><span class="quadrado"></span> Livre</span>
        <span><span class="quadrado ocupado"></span> Ocupada</span>
    </div>

    <?php foreach ($por_piso as $piso => $vagas_piso): ?>
        <?php if (count($por_piso) > 1): ?>
            <p class="piso-vagas">Piso <?= htmlspecialchars($piso) ?></p>
        <?php endif; ?>
        <div class="grelha-vagas">
            <?php foreach ($vagas_piso as $v): ?>
                <?php
                $ocupada = $v['estado'] !== 'livre';
                $classe = $ocupada ? 'vaga-ocupada' : 'vaga-livre';
                if ($v['id_vaga'] == $id_vaga_atribuida) {
                    $classe .= ' vaga-atribuida';
                }
                ?>
                <input type="radio" name="vaga" id="vaga-<?= $v['id_vaga'] ?>" value="<?= $v['id_vaga'] ?>"
                       data-numero="<?= htmlspecialchars($v['numero']) ?>" required<?= $ocupada ? ' disabled' : '' ?><?= $v['id_vaga'] == $id_vaga_escolhida ? ' checked' : '' ?>>
                <label for="vaga-<?= $v['id_vaga'] ?>" class="<?= $classe ?>">
                    <?= htmlspecialchars($v['numero']) ?><i class="bi bi-check2" aria-hidden="true"></i>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <p class="texto-cinza mt-3 mb-0">A tua vaga atribuída: <?= htmlspecialchars($vaga_atribuida) ?></p>
</div>
