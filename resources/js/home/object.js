import { $, $$, cl, ease, mix, seg, calm, UP } from '../core.js';

// ---- the object. Six flat pictures of the same model, taken from the same spot,
// so moving one up or down is exactly what lifting that layer would look like.
const sec = $('#inside'),
    obj = $('#obj'),
    pics = $$('img:not(.sh)', obj),
    shade = $('.sh', obj),
    hero = $('#hero'),
    parts = $('#parts'),
    all = $('.all', parts),
    items = $$('li:not(.all)', parts),
    N = 6,
    SHUT = [0, 0.47, 0.47, 0.47, 0.47, 0.487],
    A = 0.2,
    B = 0.93; // resting heights; where the walk through the layers starts and ends
let W = 0,
    H = 0,
    narrow = false,
    goal = 0,
    cur = -1,
    on = -2,
    hover = 0,
    lift = 0,
    raf = 0,
    from = 0;
function size() {
    H = $('.stage').clientHeight;
    const w = sec.clientWidth;
    narrow = w <= 900;
    W = narrow ? Math.min(w * 1.02, H * 0.62) : Math.min(w * 0.52, H * 0.98, 860);
    obj.style.setProperty('--w', W + 'px');
    from =
        $('.row', hero).getBoundingClientRect().bottom -
        $('.stage').getBoundingClientRect().top -
        new DOMMatrix(getComputedStyle(hero).transform).f;
    cur = -1;
    scroll();
}
function scroll() {
    goal = cl(-sec.getBoundingClientRect().top / (sec.offsetHeight - innerHeight));
    raf ||= requestAnimationFrame(tick);
}
function draw(p) {
    const open = seg(p, 0.025, 0.095) * (1 - seg(p, B, 0.995)),
        near = seg(p, 0.13, A) * (1 - seg(p, B, 0.97)), // near: 0 = the whole stack fits the screen, 1 = close to one layer
        walk = cl((p - A) / (B - A)) * N - 0.5,
        at = cl(walk, 0, N - 1),
        f = N - 1 - at; // the walk goes from the glass down to the body
    const z = SHUT.map((s, i) => {
        const spread = i * 0.6 + (i ? 0.42 : 0) + 1.0 * ease(cl(i - f)) * near; // everything above the layer in focus moves out of its way
        return mix(s + (i == 5 ? lift * 0.16 : 0), spread, open);
    });
    const lo = Math.floor(f),
        zf = mix(z[lo], z[Math.min(5, lo + 1)], f - lo),
        w = sec.clientWidth,
        far = Math.min(1, (H - (narrow ? 60 + 260 : 60 + 40)) / (W * 1.6)),
        k = mix(1, mix(far, 1, near), open),
        w1 = W * k,
        top0 = Math.max(from + W * 0.05 - W * 0.2, (narrow ? H * 0.5 : H * 0.43) - W * 0.12), // closed: under the buttons
        cx = mix(w / 2, narrow ? w / 2 : w * 0.66, open) - w1 / 2,
        mid = 60 + (H - 60 - (narrow ? 205 : 0)) / 2, // middle of the free area
        cy = mix(top0 + z[5] * UP * W, mid - w1 * 0.3786 + mix(1.72, zf, near) * UP * w1, open);
    obj.style.transform = `translate3d(${cx}px,${cy}px,0) scale(${k})`;
    pics.forEach((e, i) => {
        e.style.transform = `translate3d(0,${-z[i] * UP * W}px,0)`;
        if (i && i < 5) e.style.opacity = cl((open - 0.02) * 14);
    });
    shade.style.opacity = 0.85 * (1 - 0.4 * open);
    const h = 1 - seg(p, 0.015, 0.075);
    hero.style.opacity = h;
    hero.style.visibility = h > 0.01 ? 'visible' : 'hidden';
    hero.style.transform = `translate3d(0,${-(1 - h) * 60}px,0)`;
    const s = seg(p, 0.07, 0.1) * (1 - seg(p, B - 0.005, B + 0.03));
    parts.style.opacity = s;
    parts.style.visibility = s > 0.01 ? 'visible' : 'hidden';
    const n = near < 0.5 ? -1 : Math.round(at);
    if (n !== on) {
        on = n;
        all.classList.toggle('on', n < 0);
        items.forEach((e, i) => {
            e.classList.toggle('on', i === n);
            $('button', e).setAttribute('aria-expanded', i === n);
        });
    }
}
function tick() {
    raf = 0;
    const d = goal - cur;
    cur = calm || cur < 0 ? goal : Math.abs(d) < 0.00015 ? goal : cur + d * 0.16;
    const l = hover - lift;
    lift = calm || Math.abs(l) < 0.004 ? hover : lift + l * 0.12;
    draw(cur);
    if (cur !== goal || lift !== hover) raf = requestAnimationFrame(tick);
}
const to = (i) =>
    scrollTo({
        top: sec.offsetTop + (A + ((i + 0.5) / N) * (B - A)) * (sec.offsetHeight - innerHeight),
        behavior: calm ? 'auto' : 'smooth',
    });
items.forEach((e, i) => $('button', e).addEventListener('click', () => to(i)));
$('#look').addEventListener('click', (e) => {
    e.preventDefault();
    scrollTo({ top: sec.offsetTop + 0.115 * (sec.offsetHeight - innerHeight), behavior: calm ? 'auto' : 'smooth' });
});
$('.stage').addEventListener(
    'pointermove',
    (e) => {
        const r = obj.getBoundingClientRect(),
            h = +(Math.abs(e.clientX - r.left - r.width / 2) < r.width * 0.4 && e.clientY > r.top + r.height * 0.1);
        if (h !== hover) {
            hover = h;
            raf ||= requestAnimationFrame(tick);
        }
    },
    { passive: true },
);
addEventListener('scroll', scroll, { passive: true });
new ResizeObserver(size).observe($('.stage'));
document.fonts.ready.then(size);
size();
