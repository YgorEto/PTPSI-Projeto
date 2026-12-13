<?php
// Página só para testar as peças do admin (depois apagar)
$titulo = 'rapidSpot · Amostra administrador';
$pagina = 'painel';
$admin_nome = 'Mariana Costa';
$parque_nome = 'Parque da Boavista';
$parque_cidade = 'Porto · Piso 0';
include __DIR__ . '/../includes/cabecalho.php';

// vagas de teste, depois vêm da base de dados
$vagas = [
    ['A01', 'livre', '', ''],
    ['A02', 'ocupada', 'Ana Silva', '08:42'],
    ['A03', 'ocupada', 'Rui Costa', '09:10'],
    ['A04', 'livre', '', ''],
];
?>
<div class="ecra-admin">

    <?php include __DIR__ . '/../includes/barra-admin.php'; ?>

    <main class="conteudo-admin">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="titulo-admin">Painel do estacionamento</h1>
                <p class="texto-cinza mb-0">Uma visão geral das vagas do Parque da Boavista.</p>
            </div>
            <a class="btn btn-rapidspot btn-admin" href="#"><i class="bi bi-sliders"></i> Gerir vagas</a>
        </div>

        <!-- cartões de cima -->
        <div class="row g-4 mb-4">
            <div class="col-4">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Vagas livres</p>
                        <p class="numero mb-1">2</p>
                        <p class="texto-cinza mb-0 small">Disponíveis para estacionar</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-p-square"></i></span>
                </div>
            </div>
            <div class="col-4">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Vagas ocupadas</p>
                        <p class="numero mb-1">2</p>
                        <p class="texto-cinza mb-0 small">Veículos no estacionamento</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-car-front"></i></span>
                </div>
            </div>
            <div class="col-4">
                <div class="cartao-admin estatistica">
                    <div>
                        <p class="texto-cinza mb-1">Ocupação total</p>
                        <p class="numero mb-1">50%</p>
                        <p class="texto-cinza mb-0 small">4 vagas no piso 0</p>
                    </div>
                    <span class="icone-estatistica"><i class="bi bi-pie-chart"></i></span>
                </div>
            </div>
        </div>

        <!-- Tabela -->
        <div class="cartao-admin mb-4">
            <div class="d-flex justify-content-between mb-3">
                <h2 class="mb-0">Vagas do estacionamento · Piso 0</h2>
                <span class="texto-cinza small">Atualizado hoje às 10:30</span>
            </div>
            <table class="table tabela-admin">
                <thead>
                    <tr><th>Vaga</th><th>Estado</th><th>Condutor</th><th>Entrada</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($vagas as [$numero, $estado, $condutor, $hora]): ?>
                        <tr class="<?= $numero === 'A03' ? 'selecionada' : '' ?>">
                            <td class="fw-bold"><?= $numero ?></td>
                            <td><span class="etiqueta etiqueta-<?= $estado ?>"><?= ucfirst($estado) ?></span></td>
                            <td><?= $condutor ?: '—' ?></td>
                            <td class="texto-cinza"><?= $hora ?: '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- formulário -->
        <div class="row g-4">
            <div class="col-7">
                <div class="cartao-admin">
                    <h2 class="mb-3">Dados pessoais</h2>
                    <div class="campo">
                        <label class="rotulo" for="nome">Nome</label>
                        <div class="campo-caixa">
                            <input class="form-control" id="nome" value="Mariana Costa">
                            <i class="bi bi-person icone-campo" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="campo">
                        <label class="rotulo" for="passe">Palavra-passe</label>
                        <div class="campo-caixa">
                            <input class="form-control" type="password" id="passe" value="segredo123">
                            <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <p class="ajuda">Para alterar, introduza uma nova palavra-passe com pelo menos 8 caracteres.</p>
                    </div>
                    <button class="btn btn-rapidspot btn-admin">Guardar</button>
                    <button class="btn btn-secundario btn-admin ms-2"><i class="bi bi-plus-lg"></i> Acrescentar vaga</button>
                </div>
            </div>
            <div class="col-5">
                <div class="cartao-admin">
                    <h2 class="mb-3">Avisos sobrepostos</h2>
                    <button class="btn btn-secundario btn-admin w-100 mb-2" data-bs-toggle="modal" data-bs-target="#aviso-guardado">Sucesso</button>
                    <button class="btn btn-secundario btn-admin w-100 mb-2" data-bs-toggle="modal" data-bs-target="#aviso-ocupada">Erro</button>
                    <button class="btn btn-secundario btn-admin w-100" data-bs-toggle="modal" data-bs-target="#aviso-estado">Informação</button>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/rodape-admin.php'; ?>
</div>

<?php
aviso('aviso-guardado', 'sucesso', 'Perfil guardado',
    'O perfil de Mariana Costa está atualizado.',
    '<div class="text-end"><button class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Continuar</button></div>',
    'Os seus dados foram guardados com sucesso.');

aviso('aviso-ocupada', 'erro', 'Vaga ocupada',
    'Esta vaga está ocupada. Aguarde a saída do veículo e tente novamente quando a vaga estiver livre.',
    '<div class="text-end"><button class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Voltar à gestão de vagas</button></div>',
    'Não é possível retirar a vaga A03.');

aviso('aviso-estado', 'info', 'Estado da vaga',
    'O condutor Rui Costa entrou hoje às 09:10. A vaga não está disponível para retirar.',
    '<div class="text-end"><button class="btn btn-rapidspot btn-admin" data-bs-dismiss="modal">Fechar</button></div>',
    'A vaga A03 está ocupada.');

include __DIR__ . '/../includes/rodape.php';
