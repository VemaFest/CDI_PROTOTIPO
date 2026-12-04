/**
 * Modo claro / oscuro.
 * Sin elección guardada se sigue la preferencia del sistema; el botón
 * [data-cambiar-tema] guarda la elección manual en localStorage.theme.
 */
const raiz = document.documentElement;
const preferenciaOscura = window.matchMedia('(prefers-color-scheme: dark)');

function hayEleccionManual() {
    return localStorage.theme === 'dark' || localStorage.theme === 'light';
}

function aplicarTema(esOscuro) {
    raiz.classList.toggle('dark', esOscuro);

    document.querySelectorAll('[data-cambiar-tema]').forEach((boton) => {
        boton.setAttribute('aria-pressed', String(esOscuro));
        boton.setAttribute('aria-label', esOscuro ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');

        const texto = boton.querySelector('[data-texto-tema]');

        if (texto) {
            texto.textContent = esOscuro ? 'Modo claro' : 'Modo oscuro';
        }
    });
}

aplicarTema(hayEleccionManual() ? localStorage.theme === 'dark' : preferenciaOscura.matches);

preferenciaOscura.addEventListener('change', (evento) => {
    if (!hayEleccionManual()) {
        aplicarTema(evento.matches);
    }
});

document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('[data-cambiar-tema]');

    if (!boton) {
        return;
    }

    const esOscuro = !raiz.classList.contains('dark');
    localStorage.theme = esOscuro ? 'dark' : 'light';
    aplicarTema(esOscuro);
});
