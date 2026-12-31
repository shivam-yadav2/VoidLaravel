// Shared by every page script: small helpers, one clock for moving scenes, and scroll-pinned sections.
export const $ = (s, r = document) => r.querySelector(s),
    $$ = (s, r = document) => [...r.querySelectorAll(s)];
export const cl = (x, a = 0, b = 1) => Math.min(b, Math.max(a, x)),
    ease = (t) => t * t * (3 - 2 * t),
    mix = (a, b, t) => a + (b - a) * t,
    seg = (p, a, b) => ease(cl((p - a) / (b - a)));
export const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
// One unit of height in the 3D model, as a share of the picture's width. The layer
// pictures share one camera, so moving a picture up is exactly what lifting that layer looks like.
export const UP = Math.cos(Math.PI / 6) / 2.95;
export const onScroll = (f) => {
    addEventListener('scroll', f, { passive: true });
    f();
};

// ---- one clock for everything that moves; a scene runs only while it is on screen
const live = new Set();
let clock = 0,
    last = 0;
const beat = (t) => {
    clock = 0;
    const dt = Math.min(0.05, (t - last) / 1000 || 0.016);
    last = t;
    for (const f of live) f(dt, t / 1000);
    if (live.size) clock = requestAnimationFrame(beat);
};
export function scene(el, draw, still) {
    if (calm) {
        draw(0, 2);
        still?.();
        return;
    }
    new IntersectionObserver(([e]) => {
        e.isIntersecting && el.isConnected ? live.add(draw) : live.delete(draw);
        if (live.size) clock ||= requestAnimationFrame(beat);
    }).observe(el);
}
// how far a pinned section has been scrolled, eased a little
const pins = [];
export function pin(el, draw) {
    const o = { el, draw, now: -1, run: 0 };
    pins.push(o);
    o.go = () => {
        const p = cl((60 - el.getBoundingClientRect().top) / (el.offsetHeight - innerHeight + 60));
        if (calm || o.now < 0) {
            o.now = p;
            draw(p);
            return;
        }
        if (!o.run && p !== o.now)
            o.run = requestAnimationFrame(function f() {
                const q = cl((60 - el.getBoundingClientRect().top) / (el.offsetHeight - innerHeight + 60)),
                    d = q - o.now;
                o.now = Math.abs(d) < 0.0002 ? q : o.now + d * 0.18;
                draw(o.now);
                o.run = o.now === q ? 0 : requestAnimationFrame(f);
            });
    };
    o.to = (p) =>
        scrollTo({
            top: scrollY + el.getBoundingClientRect().top - 60 + p * (el.offsetHeight - innerHeight + 60),
            behavior: calm ? 'auto' : 'smooth',
        });
    new ResizeObserver(() => {
        o.now = -1;
        o.go();
    }).observe(el);
    return o;
}
addEventListener('scroll', () => pins.forEach((o) => o.el.offsetParent !== null && o.go()), { passive: true });

// a sentence that lights up word by word as it is scrolled into view
export function lit(p) {
    const words = p.textContent
        .trim()
        .split(/\s+/)
        .map((w) => Object.assign(document.createElement('span'), { textContent: w }));
    p.replaceChildren(...words.flatMap((w, i) => (i ? [' ', w] : [w])));
    onScroll(() => {
        const r = p.getBoundingClientRect(),
            q = calm ? words.length : ((innerHeight * 0.86 - r.top) / (innerHeight * 0.42 + r.height)) * 1.15 * words.length;
        words.forEach((e, i) => e.style.setProperty('--o', cl(q - i).toFixed(2)));
    });
}

// Tells Tag Manager, Analytics and the Meta Pixel, whichever are switched on in the admin.
export function track(event, data = {}) {
    (window.dataLayer ||= []).push({ event, ...data });
    window.gtag?.('event', event, data);
    if (event === 'generate_lead') window.fbq?.('track', 'Lead', data);
}
