<?php
// Início das páginas do admin: sessão, ligação e o parque de quem entrou
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligacao.php';
require_once __DIR__ . '/componentes.php';
exigir_perfil('administrador');

$id_admin = $_SESSION['id_utilizador'];
$admin_nome = $_SESSION['nome'];

// parque deste administrador (null se ainda não tem nenhum)
$comando = mysqli_prepare($ligacao,
    'SELECT id_estacionamento, nome, cidade, morada, id_empresa FROM estacionamento
     WHERE id_administrador = ? ORDER BY id_estacionamento LIMIT 1');
mysqli_stmt_bind_param($comando, 'i', $id_admin);
mysqli_stmt_execute($comando);
$parque = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));
$parque_nome = $parque['nome'] ?? '';
$parque_cidade = $parque['cidade'] ?? '';

// vagas do parque com o condutor que lá está agora
function vagas_do_parque_admin($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT v.id_vaga, v.numero, v.piso, v.estado, dentro.condutor, dentro.entrou_em
         FROM vaga v
         LEFT JOIN (
             -- entradas lidas sem saída lida depois
             SELECT s.id_vaga, u.nome AS condutor, s.usada_em AS entrou_em
             FROM senha s
             JOIN condutor c ON c.id_condutor = s.id_condutor
             JOIN utilizador u ON u.id_utilizador = c.id_utilizador
             WHERE c.id_estacionamento = ? AND s.tipo = 'entrada' AND s.usada_em IS NOT NULL
             AND NOT EXISTS (SELECT 1 FROM senha s2 WHERE s2.id_condutor = s.id_condutor
                             AND s2.tipo = 'saida' AND s2.usada_em IS NOT NULL AND s2.id_senha > s.id_senha)
         ) dentro ON dentro.id_vaga = v.id_vaga
         WHERE v.id_estacionamento = ?
         ORDER BY v.piso, LENGTH(v.numero), v.numero");
    mysqli_stmt_bind_param($comando, 'ii', $id_parque, $id_parque);
    mysqli_stmt_execute($comando);
    return mysqli_fetch_all(mysqli_stmt_get_result($comando), MYSQLI_ASSOC);
}

// pedidos de outra vaga por analisar, por vaga
function pedidos_por_analisar($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT p.id_vaga, p.motivo, p.descricao, p.criado_em, u.nome AS condutor
         FROM pedido_outra_vaga p
         JOIN vaga v ON v.id_vaga = p.id_vaga
         JOIN condutor c ON c.id_condutor = p.id_condutor
         JOIN utilizador u ON u.id_utilizador = c.id_utilizador
         WHERE v.id_estacionamento = ? AND p.estado = 'por_analisar'
         ORDER BY p.id_pedido DESC");
    mysqli_stmt_bind_param($comando, 'i', $id_parque);
    mysqli_stmt_execute($comando);
    $pedidos = [];
    foreach (mysqli_fetch_all(mysqli_stmt_get_result($comando), MYSQLI_ASSOC) as $p) {
        $pedidos[$p['id_vaga']][] = $p;
    }
    return $pedidos;
}

// nova vaga no piso com o número mais baixo que falta (devolve o número)
function acrescentar_vaga($ligacao, $id_parque, $piso)
{
    $comando = mysqli_prepare($ligacao, 'SELECT numero FROM vaga WHERE id_estacionamento = ? AND piso = ?');
    mysqli_stmt_bind_param($comando, 'ii', $id_parque, $piso);
    mysqli_stmt_execute($comando);
    $existentes = array_column(mysqli_fetch_all(mysqli_stmt_get_result($comando), MYSQLI_ASSOC), 'numero');

    $numero = 1;
    while (in_array((string) $numero, $existentes, true)) {
        $numero++;
    }
    $numero = (string) $numero;

    $comando = mysqli_prepare($ligacao, "INSERT INTO vaga (id_estacionamento, numero, piso, estado) VALUES (?, ?, ?, 'livre')");
    mysqli_stmt_bind_param($comando, 'isi', $id_parque, $numero, $piso);
    mysqli_stmt_execute($comando);
    return $numero;
}

// tira a vaga se estiver livre e nunca tiver sido usada ('' se tirou, senão o motivo)
function tirar_vaga($ligacao, $id_parque, $id_vaga)
{
    $comando = mysqli_prepare($ligacao,
        'SELECT estado,
                (SELECT COUNT(*) FROM senha s WHERE s.id_vaga = v.id_vaga)
              + (SELECT COUNT(*) FROM pedido_outra_vaga p WHERE p.id_vaga = v.id_vaga) AS usos
         FROM vaga v WHERE id_vaga = ? AND id_estacionamento = ?');
    mysqli_stmt_bind_param($comando, 'ii', $id_vaga, $id_parque);
    mysqli_stmt_execute($comando);
    $vaga = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if (!$vaga) {
        return 'nao_existe';
    }
    if ($vaga['estado'] !== 'livre') {
        return 'ocupada';
    }
    if ($vaga['usos'] > 0) {
        return 'usada';
    }
    $comando = mysqli_prepare($ligacao, 'DELETE FROM vaga WHERE id_vaga = ?');
    mysqli_stmt_bind_param($comando, 'i', $id_vaga);
    mysqli_stmt_execute($comando);
    return '';
}

// pedidos da vaga passam a analisados
function marcar_analisado($ligacao, $id_parque, $id_vaga)
{
    $comando = mysqli_prepare($ligacao,
        "UPDATE pedido_outra_vaga p JOIN vaga v ON v.id_vaga = p.id_vaga
         SET p.estado = 'analisado' WHERE p.id_vaga = ? AND v.id_estacionamento = ? AND p.estado = 'por_analisar'");
    mysqli_stmt_bind_param($comando, 'ii', $id_vaga, $id_parque);
    mysqli_stmt_execute($comando);
}

// liberta uma vaga ocupada sem condutor lá dentro (obstruída)
function libertar_vaga($ligacao, $id_parque, $id_vaga)
{
    foreach (vagas_do_parque_admin($ligacao, $id_parque) as $v) {
        if ($v['id_vaga'] == $id_vaga && $v['estado'] === 'ocupada' && $v['condutor'] === null) {
            $comando = mysqli_prepare($ligacao, "UPDATE vaga SET estado = 'livre' WHERE id_vaga = ?");
            mysqli_stmt_bind_param($comando, 'i', $id_vaga);
            mysqli_stmt_execute($comando);
            marcar_analisado($ligacao, $id_parque, $id_vaga);
            return true;
        }
    }
    return false;
}

// quantas vagas continuam ocupadas com pedido de obstruída por analisar
function vagas_obstruidas($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT COUNT(DISTINCT p.id_vaga) AS total FROM pedido_outra_vaga p JOIN vaga v ON v.id_vaga = p.id_vaga
         WHERE v.id_estacionamento = ? AND v.estado = 'ocupada'
         AND p.motivo = 'ocupada_ou_obstruida' AND p.estado = 'por_analisar'");
    mysqli_stmt_bind_param($comando, 'i', $id_parque);
    mysqli_stmt_execute($comando);
    return (int) mysqli_fetch_assoc(mysqli_stmt_get_result($comando))['total'];
}

// hora de entrada: só a hora se foi hoje
function hora_entrada($data)
{
    if ($data === null) {
        return '—';
    }
    $quando = strtotime($data);
    return date('Y-m-d', $quando) === date('Y-m-d') ? date('H:i', $quando) : date('d/m H:i', $quando);
}

// entradas e saídas lidas na cancela num dia (uma página de cada vez)
function movimentos($ligacao, $id_parque, $data, $tipo, $pagina, $por_pagina)
{
    $filtro = "FROM senha s
               JOIN condutor c ON c.id_condutor = s.id_condutor
               JOIN utilizador u ON u.id_utilizador = c.id_utilizador
               LEFT JOIN vaga v ON v.id_vaga = s.id_vaga
               WHERE c.id_estacionamento = ? AND s.usada_em >= ? AND s.usada_em < ? + INTERVAL 1 DAY
               AND (? = 'todos' OR s.tipo = ?)";

    $comando = mysqli_prepare($ligacao, "SELECT COUNT(*) AS total $filtro");
    mysqli_stmt_bind_param($comando, 'issss', $id_parque, $data, $data, $tipo, $tipo);
    mysqli_stmt_execute($comando);
    $total = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($comando))['total'];

    $inicio = ($pagina - 1) * $por_pagina;
    $comando = mysqli_prepare($ligacao,
        "SELECT s.usada_em, s.tipo, v.numero, v.piso, u.nome AS condutor $filtro
         ORDER BY s.usada_em DESC, s.id_senha DESC LIMIT ? OFFSET ?");
    mysqli_stmt_bind_param($comando, 'issssii', $id_parque, $data, $data, $tipo, $tipo, $por_pagina, $inicio);
    mysqli_stmt_execute($comando);
    return ['linhas' => mysqli_fetch_all(mysqli_stmt_get_result($comando), MYSQLI_ASSOC), 'total' => $total];
}
