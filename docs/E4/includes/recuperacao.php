<?php
// Recuperar palavra-passe (condutor e admin)

// Cria o link; devolve o código ou '' se a conta não existir
function criar_recuperacao($ligacao, $email, $perfil)
{
    $comando = mysqli_prepare($ligacao, 'SELECT id_utilizador FROM utilizador WHERE email = ? AND perfil = ?');
    mysqli_stmt_bind_param($comando, 'ss', $email, $perfil);
    mysqli_stmt_execute($comando);
    $utilizador = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if (!$utilizador) {
        return '';
    }

    // código aleatório; na BD fica só o cifrado
    $codigo = bin2hex(random_bytes(16));
    $cifrado = hash('sha256', $codigo);

    $comando = mysqli_prepare($ligacao, 'INSERT INTO recuperacao (id_utilizador, codigo, criado_em) VALUES (?, ?, NOW())');
    mysqli_stmt_bind_param($comando, 'is', $utilizador['id_utilizador'], $cifrado);
    mysqli_stmt_execute($comando);

    return $codigo;
}

// Link válido: deste perfil, por usar e com menos de 1 hora
function procurar_recuperacao($ligacao, $codigo, $perfil)
{
    $cifrado = hash('sha256', $codigo);
    $comando = mysqli_prepare($ligacao,
        'SELECT r.id_recuperacao, r.id_utilizador
         FROM recuperacao r JOIN utilizador u ON u.id_utilizador = r.id_utilizador
         WHERE r.codigo = ? AND u.perfil = ? AND r.usado_em IS NULL
           AND r.criado_em >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
    mysqli_stmt_bind_param($comando, 'ss', $cifrado, $perfil);
    mysqli_stmt_execute($comando);

    return mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

// Grava a nova palavra-passe e marca o link como usado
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
