<?php
// Início das páginas do admin: sessão, ligação e o parque de quem entrou
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligacao.php';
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

// quantas vagas têm pedido de obstruída por analisar
function vagas_obstruidas($ligacao, $id_parque)
{
    $comando = mysqli_prepare($ligacao,
        "SELECT COUNT(DISTINCT p.id_vaga) AS total FROM pedido_outra_vaga p JOIN vaga v ON v.id_vaga = p.id_vaga
         WHERE v.id_estacionamento = ? AND p.motivo = 'ocupada_ou_obstruida' AND p.estado = 'por_analisar'");
    mysqli_stmt_bind_param($comando, 'i', $id_parque);
    mysqli_stmt_execute($comando);
    return (int) mysqli_fetch_assoc(mysqli_stmt_get_result($comando))['total'];
}
