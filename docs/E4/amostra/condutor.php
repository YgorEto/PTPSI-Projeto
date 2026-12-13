<?php
// Página só para testar as peças do condutor (depois apagar)
$titulo = 'rapidSpot · Amostra condutor';
$pagina = 'inicio';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="ecra-condutor">

    <?php include __DIR__ . '/../includes/barra-condutor.php'; ?>

    <main class="conteudo-condutor">

        <h1 class="titulo">Olá, Ana</h1>
        <p class="subtitulo">Vamos encontrar o teu lugar?</p>

        <!-- campo com ícone -->
        <div class="campo">
            <label class="rotulo" for="email">Email</label>
            <div class="campo-caixa">
                <input class="form-control" type="email" id="email" placeholder="ana.martins@exemplo.pt">
                <i class="bi bi-envelope icone-campo" aria-hidden="true"></i>
            </div>
        </div>

        <!-- palavra-passe com olho -->
        <div class="campo">
            <label class="rotulo" for="passe">Palavra-passe</label>
            <div class="campo-caixa">
                <input class="form-control" type="password" id="passe" value="segredo123">
                <button type="button" class="icone-campo mostrar-passe" aria-label="Mostrar palavra-passe">
                    <i class="bi bi-eye-slash"></i>
                </button>
            </div>
        </div>

        <!-- lista -->
        <div class="campo">
            <label class="rotulo" for="parque">Estacionamento</label>
            <select class="form-select" id="parque">
                <option>Parque do Oriente</option>
                <option>Parque TechRibatejo</option>
            </select>
        </div>

        <!-- campo com erro -->
        <div class="campo com-erro">
            <label class="rotulo" for="codigo">Código da empresa</label>
            <input class="form-control" type="text" id="codigo" value="ERRADO">
            <p class="erro">Este código não corresponde a nenhuma empresa.</p>
        </div>

        <!-- lotação -->
        <div class="cartao mb-4">
            <div class="caixa-clara d-flex justify-content-center align-items-center gap-4 mb-3" style="height:120px">
                <i class="bi bi-car-front texto-azul" style="font-size:56px"></i>
                <span class="logo-p" style="width:64px;height:64px;font-size:40px;background:var(--azul);color:#fff">P</span>
            </div>
            <p class="texto-cinza mb-1">Disponibilidade atual</p>
            <p class="fw-bold texto-azul fs-5 mb-2">12 vagas livres · 8 ocupadas</p>
            <div class="barra-lotacao"><span style="width:60%"></span></div>
        </div>

        <p class="texto-cheio">Cheio</p>

        <!-- botões -->
        <button class="btn btn-rapidspot w-100 mb-3"><i class="bi bi-arrow-right"></i> Entrar no estacionamento</button>
        <button class="btn btn-secundario w-100 mb-3">Criar conta</button>
        <p class="text-center"><a class="link-azul" href="#">Voltar</a></p>

        <!-- avisos -->
        <hr>
        <p class="texto-cinza">Avisos sobrepostos:</p>
        <button class="btn btn-secundario w-100 mb-2" data-bs-toggle="modal" data-bs-target="#aviso-email">Link enviado</button>
        <button class="btn btn-secundario w-100 mb-2" data-bs-toggle="modal" data-bs-target="#aviso-outra-vaga">Pedir outra vaga</button>
    </main>
</div>

<?php
aviso('aviso-email', 'email', 'Link enviado', 'Enviámos um link para o teu email',
    '<button class="btn btn-rapidspot w-100" data-bs-dismiss="modal">OK</button>');

aviso('aviso-outra-vaga', 'sucesso', 'Pedir outra vaga',
    'Queres pedir outra vaga? A vaga 12 mantém-se atribuída até receberes uma nova indicação.',
    '<button class="btn btn-rapidspot w-100 mb-3">Pedir nova vaga</button>'
    . '<button class="btn btn-secundario w-100" data-bs-dismiss="modal">Cancelar</button>');

include __DIR__ . '/../includes/rodape.php';
