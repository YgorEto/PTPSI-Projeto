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

    // abre os avisos que têm a classe aviso-abrir
    document.querySelectorAll('.aviso-abrir').forEach(function (aviso) {
        new bootstrap.Modal(aviso).show();
    });
});
