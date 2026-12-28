<?php
// Configuração lida das variáveis de ambiente (Docker no PC ou Railway).
// Sem config.php a app usa este ficheiro; copiar para config.php só se for preciso mudar algo à mão.
$BD_SERVIDOR   = getenv('BD_SERVIDOR') ?: 'localhost';
$BD_PORTA      = (int) (getenv('BD_PORTA') ?: 3306);
$BD_UTILIZADOR = getenv('BD_UTILIZADOR') ?: 'root';
$BD_PASSE      = getenv('BD_PASSE') ?: '';
$BD_NOME       = getenv('BD_NOME') ?: 'rapidspot';

// Email da recuperação da palavra-passe (Brevo). Sem chave aparece o botão de demonstração.
$BREVO_CHAVE     = getenv('BREVO_CHAVE') ?: '';
$EMAIL_REMETENTE = getenv('EMAIL_REMETENTE') ?: '';
$SITE_ENDERECO   = getenv('SITE_ENDERECO') ?: 'http://localhost:8080';
