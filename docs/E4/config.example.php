<?php
// Modelo de configuração.
// Copiar este ficheiro para config.php e preencher com os dados reais.
$BD_SERVIDOR   = getenv('BD_SERVIDOR') ?: 'localhost';
$BD_UTILIZADOR = getenv('BD_UTILIZADOR') ?: 'root';
$BD_PASSE      = getenv('BD_PASSE') ?: '';
$BD_NOME       = getenv('BD_NOME') ?: 'rapidspot';

// Email da recuperação da palavra-passe (Brevo). Sem chave aparece o botão de demonstração.
$BREVO_CHAVE     = getenv('BREVO_CHAVE') ?: '';
$EMAIL_REMETENTE = getenv('EMAIL_REMETENTE') ?: '';
$SITE_ENDERECO   = getenv('SITE_ENDERECO') ?: 'http://localhost:8080';
