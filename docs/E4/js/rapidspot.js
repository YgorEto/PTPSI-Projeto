// JS de todas as páginas

document.addEventListener('DOMContentLoaded', function () {

    // olho da palavra-passe
    document.querySelectorAll('.mostrar-passe').forEach(function (botao) {
        botao.addEventListener('click', function () {
            var campo = botao.parentElement.querySelector('input');
            var icone = botao.querySelector('i');
            if (campo.type === 'password') {
                campo.type = 'text';
                icone.className = 'bi bi-eye';
                botao.setAttribute('aria-label', 'Esconder palavra-passe');
            } else {
                campo.type = 'password';
                icone.className = 'bi bi-eye-slash';
                botao.setAttribute('aria-label', 'Mostrar palavra-passe');
            }
        });
    });

    // muda o texto "Vaga X selecionada" quando se escolhe outra vaga
    var textoVaga = document.getElementById('vaga-selecionada');
    if (textoVaga) {
        document.querySelectorAll('.grelha-vagas input').forEach(function (vaga) {
            vaga.addEventListener('change', function () {
                textoVaga.textContent = 'Vaga ' + vaga.dataset.numero + ' selecionada';
            });
        });
    }

    // desenha o QR com a senha
    document.querySelectorAll('[data-qr]').forEach(function (caixa) {
        new QRCode(caixa, { text: caixa.dataset.qr, width: 180, height: 180 });
    });

    // contador da validade; a zero vai para a página de expirada
    var contador = document.querySelector('[data-segundos]');
    if (contador) {
        var fim = Date.now() + contador.dataset.segundos * 1000;
        var atualizar = function () {
            var resta = Math.max(0, Math.round((fim - Date.now()) / 1000));
            contador.textContent = Math.floor(resta / 60) + ':' + String(resta % 60).padStart(2, '0');
            if (resta === 0) {
                clearInterval(relogio);
                location.href = contador.dataset.expira;
            }
        };
        var relogio = setInterval(atualizar, 1000);
    }

    // ecrã do QR: de 3 em 3 segundos vê se a cancela já leu a senha
    var espera = document.querySelector('[data-esperar]');
    if (espera) {
        setInterval(function () {
            fetch('/condutor/estado.php', { cache: 'no-store' })
                .then(function (resposta) { return resposta.text(); })
                .then(function (estado) {
                    if (estado.trim() === espera.dataset.esperar) {
                        location.href = espera.dataset.ir;
                    }
                })
                .catch(function () {}); // sem rede tenta outra vez na próxima
        }, 3000);
    }

    // menu do admin no telemóvel: o botão mostra e esconde os links
    var botaoMenu = document.querySelector('.botao-menu');
    if (botaoMenu) {
        botaoMenu.addEventListener('click', function () {
            var aberto = botaoMenu.closest('.barra-admin').classList.toggle('menu-aberto');
            botaoMenu.setAttribute('aria-expanded', aberto);
        });
    }

    // gerir vagas no telemóvel: o cartão da vaga fica em baixo, a página desce até ele
    var detalhe = document.getElementById('detalhe-vaga');
    if (detalhe && location.search.indexOf('vaga=') !== -1 && window.innerWidth < 992) {
        window.addEventListener('load', function () {
            detalhe.scrollIntoView({ behavior: 'instant' });
        });
    }

    // abre os avisos que têm a classe aviso-abrir
    document.querySelectorAll('.aviso-abrir').forEach(function (aviso) {
        new bootstrap.Modal(aviso).show();
    });
});
