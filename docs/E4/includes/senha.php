<?php
// Senhas de entrada e de saída

// segundos que a senha vale
const VALIDADE_SENHA = 300;

// linha do condutor neste parque (criada na primeira entrada)
function id_condutor($ligacao, $id_utilizador, $id_parque)
{
    $comando = mysqli_prepare($ligacao, 'SELECT id_condutor FROM condutor WHERE id_utilizador = ? AND id_estacionamento = ?');
    mysqli_stmt_bind_param($comando, 'ii', $id_utilizador, $id_parque);
    mysqli_stmt_execute($comando);
    $linha = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
    if ($linha) {
        return (int) $linha['id_condutor'];
    }

    $comando = mysqli_prepare($ligacao, 'INSERT INTO condutor (id_utilizador, id_estacionamento) VALUES (?, ?)');
    mysqli_stmt_bind_param($comando, 'ii', $id_utilizador, $id_parque);
    mysqli_stmt_execute($comando);
    return mysqli_insert_id($ligacao);
}

// última senha de entrada (usada ou não)
function ultima_senha_entrada($ligacao, $id_condutor)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT codigo, usada_em, TIMESTAMPDIFF(SECOND, criada_em, NOW()) AS passados
         FROM senha WHERE id_condutor = ? AND tipo = 'entrada'
         ORDER BY id_senha DESC LIMIT 1");
    mysqli_stmt_bind_param($comando, 'i', $id_condutor);
    mysqli_stmt_execute($comando);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

// true se a última senha ficou por usar e passou do tempo
function senha_expirada($ligacao, $id_condutor)
{
    $ultima = ultima_senha_entrada($ligacao, $id_condutor);
    return $ultima && $ultima['usada_em'] === null && $ultima['passados'] >= VALIDADE_SENHA;
}

// devolve a senha válida ou cria uma nova
function senha_entrada($ligacao, $id_condutor, $id_parque)
{
    $ultima = ultima_senha_entrada($ligacao, $id_condutor);
    if ($ultima && $ultima['usada_em'] === null && $ultima['passados'] < VALIDADE_SENHA) {
        return ['codigo' => $ultima['codigo'], 'segundos' => VALIDADE_SENHA - (int) $ultima['passados']];
    }

    $codigo = codigo_livre($ligacao, $id_parque);
    $comando = mysqli_prepare($ligacao, "INSERT INTO senha (id_condutor, codigo, tipo, criada_em) VALUES (?, ?, 'entrada', NOW())");
    mysqli_stmt_bind_param($comando, 'is', $id_condutor, $codigo);
    mysqli_stmt_execute($comando);

    return ['codigo' => $codigo, 'segundos' => VALIDADE_SENHA];
}

// 6 algarismos que ninguém tenha por usar neste parque (entradas válidas e saídas)
function codigo_livre($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT 1 FROM senha s JOIN condutor c ON c.id_condutor = s.id_condutor
         WHERE c.id_estacionamento = ? AND s.codigo = ? AND s.usada_em IS NULL
         AND (s.tipo = 'saida' OR s.criada_em > NOW() - INTERVAL ? SECOND)");
    $validade = VALIDADE_SENHA;
    do {
        $codigo = sprintf('%06d', random_int(0, 999999));
        mysqli_stmt_bind_param($comando, 'isi', $id_parque, $codigo, $validade);
        mysqli_stmt_execute($comando);
        $repetida = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
    } while ($repetida);
    return $codigo;
}

// senha de saída desta estadia (a mesma até ser lida; não expira)
function senha_saida($ligacao, $estadia)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT codigo FROM senha WHERE id_condutor = ? AND tipo = 'saida' AND usada_em IS NULL AND id_senha > ?
         ORDER BY id_senha DESC LIMIT 1");
    mysqli_stmt_bind_param($comando, 'ii', $estadia['id_condutor'], $estadia['id_senha']);
    mysqli_stmt_execute($comando);
    $linha = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
    if ($linha) {
        return $linha['codigo'];
    }

    $codigo = codigo_livre($ligacao, $estadia['id_parque']);
    $comando = mysqli_prepare($ligacao,
        "INSERT INTO senha (id_condutor, id_vaga, codigo, tipo, criada_em) VALUES (?, ?, ?, 'saida', NOW())");
    mysqli_stmt_bind_param($comando, 'iis', $estadia['id_condutor'], $estadia['id_vaga'], $codigo);
    mysqli_stmt_execute($comando);
    return $codigo;
}
