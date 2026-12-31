import { $, $$, cl, mix, seg, scene, pin, UP } from '../core.js';

// ---- how it is made: drawn, tried, built, switched on
{
    const obj = $('#make3'),
        im = $$('img', obj),
        plan = $('.plan', obj),
        lines = $$('path', plan),
        tap = $$('.tap circle', obj),
        glow = $('.glow', obj),
        li = $$('#steps li'),
        sec = $('#how'),
        st = $('.stage', sec);
    let W = 0,
        on = -1,
        p1 = 0;
    const OPEN = [0, 0.62, 0.98, 1.34, 1.7, 2.12],
        FROM = [0, 1, -1, 1, -1, 0];
    const draw = (p) => {
        const w = st.clientWidth,
            h = st.clientHeight,
            nar = w <= 900;
        p1 = p;
        W = nar ? Math.min(w * 0.98, h * 0.52) : Math.min(w * 0.54, h * 0.92, 880);
        obj.style.setProperty('--w', W + 'px');
        const lift = seg(p, 0.44, 0.56) * (1 - seg(p, 0.79, 0.88)),
            shut = seg(p, 0.79, 0.88),
            k = mix(1, nar ? 0.74 : 0.78, lift);
        obj.style.transform = `translate3d(${(nar ? w / 2 : w * 0.69) - (W * k) / 2}px,${(nar ? h * 0.4 : h * 0.47) - W * k * 0.3786 + lift * W * k * UP * 1.06}px,0) scale(${k})`;
        lines.forEach((e, i) => e.style.setProperty('--d', 1 - seg(p, 0.0 + i * 0.012, 0.09 + i * 0.014)));
        plan.style.opacity = 1 - seg(p, 0.42, 0.52);
        im.forEach((e, i) => {
            let a,
                z,
                x = 0;
            if (i === 5) {
                a = seg(p, 0.22, 0.29);
                z = mix(0.485, OPEN[5], lift);
            } else if (i === 0) {
                a = seg(p, 0.43, 0.5);
                z = 0;
            } else {
                const q = seg(p, 0.49 + i * 0.055, 0.57 + i * 0.055);
                a = q * (1 - seg(p, 0.86, 0.875));
                x = (1 - q) * FROM[i] * 0.42;
                z = mix(0.47, OPEN[i], lift);
            }
            e.style.opacity = a;
            e.style.transform = `translate3d(${x * W}px,${-z * UP * W}px,0)`;
        });
        glow.style.opacity = seg(p, 0.86, 0.94);
        const n = p < 0.21 ? 0 : p < 0.43 ? 1 : p < 0.83 ? 2 : 3;
        if (n !== on) {
            on = n;
            li.forEach((e, i) => {
                e.classList.toggle('on', i === n);
                $('button', e).setAttribute('aria-expanded', i === n);
            });
        }
    };
    const o = pin(sec, draw);
    li.forEach((e, i) => $('button', e).addEventListener('click', () => o.to([0.12, 0.33, 0.76, 0.97][i])));
    scene(st, (dt, t) => {
        const a = seg(p1, 0.27, 0.31) * (1 - seg(p1, 0.41, 0.44)),
            q = Math.floor(t / 1.5),
            x = [0.35, -0.4, 0.1, -0.15][q % 4],
            y = [0.3, 0.1, -0.5, 0.45][q % 4];
        tap.forEach((c, i) => {
            const f = cl(((t / 1.5) % 1) * 1.5 - i * 0.22);
            c.setAttribute('cx', x);
            c.setAttribute('cy', y);
            c.setAttribute('r', 0.04 + f * 0.34);
            c.style.opacity = a * (1 - f);
        });
        if (p1 > 0.86) glow.style.transform = `scale(${1 + 0.04 * Math.sin(t * 1.6)})`;
    });
}
