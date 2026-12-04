/** Cualquier color CSS (el CSS minificado abrevia #ffffff a #fff) → #rrggbb. */
export function aHex(color) {
    const sonda = Object.assign(document.createElement('span'), { hidden: true });

    sonda.style.color = color;
    document.body.append(sonda);

    const [r, g, b] = getComputedStyle(sonda).color.match(/\d+/g).map(Number);

    sonda.remove();

    return `#${[r, g, b].map((c) => c.toString(16).padStart(2, '0')).join('')}`;
}
