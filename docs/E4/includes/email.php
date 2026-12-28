<?php
// Envia um email pela API do Brevo. Devolve true se correu bem.
function enviar_email($para, $assunto, $html)
{
    global $BREVO_CHAVE, $EMAIL_REMETENTE;

    $dados = [
        'sender'      => ['name' => 'rapidSpot', 'email' => $EMAIL_REMETENTE],
        'to'          => [['email' => $para]],
        'subject'     => $assunto,
        'htmlContent' => $html,
    ];

    $pedido = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt($pedido, CURLOPT_POST, true);
    curl_setopt($pedido, CURLOPT_HTTPHEADER, [
        'api-key: ' . $BREVO_CHAVE,
        'Content-Type: application/json',
        'Accept: application/json',
    ]);
    curl_setopt($pedido, CURLOPT_POSTFIELDS, json_encode($dados));
    curl_setopt($pedido, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($pedido, CURLOPT_TIMEOUT, 10);
    $resposta = curl_exec($pedido);
    $estado = curl_getinfo($pedido, CURLINFO_HTTP_CODE);
    $erro_rede = curl_error($pedido);
    curl_close($pedido);

    $correu_bem = $estado >= 200 && $estado < 300;
    // se o Brevo recusar, o motivo fica nos registos do servidor (não aparece no site)
    if (!$correu_bem) {
        error_log('Brevo recusou o email (' . $estado . '): ' . ($erro_rede ?: $resposta));
    }
    return $correu_bem;
}

// Email com o link para definir a nova palavra-passe
function enviar_link_recuperacao($para, $link)
{
    $html = '<p>Olá,</p>'
        . '<p>Pediste para recuperar a palavra-passe do rapidSpot. Abre o link para escolheres uma nova (vale 1 hora):</p>'
        . '<p><a href="' . htmlspecialchars($link) . '">' . htmlspecialchars($link) . '</a></p>'
        . '<p>Se não foste tu, ignora este email.</p>';

    return enviar_email($para, 'rapidSpot · Recuperar palavra-passe', $html);
}
