import { $, $$, cl, ease, pin } from '../core.js';

// ---- finishes: a new colour opens out from the object as you scroll
const FIN = [
        ['silver', 'Silver', '#d9dce1', '#e9ecef', 1],
        ['orange', 'Tangerine', '#f0500f', '#f3542d', 0],
        ['green', 'Forest', '#13765a', '#056d4e', 0],
        ['rose', 'Rose', '#d23a7e', '#ea4c8b', 0],
        ['cobalt', 'Cobalt', '#2741d0', '#1439dd', 0],
    ],
    fin = $('#fin'),
    pick = $('#pick div');
pick.innerHTML += FIN.map(
    ([id, name, c], i) =>
        `<label style="--k:${c}"><input type="radio" name="finish" id="fin-${id}" aria-label="${name}"${i ? '' : ' checked'}><span></span></label>`,
).join('');
{
    const lay = FIN.map(([id, name, , bg]) => {
            const d = document.createElement('div');
            d.className = 'lay';
            d.style.background = bg;
            d.innerHTML = `<picture><source media="(orientation:portrait)" data-s="/block/f_${id}_t.webp"><img alt="" data-s="/block/f_${id}.webp"></picture>`;
            return d;
        }),
        rad = $$('input', pick);
    fin.prepend(...lay);
    let shown = -1;
    new IntersectionObserver(
        ([e], o) => {
            if (e.isIntersecting) {
                o.disconnect();
                for (const x of $$('[data-s]', fin)) x[x.tagName === 'IMG' ? 'src' : 'srcset'] = x.dataset.s;
            }
        },
        { rootMargin: '900px' },
    ).observe(fin);
    const n = FIN.length - 1,
        o = pin($('#yours'), (p) => {
            const t = p * (n + 0.5);
            let on = 0;
            lay.forEach((d, i) => {
                const w = i ? ease(cl((t - i + 0.75) / 0.7)) : 1,
                    next = i < n ? ease(cl((t - i - 0.25) / 0.7)) : 0;
                d.style.visibility = w > 0 && next < 1 ? 'visible' : 'hidden';
                d.style.clipPath = w < 1 ? `circle(${(w * 115).toFixed(2)}% at 50% 62%)` : 'none';
                if (w > 0.42) on = i;
            });
            if (on !== shown) {
                shown = on;
                rad[on].checked = true;
                $('#pname').textContent = FIN[on][1];
                fin.classList.toggle('lt', !!FIN[on][4]);
            }
        });
    pick.addEventListener('change', () => {
        const i = rad.findIndex((e) => e.checked);
        shown = -1;
        o.to(i / (n + 0.5));
    });
}
