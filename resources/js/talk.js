import { $, seg, calm, scene, onScroll } from './core.js';

// The last scene of a page: the lights come on and dust hangs in the beam.
export default function talk(el) {
    const c = $('#motes'),
        g = c.getContext('2d'),
        off = $('#off'),
        beam = $('.beam', el),
        M = Array.from({ length: 110 }, () => ({ x: Math.random(), y: Math.random(), z: 0.3 + Math.random() * 0.7, s: Math.random() * 9 }));
    let w = 0,
        h = 0,
        mx = 0.5,
        my = 0.78,
        m = null;
    const fit = () => {
        const k = Math.min(2, devicePixelRatio);
        w = el.clientWidth;
        h = el.clientHeight;
        c.width = w * k;
        c.height = h * k;
        g.setTransform(k, 0, 0, k, 0, 0);
    };
    new ResizeObserver(fit).observe(el);
    fit();
    const light = () => {
        const r = el.getBoundingClientRect();
        off.style.opacity = calm ? 0 : 1 - seg((innerHeight - r.top) / Math.min(r.height, innerHeight), 0.42, 0.92);
    };
    onScroll(light);
    el.addEventListener(
        'pointermove',
        (e) => {
            const r = el.getBoundingClientRect();
            m = [(e.clientX - r.left) / r.width, (e.clientY - r.top) / r.height];
        },
        { passive: true },
    );
    el.addEventListener('pointerleave', () => (m = null));
    scene(el, (dt, t) => {
        const a = m || [0.5 + 0.3 * Math.sin(t * 0.4), 0.78],
            k = 1 - Math.exp(-dt * 4);
        mx += (a[0] - mx) * k;
        my += (a[1] - my) * k;
        beam.style.setProperty('--x', mx * 100 + '%');
        beam.style.setProperty('--y', my * 100 + '%');
        g.clearRect(0, 0, w, h);
        const lit = 1 - off.style.opacity;
        for (const q of M) {
            q.y -= dt * 0.012 * q.z;
            q.x += Math.sin(t * 0.3 + q.s) * dt * 0.008;
            if (q.y < 0.3) {
                q.y = 1;
                q.x = Math.random();
            }
            const d = Math.hypot((q.x - mx) * w, (q.y - my) * h) / Math.max(w, h),
                al =
                    lit *
                    (0.22 + 0.95 * Math.max(0, 1 - d * 3.2)) *
                    q.z *
                    Math.min(1, (q.y - 0.3) * 6) *
                    (0.7 + 0.3 * Math.sin(t * 1.4 + q.s));
            if (al < 0.02) continue;
            const r = q.z * 2.2;
            g.fillStyle = `rgba(200,214,255,${al * 0.18})`;
            g.beginPath();
            g.arc(q.x * w, q.y * h, r * 3.6, 0, 7);
            g.fill();
            g.fillStyle = `rgba(226,234,255,${al})`;
            g.beginPath();
            g.arc(q.x * w, q.y * h, r, 0, 7);
            g.fill();
        }
    });
}
