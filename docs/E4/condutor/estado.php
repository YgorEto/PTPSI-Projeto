<?php
// Responde "dentro" ou "fora": as páginas do QR perguntam isto para saber se a cancela já leu a senha
require __DIR__ . '/../includes/sessao.php';
require __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/estadia.php';
exigir_perfil('condutor');

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
echo estadia_atual($ligacao, $_SESSION['id_utilizador']) ? 'dentro' : 'fora';
