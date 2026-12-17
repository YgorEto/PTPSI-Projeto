<?php
// Cancela: valida a senha, dá ou liberta a vaga e regista a passagem
require_once __DIR__ . '/senha.php';

function ler_senha($ligacao, $id_parque, $codigo)
{
    // aceita "483 729"
    $codigo = preg_replace('/\D/', '', $codigo);
    $resposta = ['abre' => false, 'tipo' => null, 'vaga' => null, 'motivo' => ''];

    mysqli_begin_transaction($ligacao);

    // senha mais recente com este código neste parque
    $comando = mysqli_prepare($ligacao,
        "SELECT s.id_senha, s.id_vaga, s.tipo, s.usada_em,
                TIMESTAMPDIFF(SECOND, s.criada_em, NOW()) AS passados
         FROM senha s JOIN condutor c ON c.id_condutor = s.id_condutor
         WHERE c.id_estacionamento = ? AND s.codigo = ?
         ORDER BY s.id_senha DESC LIMIT 1 FOR UPDATE");
    mysqli_stmt_bind_param($comando, 'is', $id_parque, $codigo);
    mysqli_stmt_execute($comando);
    $senha = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

    if (!$senha) {
        $resposta['motivo'] = 'Senha não existe.';
    } elseif ($senha['usada_em'] !== null) {
        $resposta['motivo'] = 'Senha já usada.';
    } elseif ($senha['tipo'] === 'entrada' && $senha['passados'] >= VALIDADE_SENHA) {
        $resposta['motivo'] = 'Senha expirada.';
    } elseif ($senha['tipo'] === 'entrada') {
        // primeira vaga livre
        $comando = mysqli_prepare($ligacao,
            "SELECT id_vaga, numero FROM vaga WHERE id_estacionamento = ? AND estado = 'livre'
             ORDER BY piso, LENGTH(numero), numero LIMIT 1 FOR UPDATE");
        mysqli_stmt_bind_param($comando, 'i', $id_parque);
        mysqli_stmt_execute($comando);
        $vaga = mysqli_fetch_assoc(mysqli_stmt_get_result($comando));

        if (!$vaga) {
            $resposta['motivo'] = 'Parque cheio.';
        } else {
            $comando = mysqli_prepare($ligacao, "UPDATE vaga SET estado = 'ocupada' WHERE id_vaga = ?");
            mysqli_stmt_bind_param($comando, 'i', $vaga['id_vaga']);
            mysqli_stmt_execute($comando);

            $comando = mysqli_prepare($ligacao, 'UPDATE senha SET usada_em = NOW(), id_vaga = ? WHERE id_senha = ?');
            mysqli_stmt_bind_param($comando, 'ii', $vaga['id_vaga'], $senha['id_senha']);
            mysqli_stmt_execute($comando);

            $resposta = ['abre' => true, 'tipo' => 'entrada', 'vaga' => $vaga['numero'], 'motivo' => ''];
        }
    } else {
        // saída: liberta a vaga
        $comando = mysqli_prepare($ligacao, "UPDATE vaga SET estado = 'livre' WHERE id_vaga = ?");
        mysqli_stmt_bind_param($comando, 'i', $senha['id_vaga']);
        mysqli_stmt_execute($comando);

        $comando = mysqli_prepare($ligacao, 'UPDATE senha SET usada_em = NOW() WHERE id_senha = ?');
        mysqli_stmt_bind_param($comando, 'i', $senha['id_senha']);
        mysqli_stmt_execute($comando);

        $resposta = ['abre' => true, 'tipo' => 'saida', 'vaga' => null, 'motivo' => ''];
    }

    mysqli_commit($ligacao);
    return $resposta;
}
