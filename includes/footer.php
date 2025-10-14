 <footer class="ro">
        <div class="senac"></div>
    </footer>

        <script>
        const sla = document.querySelector('.sla');
        const azul = document.querySelector('.azul');

        function toggleHover(add) {
            if (add) {
                sla.classList.add('hovered');
                azul.classList.add('hovered');
            } else {
                sla.classList.remove('hovered');
                azul.classList.remove('hovered');
            }
        }

        sla.addEventListener('mouseenter', () => toggleHover(true));
        sla.addEventListener('mouseleave', () => toggleHover(false));

        azul.addEventListener('mouseenter', () => toggleHover(true));
        azul.addEventListener('mouseleave', () => toggleHover(false));

        document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('popup-urna');
    const botaoVotar = document.getElementById('botao-votar');
    const fecharPopup = document.getElementById('fechar-popup');

    // Função para abrir o popup
    function abrirPopup() {
        if (popup) popup.style.display = 'flex';
    }

    // Função para fechar o popup
    function fecharPopupFunc() {
        if (popup) {
            popup.style.display = 'none';
            // Limpa os parâmetros da URL para não reabrir o popup
            window.history.pushState({}, document.title, window.location.pathname);
        }
    }

    if (botaoVotar) {
        botaoVotar.addEventListener('click', abrirPopup);
    }

    if (fecharPopup) {
        fecharPopup.addEventListener('click', fecharPopupFunc);
    }

    // Fecha o popup se clicar fora do conteúdo
    window.addEventListener('click', function(event) {
        if (event.target == popup) {
            fecharPopupFunc();
        }
    });

    // Verifica se a URL contém o parâmetro para abrir o popup
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('popup') || urlParams.has('voto')) {
        abrirPopup();
    }
});
    </script>

</body>

</html>