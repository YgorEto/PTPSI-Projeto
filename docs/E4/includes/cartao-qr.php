<?php
// Cartão com o QR e a senha (usado na entrada e na saída)
// Antes do include definir $tipo_senha ('entrada' ou 'saída'), $senha e $qr_texto
?>
<div class="cartao cartao-qr">
    <div class="qr" data-qr="<?= htmlspecialchars($qr_texto) ?>"></div>
    <hr>
    <p class="texto-cinza mb-1">Senha de <?= htmlspecialchars($tipo_senha) ?></p>
    <p class="senha"><?= htmlspecialchars($senha) ?></p>
</div>
