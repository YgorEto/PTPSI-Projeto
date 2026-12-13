<?php
// Cartão com o QR e a senha (usado na entrada e na saída)
// Antes do include definir $tipo_senha ('entrada' ou 'saída') e $senha
?>
<div class="cartao cartao-qr">
    <i class="bi bi-qr-code qr-demo" aria-hidden="true"></i>
    <p class="texto-cinza mb-0">QR de demonstração</p>
    <hr>
    <p class="texto-cinza mb-1">Senha de <?= htmlspecialchars($tipo_senha) ?></p>
    <p class="senha"><?= htmlspecialchars($senha) ?></p>
</div>
