<?php
// Grelha para escolher uma vaga
// Antes do include definir $vagas (numero => 'livre' ou 'ocupada'), $vaga_atribuida e $vaga_escolhida
?>
<div class="cartao mb-4">
    <div class="legenda-vagas">
        <span><span class="quadrado"></span> Livre</span>
        <span><span class="quadrado ocupado"></span> Ocupada</span>
    </div>

    <div class="grelha-vagas">
        <?php foreach ($vagas as $numero => $estado): ?>
            <?php
            $ocupada = $estado === 'ocupada';
            $classe = $ocupada ? 'vaga-ocupada' : 'vaga-livre';
            if ($numero == $vaga_atribuida) {
                $classe .= ' vaga-atribuida';
            }
            ?>
            <input type="radio" name="vaga" id="vaga-<?= $numero ?>" value="<?= $numero ?>"<?= $ocupada ? ' disabled' : '' ?><?= $numero == $vaga_escolhida ? ' checked' : '' ?>>
            <label for="vaga-<?= $numero ?>" class="<?= $classe ?>">
                <?= $numero ?><i class="bi bi-check2" aria-hidden="true"></i>
            </label>
        <?php endforeach; ?>
    </div>

    <p class="texto-cinza mt-3 mb-0">A tua vaga atribuída: <?= $vaga_atribuida ?></p>
</div>
