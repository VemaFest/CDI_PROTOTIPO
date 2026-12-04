/**
 * Pantalla «Apariencia».
 * - La elección se guarda en localStorage.paleta (d1 a d5, o p-<número> si es propia; vacío = d2).
 * - Las apariencias propias viven en localStorage.paletasPropias: [{id, nombre, claro, oscuro}],
 *   con los 12 colores por función en cada modo. Los estilos los vuelca window.cdiEstilosPropios (layout).
 * - Los valores de las paletas del manual se leen de paleta.css (variables ya aplicadas), no se repiten aquí.
 * - Una apariencia solo se guarda si todas sus combinaciones cumplen contraste WCAG 2.2 AA.
 */
import { aHex } from './color.js';

const raiz = document.documentElement;

const COLORES = {
    primario: 'Primario', secundario: 'Secundario', acento: 'Acento', fondo: 'Fondo general', superficie: 'Superficie',
    texto: 'Texto', borde: 'Bordes', exito: 'Éxito', advertencia: 'Advertencia', error: 'Error',
    informacion: 'Información', neutral: 'Neutral',
};
const MODOS = { claro: 'Claro', oscuro: 'Oscuro' };
const FUNCIONALES = ['exito', 'advertencia', 'error', 'informacion', 'neutral'];

/** [color, sobre qué color, mínimo]: texto 4.5:1; el acento (gráficos y detalles) 3:1. */
const REGLAS = [
    ['primario', 'superficie', 4.5],
    ['texto', 'fondo', 4.5],
    ['texto', 'superficie', 4.5],
    ['secundario', 'superficie', 4.5],
    ['acento', 'superficie', 3],
    ...FUNCIONALES.flatMap((f) => [[f, 'superficie', 4.5], [f, 'fondo', 4.5]]),
];

/** Mezcla `color` con opacidad `alfa` sobre `base` (lo que hacen las clases /70 y /10 de Tailwind). */
const mezclar = (color, base, alfa) => `#${[1, 3, 5].map((i) => Math.round(
    alfa * parseInt(color.slice(i, i + 2), 16) + (1 - alfa) * parseInt(base.slice(i, i + 2), 16),
).toString(16).padStart(2, '0')).join('')}`;

/** Combinaciones con tinte de la regla 60-30-10: [descripción, valores → [color, fondo], mínimo]. */
const REGLAS_MEZCLADAS = [
    ['Texto atenuado (70 %) sobre Superficie', (v) => [mezclar(v.texto, v.superficie, 0.7), v.superficie], 4.5],
    ['Texto atenuado (70 %) sobre Fondo general', (v) => [mezclar(v.texto, v.fondo, 0.7), v.fondo], 4.5],
    ['Texto sobre encabezado de tabla (tinte de Secundario)', (v) => [v.texto, mezclar(v.secundario, v.superficie, 0.1)], 4.5],
    ['Borde de controles (Texto al 60 %) sobre Superficie', (v) => [mezclar(v.texto, v.superficie, 0.6), v.superficie], 3],
];

const q = (selector, desde = document) => desde.querySelector(selector);
const todos = (selector, desde = document) => [...desde.querySelectorAll(selector)];

const leer = () => {
    try {
        return JSON.parse(localStorage.paletasPropias || '[]');
    } catch {
        return [];
    }
};

function escribir(lista) {
    localStorage.paletasPropias = JSON.stringify(lista);
    window.cdiEstilosPropios();
}

function luminancia(hex) {
    const [r, g, b] = [1, 3, 5].map((i) => {
        const c = parseInt(hex.slice(i, i + 2), 16) / 255;

        return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
    });

    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

function contraste(a, b) {
    const [claro, oscuro] = [luminancia(a), luminancia(b)].sort((x, y) => y - x);

    return (claro + 0.05) / (oscuro + 0.05);
}

/** @returns {string[]} una frase por cada combinación que no cumple. */
function incumplimientos(valores) {
    return Object.entries(MODOS).flatMap(([modo, nombreModo]) => [
        ...REGLAS.map(([a, b, minimo]) => [`${COLORES[a]} sobre ${COLORES[b]}`, contraste(valores[modo][a], valores[modo][b]), minimo]),
        ...REGLAS_MEZCLADAS.map(([nombre, colores, minimo]) => [nombre, contraste(...colores(valores[modo])), minimo]),
    ].flatMap(([nombre, razon, minimo]) => (razon < minimo
        ? [`${nombreModo}: ${nombre} tiene ${razon.toFixed(2)}:1 (mínimo ${minimo}:1).`]
        : [])));
}

function leerFigura(figura) {
    const estilo = getComputedStyle(figura);

    return Object.fromEntries(Object.keys(COLORES).map((k) => [k, aHex(estilo.getPropertyValue(`--cdi-${k}`).trim())]));
}

/** Valores de una tarjeta (del manual o propia) leídos de sus vistas previas ya pintadas. */
function valoresDeTarjeta(tarjeta) {
    return Object.fromEntries(Object.keys(MODOS).map((modo) => [modo, leerFigura(q(`[data-modo="${modo}"]`, tarjeta))]));
}

/* ---------- Elección ---------- */

const mensaje = q('[data-mensaje]');
const avisar = (texto) => {
    mensaje.textContent = texto;
};

function aplicarPaleta(clave) {
    raiz.dataset.paleta = clave;

    todos('[data-tarjeta-paleta]').forEach((tarjeta) => {
        const enUso = tarjeta.dataset.id === clave;

        q('[data-accion="elegir"]', tarjeta).setAttribute('aria-pressed', String(enUso));
        q('[data-en-uso]', tarjeta).hidden = !enUso;
    });
}

/* ---------- Lista de apariencias propias ---------- */

const contenedor = q('[data-lista-propias]');
const plantilla = q('[data-plantilla]');

function dibujarPropias() {
    const lista = leer();

    contenedor.replaceChildren(...lista.map((p) => {
        const tarjeta = plantilla.content.firstElementChild.cloneNode(true);

        tarjeta.dataset.id = p.id;
        q('[data-nombre]', tarjeta).textContent = p.nombre;
        todos('figure', tarjeta).forEach((f) => {
            f.dataset.paleta = p.id;
        });

        return tarjeta;
    }));

    q('[data-sin-propias]').hidden = lista.length > 0;
    aplicarPaleta(localStorage.paleta || 'd2');
}

/* ---------- Editor ---------- */

const editor = q('[data-editor]');
const formulario = q('[data-formulario]');
const campoNombre = q('#nombre');
const botonGuardar = q('[data-guardar]');
const zonaIncumplimientos = q('[data-incumplimientos]');
let editando = null;

q('[data-colores]').innerHTML = Object.entries(MODOS).map(([modo, nombreModo]) => `
    <fieldset class="flex flex-col gap-3">
        <legend class="mb-3 font-titulos text-base/6 font-semibold">Colores en modo ${nombreModo.toLowerCase()}</legend>
        ${Object.entries(COLORES).map(([k, etiqueta]) => `
            <div class="flex items-center gap-3">
                <input type="color" id="color-${modo}-${k}" data-modo="${modo}" data-color="${k}" class="h-11 w-14 shrink-0 cursor-pointer rounded-md border border-texto/60 bg-superficie p-1 lg:h-10">
                <label for="color-${modo}-${k}" class="min-w-0 flex-1 text-sm/5 font-medium">${etiqueta}</label>
                <output for="color-${modo}-${k}" data-salida="${modo}-${k}" class="text-xs/[18px] tabular-nums text-texto/70"></output>
            </div>`).join('')}
    </fieldset>`).join('');

const entrada = (modo, k) => q(`#color-${modo}-${k}`);

function valoresDelFormulario() {
    return Object.fromEntries(Object.keys(MODOS).map((modo) => [
        modo,
        Object.fromEntries(Object.keys(COLORES).map((k) => [k, entrada(modo, k).value])),
    ]));
}

function actualizarEditor() {
    const valores = valoresDelFormulario();
    const fallos = incumplimientos(valores);

    Object.entries(valores).forEach(([modo, colores]) => {
        const vista = q(`[data-vista="${modo}"]`);

        Object.entries(colores).forEach(([k, v]) => {
            vista.style.setProperty(`--cdi-${k}`, v);
            q(`[data-salida="${modo}-${k}"]`).textContent = v;
        });
    });

    botonGuardar.disabled = fallos.length > 0;
    zonaIncumplimientos.innerHTML = fallos.length
        ? `<div class="flex flex-col gap-2 rounded-md border border-error bg-fondo p-4 text-sm/5">
               <p class="font-medium text-error"><span aria-hidden="true">✕</span> No se puede guardar: ${fallos.length} combinación(es) no cumplen contraste WCAG 2.2 AA.</p>
               <ul class="list-disc pl-5">${fallos.map((f) => `<li>${f}</li>`).join('')}</ul>
           </div>`
        : `<p class="text-sm/5 font-medium text-exito"><span aria-hidden="true">✓</span> Todas las combinaciones cumplen contraste WCAG 2.2 AA.</p>`;
}

function abrirEditor(nombre, valores, id = null) {
    editando = id;
    q('[data-titulo-editor]').textContent = id ? `Editar «${nombre}»` : 'Nueva apariencia';
    campoNombre.value = nombre;
    Object.entries(valores).forEach(([modo, colores]) => {
        Object.keys(COLORES).forEach((k) => {
            entrada(modo, k).value = colores[k];
        });
    });
    actualizarEditor();
    editor.hidden = false;
    editor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    campoNombre.focus();
}

formulario.addEventListener('input', actualizarEditor);

formulario.addEventListener('submit', (evento) => {
    evento.preventDefault();

    const nombre = campoNombre.value.trim();
    const valores = valoresDelFormulario();

    if (!nombre) {
        campoNombre.setAttribute('aria-invalid', 'true');
        campoNombre.focus();

        return;
    }

    campoNombre.removeAttribute('aria-invalid');

    if (incumplimientos(valores).length) {
        return;
    }

    const lista = leer();
    const existente = lista.find((p) => p.id === editando);

    if (existente) {
        Object.assign(existente, { nombre, ...valores });
    } else {
        lista.push({ id: `p-${Date.now()}`, nombre, ...valores });
    }

    escribir(lista);
    editor.hidden = true;
    dibujarPropias();
    avisar(`Apariencia «${nombre}» guardada.`);
});

/* ---------- Acciones ---------- */

document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('[data-accion], [data-restablecer-paleta]');

    if (!boton) {
        return;
    }

    const tarjeta = boton.closest('[data-tarjeta-paleta]');
    const id = tarjeta?.dataset.id;
    const propia = leer().find((p) => p.id === id);

    if (boton.hasAttribute('data-restablecer-paleta')) {
        localStorage.removeItem('paleta');
        aplicarPaleta('d2');
        avisar('Se volvió al Diseño 2.');

        return;
    }

    switch (boton.dataset.accion) {
        case 'elegir':
            localStorage.paleta = id;
            aplicarPaleta(id);
            break;
        case 'duplicar':
            abrirEditor(`Copia de ${propia?.nombre ?? q('h3', tarjeta).textContent}`, valoresDeTarjeta(tarjeta));
            break;
        case 'editar':
            abrirEditor(propia.nombre, { claro: propia.claro, oscuro: propia.oscuro }, id);
            break;
        case 'nueva':
            abrirEditor('', valoresDeTarjeta(q('[data-tarjeta-paleta][data-id="d2"]')));
            break;
        case 'cancelar':
            editor.hidden = true;
            break;
        case 'eliminar':
            if (confirm(`¿Eliminar la apariencia «${propia.nombre}»?`)) {
                escribir(leer().filter((p) => p.id !== id));

                if (localStorage.paleta === id) {
                    localStorage.removeItem('paleta');
                }

                dibujarPropias();
                avisar(`Apariencia «${propia.nombre}» eliminada.`);
            }

            break;
    }
});

dibujarPropias();
