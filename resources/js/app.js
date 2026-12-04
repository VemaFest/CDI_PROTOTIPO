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

/**
 * Menú lateral como panel en celular.
 * [data-abrir-menu] lo abre; [data-cerrar-menu], el fondo o Esc lo cierran.
 */
const menu = document.querySelector('[data-menu]');
const fondoMenu = document.querySelector('[data-fondo-menu]');
const botonAbrirMenu = document.querySelector('[data-abrir-menu]');

function cambiarMenu(abierto) {
    if (!menu) {
        return;
    }

    menu.toggleAttribute('data-abierto', abierto);
    fondoMenu.hidden = !abierto;
    botonAbrirMenu.setAttribute('aria-expanded', String(abierto));

    if (abierto) {
        menu.querySelector('[data-cerrar-menu]').focus();
    } else {
        botonAbrirMenu.focus();
    }
}

document.addEventListener('click', (evento) => {
    if (evento.target.closest('[data-abrir-menu]')) {
        cambiarMenu(true);
    } else if (evento.target.closest('[data-cerrar-menu]')) {
        cambiarMenu(false);
    }
});

document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape' && menu?.hasAttribute('data-abierto')) {
        cambiarMenu(false);
    }
});

/**
 * El menú conserva su posición de desplazamiento entre pantallas (sessionStorage)
 * y deja visible el proceso activo.
 */
if (menu) {
    menu.scrollTop = Number(sessionStorage.menuScroll) || 0;
    menu.querySelector('[aria-current="page"]')?.scrollIntoView({ block: 'nearest' });
    addEventListener('pagehide', () => {
        sessionStorage.menuScroll = menu.scrollTop;
    });
}

/** Diálogos de confirmación: [data-abrir-dialogo="id"] abre el <dialog>; [data-cerrar-dialogo] y Esc lo cierran. */
document.addEventListener('click', (evento) => {
    const abrir = evento.target.closest('[data-abrir-dialogo]');

    if (abrir) {
        document.getElementById(abrir.dataset.abrirDialogo)?.showModal();
    } else if (evento.target.closest('[data-cerrar-dialogo]')) {
        evento.target.closest('dialog').close();
    }
});

/** La pantalla «Apariencia» carga su propia lógica (paletas del manual y propias). */
if (document.querySelector('[data-apariencia]')) {
    import('./apariencia.js');
}

if (document.querySelector('[data-token]')) {
    import('./muestra-paleta.js');
}
