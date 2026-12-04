import { aHex } from './color.js';

/** Escribe el HEX vigente de cada token en la «Muestra de la paleta» del dashboard y lo actualiza al cambiar tema o paleta. */
const pintar = () => document.querySelectorAll('[data-token]').forEach((el) => {
    el.textContent = aHex(getComputedStyle(document.documentElement).getPropertyValue(`--cdi-${el.dataset.token}`).trim());
});

pintar();
new MutationObserver(pintar).observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'data-paleta'] });
