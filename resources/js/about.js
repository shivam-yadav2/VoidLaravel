import { $, $$, cl, calm, scene, lit } from './core.js';

// Three pictures of the mark, lit from the left, the middle and the right, mixed by where the pointer is.
const el = $('#mark'),
    [c, l, r] = $$('img', el);
let x = 0.5,
    m = null;
el.addEventListener(
    'pointermove',
    (e) => {
        const q = el.getBoundingClientRect();
        m = (e.clientX - q.left) / q.width;
    },
    { passive: true },
);
el.addEventListener('pointerleave', () => (m = null));
scene(el, (dt, t) => {
    x += ((m ?? 0.5 + 0.46 * Math.sin(t * 0.55)) - x) * (calm ? 1 : 1 - Math.exp(-dt * 3.2));
    const s = calm ? 0.5 : x;
    c.style.opacity = 0.16 + 0.84 * Math.max(0, 1 - Math.abs(s - 0.5) * 2.5);
    l.style.opacity = cl(1.15 - s * 2.1);
    r.style.opacity = cl(s * 2.1 - 0.95);
});
lit($('#why'));
