import { $, $$, cl, ease, mix, calm, scene, UP } from './core.js';

// The product on the left changes with the switches on the right.
const obj = $('#rig'),
    im = $$('img', obj),
    rings = $$('.sig circle', obj),
    blocks = $$('.svc'),
    K = ['care', 'host', 'auto', 'biz', 'app', 'web'],
    rig = $('.rig'); // K: from the bottom layer up
const on = Object.fromEntries($$('[data-k]').map((e) => [e.dataset.k, $('input', e).checked])),
    label = Object.fromEntries($$('[data-k]').map((e) => [e.dataset.k, $('h2', e).textContent]));
const v = K.map((k) => +on[k]),
    z = [0, 0, 0, 0, 0, 0];
let near = 0,
    foc = 2.5,
    sig = +on.seo;
const go = $('#sumb'),
    contact = go.href;
const sum = () => {
    const a = Object.keys(on).filter((k) => on[k]);
    go.href = contact + (a.length && a.length < 7 ? '?parts=' + a.join() : '');
    $('#sumt').textContent =
        a.length === 7
            ? 'All seven parts, made by one team.'
            : a.length
              ? a.map((k) => label[k]).join(', ') + '.'
              : 'Nothing picked yet. Switch on at least one part above.';
    go.textContent = a.length
        ? a.length === 7
            ? 'Start with everything'
            : 'Start with ' + (a.length === 1 ? 'this' : 'these ' + a.length)
        : 'Ask us instead';
};
$$('[data-k]').forEach((e) => {
    const b = $('input', e),
        k = e.dataset.k,
        f = () => {
            on[k] = b.checked;
            e.classList.toggle('off', !on[k]);
            sum();
        };
    f();
    b.addEventListener('change', f);
});
scene($('.cfg'), (dt, t) => {
    const w = rig.clientWidth,
        h = rig.clientHeight,
        nar = w <= 900,
        W = nar ? Math.min(w * 0.98, h * 1.05) : Math.min(w * 0.5, h * 0.95, 840),
        k = calm ? 1 : 1 - Math.exp(-dt * 7);
    obj.style.setProperty('--w', W + 'px');
    const mid = innerHeight * (nar ? 0.72 : 0.52);
    let best = null,
        bd = 1e9;
    for (const b of blocks) {
        const r = b.getBoundingClientRect(),
            d = mid < r.top ? r.top - mid : mid > r.bottom ? mid - r.bottom : 0;
        if (d < bd) {
            bd = d;
            best = b;
        }
    }
    const key = best.dataset.k,
        i = K.indexOf(key),
        one = i >= 0 || key === 'seo',
        f = i >= 0 ? i : key === 'seo' ? 5 : 2.5;
    near += ((one ? 1 : 0) - near) * k;
    foc += (f - foc) * k;
    sig += ((on.seo ? 1 : 0) * (key === 'seo' ? 1 : 0.35) - sig) * k;
    let y = 0;
    const gap = mix(nar ? 0.44 : 0.5, 0.6, near);
    im.forEach((e, j) => {
        v[j] += ((on[K[j]] ? 1 : 0) - v[j]) * k;
        const want = y + near * 0.95 * ease(cl(j - foc));
        y += v[j] * (j ? gap : gap + 0.34);
        z[j] = want;
        const o = ease(cl(v[j]));
        e.style.opacity = o;
        e.style.transform = `translate3d(${(1 - o) * W * 0.42 * (j % 2 ? 1 : -1)}px,${-want * UP * W}px,0)`;
    });
    const lo = Math.floor(foc),
        zf = mix(z[lo], z[Math.min(5, lo + 1)], foc - lo),
        tall = Math.max(0.6, y),
        far = Math.min(1, (h - (nar ? 24 : 90)) / (W * (0.5 + tall * UP + 0.03))),
        s = mix(far, nar ? 0.86 : 1, near),
        cz = mix((y - gap) / 2 + 0.1, zf, near);
    obj.style.transform = `translate3d(${(nar ? w / 2 : w * 0.7) - (W * s) / 2}px,${h / 2 - W * s * 0.3786 + cz * UP * W * s}px,0) scale(${s})`;
    const top = z[5] + 0.12;
    rings.forEach((c, j) => {
        const q = calm ? j / 3 + 0.3 : (t * 0.32 + j / 3) % 1;
        c.setAttribute('r', 0.12 + q * 0.95);
        c.style.opacity = sig * (1 - q) * 1.1;
    });
    $('.sig', obj).style.transform = `translate3d(0,${-(top - 0.1) * UP * W}px,0)`;
});
