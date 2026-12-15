<?php
// Funções da recuperação da palavra-passe (usadas pelo condutor e pelo admin).
// Precisa de $ligacao (includes/ligacao.php).

// Cria um link para o utilizador com este email e perfil.
// Devolve o código do link, ou '' se não existir conta.
function criar_recuperacao($ligacao, $email, $perfil)
{
    $comando = mysqli_prepare($ligacao, 'SELECT id_utilizador FROM utilizador WHERE email = ? AND perfil = ?');
    mysqli_stmt_bind_param($comando, 'ss', $email, $perfil);
    mysqli_stmt_execute($comando);
    $utilizador = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if (!$utilizador) {
        return '';
    }

    // 32 letras e números aleatórios, impossíveis de adivinhar
    $codigo = bin2hex(random_bytes(16));

    $comando = mysqli_prepare($ligacao, 'INSERT INTO recuperacao (id_utilizador, codigo, criado_em) VALUES (?, ?, NOW())');
    mysqli_stmt_bind_param($comando, 'is', $utilizador['id_utilizador'], $codigo);
    mysqli_stmt_execute($comando);

    return $codigo;
}

// Procura um link válido: existe, é deste perfil, ainda não foi usado e tem menos de 1 hora.
// Devolve a linha (id_recuperacao, id_utilizador) ou null.
function procurar_recuperacao($ligacao, $codigo, $perfil)
{
    $comando = mysqli_prepare($ligacao,
        'SELECT r.id_recuperacao, r.id_utilizador
         FROM recuperacao r JOIN utilizador u ON u.id_utilizador = r.id_utilizador
         WHERE r.codigo = ? AND u.perfil = ? AND r.usado_em IS NULL
           AND r.criado_em >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
    mysqli_stmt_bind_param($comando, 'ss', $codigo, $perfil);
    mysqli_stmt_execute($comando);

    return mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

// Grava a nova palavra-passe e marca o link como usado.
function usar_recuperacao($ligacao, $recuperacao, $nova)
{
    $hash = password_hash($nova, PASSWORD_DEFAULT);

    $comando = mysqli_prepare($ligacao, 'UPDATE utilizador SET palavra_passe = ? WHERE id_utilizador = ?');
    mysqli_stmt_bind_param($comando, 'si', $hash, $recuperacao['id_utilizador']);
    mysqli_stmt_execute($comando);

    $comando = mysqli_prepare($ligacao, 'UPDATE recuperacao SET usado_em = NOW() WHERE id_recuperacao = ?');
    mysqli_stmt_bind_param($comando, 'i', $recuperacao['id_recuperacao']);
    mysqli_stmt_execute($comando);
}
