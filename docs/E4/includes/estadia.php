<?php
// Estacionamento em curso do condutor: vaga, troca de vaga, pedidos e saída

// última entrada lida na cancela sem saída lida depois (null se não está estacionado)
function estadia_atual($ligacao, $id_utilizador)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT c.id_condutor, c.id_estacionamento AS id_parque, e.nome AS parque,
                s.id_senha, s.id_vaga, s.usada_em AS entrou_em, v.numero, v.piso
         FROM senha s
         JOIN condutor c ON c.id_condutor = s.id_condutor
         JOIN estacionamento e ON e.id_estacionamento = c.id_estacionamento
         JOIN vaga v ON v.id_vaga = s.id_vaga
         WHERE c.id_utilizador = ? AND s.tipo = 'entrada' AND s.usada_em IS NOT NULL
         AND NOT EXISTS (SELECT 1 FROM senha s2 WHERE s2.id_condutor = s.id_condutor
                         AND s2.tipo = 'saida' AND s2.usada_em IS NOT NULL AND s2.id_senha > s.id_senha)
         ORDER BY s.id_senha DESC LIMIT 1");
    mysqli_stmt_bind_param($comando, 'i', $id_utilizador);
    mysqli_stmt_execute($comando);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

// vagas do parque pela ordem em que são dadas
function vagas_parque($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        'SELECT id_vaga, numero, piso, estado FROM vaga WHERE id_estacionamento = ?
         ORDER BY piso, LENGTH(numero), numero');
    mysqli_stmt_bind_param($comando, 'i', $id_parque);
    mysqli_stmt_execute($comando);
    return mysqli_fetch_all(mysqli_stmt_get_result($comando), MYSQLI_ASSOC);
}

// passa o condutor para outra vaga livre do mesmo parque (false se já não estiver livre)
function trocar_vaga($ligacao, $estadia, $id_vaga_nova, $antiga_ocupada)
{
    mysqli_begin_transaction($ligacao);

    $comando = mysqli_prepare($ligacao,
        "SELECT id_vaga FROM vaga WHERE id_vaga = ? AND id_estacionamento = ? AND estado = 'livre' FOR UPDATE");
    mysqli_stmt_bind_param($comando, 'ii', $id_vaga_nova, $estadia['id_parque']);
    mysqli_stmt_execute($comando);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($comando))) {
        mysqli_rollback($ligacao);
        return false;
    }

    $comando = mysqli_prepare($ligacao, "UPDATE vaga SET estado = 'ocupada' WHERE id_vaga = ?");
    mysqli_stmt_bind_param($comando, 'i', $id_vaga_nova);
    mysqli_stmt_execute($comando);

    // obstruída fica ocupada até o admin a libertar
    $estado_antiga = $antiga_ocupada ? 'ocupada' : 'livre';
    $comando = mysqli_prepare($ligacao, 'UPDATE vaga SET estado = ? WHERE id_vaga = ?');
    mysqli_stmt_bind_param($comando, 'si', $estado_antiga, $estadia['id_vaga']);
    mysqli_stmt_execute($comando);

    $comando = mysqli_prepare($ligacao, 'UPDATE senha SET id_vaga = ? WHERE id_senha = ?');
    mysqli_stmt_bind_param($comando, 'ii', $id_vaga_nova, $estadia['id_senha']);
    mysqli_stmt_execute($comando);

    // a senha de saída que já exista também passa para a vaga nova
    $comando = mysqli_prepare($ligacao,
        "UPDATE senha SET id_vaga = ? WHERE id_condutor = ? AND tipo = 'saida' AND usada_em IS NULL AND id_senha > ?");
    mysqli_stmt_bind_param($comando, 'iii', $id_vaga_nova, $estadia['id_condutor'], $estadia['id_senha']);
    mysqli_stmt_execute($comando);

    mysqli_commit($ligacao);
    return true;
}

// grava o pedido de outra vaga (false se o motivo ou a descrição não servem)
function pedir_outra_vaga($ligacao, $estadia, $motivo, $descricao)
{
    $descricao = trim($descricao);
    if (!in_array($motivo, ['ocupada_ou_obstruida', 'veiculo_nao_cabe', 'outro'], true) || mb_strlen($descricao) > 255) {
        return false;
    }
    $descricao = $descricao === '' ? null : $descricao;

    $comando = mysqli_prepare($ligacao,
        "INSERT INTO pedido_outra_vaga (id_condutor, id_vaga, motivo, descricao, estado, criado_em)
         VALUES (?, ?, ?, ?, 'por_analisar', NOW())");
    mysqli_stmt_bind_param($comando, 'iiss', $estadia['id_condutor'], $estadia['id_vaga'], $motivo, $descricao);
    return mysqli_stmt_execute($comando);
}

// motivo do último pedido feito para a vaga atual nesta estadia
function ultimo_motivo($ligacao, $estadia)
{
    $comando = mysqli_prepare($ligacao,
        'SELECT motivo FROM pedido_outra_vaga WHERE id_condutor = ? AND id_vaga = ? AND criado_em >= ?
         ORDER BY id_pedido DESC LIMIT 1');
    mysqli_stmt_bind_param($comando, 'iis', $estadia['id_condutor'], $estadia['id_vaga'], $estadia['entrou_em']);
    mysqli_stmt_execute($comando);
    $linha = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
    return $linha ? $linha['motivo'] : null;
}

// true se nesta estadia já deixou uma vaga presa como obstruída (só pode uma)
function ja_prendeu_vaga($ligacao, $estadia)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT 1 FROM pedido_outra_vaga WHERE id_condutor = ? AND motivo = 'ocupada_ou_obstruida'
         AND criado_em >= ? AND id_vaga <> ? LIMIT 1");
    mysqli_stmt_bind_param($comando, 'isi', $estadia['id_condutor'], $estadia['entrou_em'], $estadia['id_vaga']);
    mysqli_stmt_execute($comando);
    return (bool) mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}

// última saída lida na cancela
function ultima_saida($ligacao, $id_utilizador)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT e.nome AS parque, s.usada_em
         FROM senha s
         JOIN condutor c ON c.id_condutor = s.id_condutor
         JOIN estacionamento e ON e.id_estacionamento = c.id_estacionamento
         WHERE c.id_utilizador = ? AND s.tipo = 'saida' AND s.usada_em IS NOT NULL
         ORDER BY s.id_senha DESC LIMIT 1");
    mysqli_stmt_bind_param($comando, 'i', $id_utilizador);
    mysqli_stmt_execute($comando);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
}
