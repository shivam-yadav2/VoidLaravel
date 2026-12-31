import { $, $$, scene } from '../core.js';

import { GEO } from './geo.js';

// ---- the tiles. GEO holds where things sit in each picture: worked out from the 3D camera,
// so light can run along the real traces and rings, and a real page can sit on the glass.
const at = (H, x, y) => {
    const w = H[6] * x + H[7] * y + H[8];
    return [(H[0] * x + H[1] * y + H[2]) / w, (H[3] * x + H[4] * y + H[5]) / w];
};
const round = (hx, hy, r, n = 9) => {
    const p = [];
    [
        [1, 1],
        [-1, 1],
        [-1, -1],
        [1, -1],
    ].forEach(([sx, sy], q) => {
        for (let i = 0; i <= n; i++) {
            const a = (Math.PI / 2) * (q + i / n);
            p.push([sx * (hx - r) + r * Math.cos(a), sy * (hy - r) + r * Math.sin(a)]);
        }
    });
    return p;
};
// the same line with evenly spaced points
const even = (p, step) => {
    const o = [p[0]];
    let left = step;
    for (let i = 1; i < p.length; i++) {
        let [a, b] = p[i - 1];
        const [c, d] = p[i];
        let l = Math.hypot(c - a, d - b);
        while (l >= left) {
            const t = left / l;
            a += (c - a) * t;
            b += (d - b) * t;
            o.push([a, b]);
            l -= left;
            left = step;
        }
        left -= l;
    }
    return o;
};
const trace = (g, p) => {
    g.beginPath();
    p.forEach(([x, y], i) => (i ? g.lineTo(x, y) : g.moveTo(x, y)));
};
function board(id) {
    // a canvas in the picture's own 1200 x 1000 units, and the pointer in the same units
    const el = $('#p-' + id),
        c = $('canvas', el),
        g = c?.getContext('2d'),
        o = { el, g, x: -1, y: -1, over: false };
    const fit = () => {
        const k = Math.min(2, devicePixelRatio) * el.offsetWidth;
        if (c) {
            c.width = k;
            c.height = k / 1.2;
            g.setTransform(k / 1200, 0, 0, k / 1200, 0, 0);
            g.lineCap = g.lineJoin = 'round';
        }
        o.fit?.(el.offsetWidth / 1200);
    };
    o.pos = (e) => {
        const r = el.getBoundingClientRect();
        o.x = ((e.clientX - r.left) / r.width) * 1200;
        o.y = ((e.clientY - r.top) / r.height) * 1000;
    };
    const tile = el.parentElement;
    tile.addEventListener(
        'pointermove',
        (e) => {
            o.pos(e);
            o.over = e.pointerType === 'mouse';
            o.move?.(e);
        },
        { passive: true },
    );
    tile.addEventListener('pointerleave', () => {
        o.over = false;
        o.leave?.();
    });
    tile.addEventListener('pointerdown', (e) => {
        o.pos(e);
        o.down?.(e);
    });
    new ResizeObserver(fit).observe(el);
    setTimeout(fit);
    return o;
}
const wipe = (g) => g.clearRect(0, 0, 1200, 1000);
// a moving light with a tail that fades: p is a list of points, h the head
function comet(g, p, h, len, rgb, wide, loop) {
    const n = p.length,
        i0 = Math.floor(h);
    for (let j = 0; j < len; j++) {
        let a = i0 - j - 1,
            b = i0 - j;
        if (loop) {
            a = ((a % n) + n) % n;
            b = ((b % n) + n) % n;
        } else if (a < 0 || b >= n) continue;
        const f = (1 - j / len) ** 2;
        g.beginPath();
        g.moveTo(...p[a]);
        g.lineTo(...p[b]);
        g.strokeStyle = `rgba(${rgb},${f * 0.16})`;
        g.lineWidth = wide * 3.4;
        g.stroke();
        g.strokeStyle = `rgba(${rgb},${f})`;
        g.lineWidth = wide * (0.35 + 0.65 * f);
        g.stroke();
    }
    const q = p[loop ? ((i0 % n) + n) % n : i0];
    if (q) {
        const s = g.createRadialGradient(...q, 0, ...q, wide * 6);
        s.addColorStop(0, `rgba(255,255,255,.95)`);
        s.addColorStop(0.18, `rgba(${rgb},.7)`);
        s.addColorStop(1, `rgba(${rgb},0)`);
        g.fillStyle = s;
        g.fillRect(q[0] - wide * 6, q[1] - wide * 6, wide * 12, wide * 12);
    }
}

// websites: five different pages slide across the real glass; drag to turn them
{
    const o = board('site'),
        el = $('#screen'),
        H = GEO.site,
        S = 0.955;
    const b = (x, y, w, h, c) => `<i style="left:${x}px;top:${y}px;width:${w}px;height:${h}px${c ? ';--b:' + c : ''}"></i>`;
    const pages = [
        ['cobalt', b(60, 70, 190, 30) + b(60, 116, 120, 30) + b(60, 176, 96, 34, '#b6ff2e')],
        ['orange', b(130, 84, 240, 34) + b(180, 134, 140, 14) + b(60, 300, 116, 130) + b(192, 300, 116, 130) + b(324, 300, 116, 130)],
        ['silver', b(60, 70, 60, 60, '#111214') + b(60, 360, 250, 34, '#111214') + b(60, 408, 170, 14, '#6d717a')],
        ['green', b(270, 70, 170, 360) + b(60, 96, 170, 28) + b(60, 140, 120, 28) + b(60, 392, 110, 38, '#f4f1d8')],
        ['rose', b(60, 70, 380, 190) + b(60, 292, 200, 30) + b(60, 336, 280, 14) + b(60, 392, 110, 38, '#7a0f3f')],
    ];
    el.innerHTML = pages.map(([k, h]) => `<div><img src="/block/w_${k}.webp" alt="" loading="lazy">${h}</div>`).join('');
    const d = [...el.children],
        n = d.length;
    let x = 0,
        aim = 0,
        wait = 1.6,
        grab = null;
    o.fit = (k) => {
        // lay the flat page on the glass
        const u = S / 250,
            A = [
                H[0] * u,
                -H[1] * u,
                (-H[0] + H[1]) * S + H[2],
                H[3] * u,
                -H[4] * u,
                (-H[3] + H[4]) * S + H[5],
                H[6] * u,
                -H[7] * u,
                (-H[6] + H[7]) * S + H[8],
            ];
        el.style.transform = `matrix3d(${[A[0] * k, A[3] * k, 0, A[6], A[1] * k, A[4] * k, 0, A[7], 0, 0, 1, 0, A[2] * k, A[5] * k, 0, A[8]].join()})`;
    };
    o.down = (e) => {
        grab = { x: o.x, at: aim };
        wait = 3;
    };
    const drop = () => {
        if (!grab) return;
        const m = aim - grab.at;
        aim = Math.abs(m) < 0.04 ? Math.round(grab.at) + 1 : Math.round(grab.at + Math.sign(m) * Math.max(0.5, Math.abs(m)));
        grab = null;
        wait = 2.6;
    };
    o.move = () => {
        if (grab) aim = grab.at - (o.x - grab.x) / 520;
    };
    addEventListener('pointerup', drop);
    addEventListener('pointercancel', drop);
    scene(o.el, (dt) => {
        if (!grab && (wait -= dt) < 0) {
            aim = Math.round(aim) + 1;
            wait = 2.6;
        }
        x += (aim - x) * (1 - Math.exp(-dt * (grab ? 22 : 6)));
        d.forEach((e, i) => {
            let p = (((i - x) % n) + n) % n;
            if (p > n - 1) p -= n;
            const on = Math.abs(p) < 1;
            e.style.visibility = on ? 'visible' : 'hidden';
            if (on) {
                e.style.transform = `translateX(${p * 100}%)`;
                e.firstChild.style.transform = `translateX(${-p * 45}%)`;
            }
        });
    });
}

// apps: every key can be pressed. The pressed keys are a second picture, shown only inside that key.
{
    const o = board('app'),
        g = o.g,
        B = new Image(),
        K = GEO.keys.map((k) => {
            const p = new Path2D();
            for (let i = 0; i < k.length; i += 2) i ? p.lineTo(k[i], k[i + 1]) : p.moveTo(k[i], k[i + 1]);
            p.closePath();
            return { p, v: 0, to: 0, hold: 0 };
        }),
        latch = [1, 8];
    B.src = '/block/t_appb.webp';
    let wait = 0.8,
        k = 0;
    const order = [5, 1, 9, 3, 6, 8, 0, 7, 2, 1, 4, 8];
    const hit = (i) => {
        const q = K[i];
        if (latch.includes(i)) q.to = q.to ? 0 : 1;
        else {
            q.to = 1;
            q.hold = 0.24;
        }
    };
    const which = () =>
        K.findIndex((q) => {
            g.save();
            g.setTransform(1, 0, 0, 1, 0, 0);
            const h = g.isPointInPath(q.p, o.x, o.y);
            g.restore();
            return h;
        });
    o.down = () => {
        const i = which();
        if (i >= 0) {
            hit(i);
            wait = 2.5;
        }
    };
    scene(o.el, (dt, t) => {
        if ((wait -= dt) < 0) {
            hit(order[k++ % order.length]);
            wait = 0.62;
        }
        wipe(g);
        for (const q of K) {
            if (q.hold > 0 && (q.hold -= dt) <= 0) q.to = 0;
            q.v += (q.to - q.v) * (1 - Math.exp(-dt * 26));
            if (q.v > 0.01 && B.complete && B.naturalWidth) {
                g.save();
                g.clip(q.p);
                g.globalAlpha = q.v;
                g.drawImage(B, 0, 0, 1200, 1000);
                g.restore();
            }
        }
        // a small live meter on the display
        const n = 11;
        for (let i = 0; i < n; i++) {
            const h = (0.25 + 0.75 * Math.abs(Math.sin(t * 2.1 + i * 0.9) * Math.sin(t * 1.3 + i * 0.37))) * 0.095,
                x = -0.42 - 0.215 + i * 0.043;
            trace(
                g,
                [
                    [x - 0.011, 0.24 - h],
                    [x + 0.011, 0.24 - h],
                    [x + 0.011, 0.24 + h],
                    [x - 0.011, 0.24 + h],
                ].map((p) => at(GEO.disp, ...p)),
            );
            g.closePath();
            g.fillStyle = i === Math.floor(t * 3) % n ? '#fff' : '#b6ff2e';
            g.fill();
        }
    });
}

// business software: work runs along the real gold traces
{
    const o = board('biz'),
        g = o.g,
        T = GEO.tr
            .map((t) => {
                const p = [];
                for (let i = 0; i < t.length; i += 2) p.push([t[i], t[i + 1]]);
                return even(p, 0.34).map(([x, y]) => at(GEO.biz, (x * 26) / 1024 - 1, 1 - (y * 26) / 1024));
            })
            .filter((p) => p.length > 12),
        run = [],
        C = ['255,205,120', '255,205,120', '150,175,255', '182,255,46'];
    const add = (i, rev) => {
        if (run.length < 46)
            run.push({ p: rev ? [...T[i]].reverse() : T[i], h: 0, v: 16 + Math.random() * 16, c: C[Math.floor(Math.random() * C.length)] });
    };
    const near = (n) =>
        T.map((p, i) => {
            let m = 1e9,
                e = 0;
            p.forEach((q, j) => {
                const d = Math.hypot(q[0] - o.x, q[1] - o.y);
                if (d < m) {
                    m = d;
                    e = j;
                }
            });
            return [m, i, e > p.length / 2];
        })
            .sort((a, b) => a[0] - b[0])
            .slice(0, n)
            .forEach(([m, i, r]) => m < 190 && add(i, r));
    let w = 0,
        m = 0;
    o.down = () => near(12);
    scene(o.el, (dt) => {
        if ((w -= dt) < 0) {
            add(Math.floor(Math.random() * T.length), Math.random() < 0.5);
            w = 0.09;
        }
        if (o.over && (m -= dt) < 0) {
            near(3);
            m = 0.14;
        }
        wipe(g);
        g.globalCompositeOperation = 'lighter';
        for (let i = run.length; i--;) {
            const q = run[i];
            q.h += q.v * dt;
            if (q.h > q.p.length + 14) {
                run.splice(i, 1);
                continue;
            }
            comet(g, q.p, q.h, 14, q.c, 4);
        }
        g.globalCompositeOperation = 'source-over';
    });
}

// automation: lights go round the copper rings, sparks rise from the core
{
    const o = board('ai'),
        g = o.g,
        R = [0, 1, 2, 3, 4].map((i) => {
            const h = 0.83 - i * 0.075;
            const p = round(h, h, Math.max(0.07, 0.3 - i * 0.04));
            return even([...p, p[0]], 0.03).map((q) => at(GEO.ai, ...q));
        }),
        core = round(0.324, 0.324, 0.079).map((q) => at(GEO.core, ...q)),
        L = [],
        sp = [];
    R.forEach((p, i) => {
        for (let j = 0; j < 2; j++)
            L.push({ p, h: p.length * (j / 2 + i * 0.13), v: (i % 2 ? -1 : 1) * (26 + i * 7), c: i % 2 ? '255,190,140' : '255,232,205' });
    });
    let fast = 1,
        w = 0;
    const rev = new Map(R.map((p) => [p, [...p].reverse()]));
    const spark = (n, b = 1) => {
        while (n-- && sp.length < 90) {
            const q = core[Math.floor(Math.random() * core.length)];
            sp.push({
                x: q[0],
                y: q[1],
                vx: (Math.random() - 0.5) * 46 * b,
                vy: -(34 + Math.random() * 80) * b,
                l: 1,
                d: 0.45 + Math.random() * 0.5,
                r: 1.6 + Math.random() * 2.6,
                c: Math.random() < 0.6 ? '182,255,46' : '255,196,140',
            });
        }
    };
    o.down = () => {
        fast = 5;
        spark(46, 2);
    };
    scene(o.el, (dt, t) => {
        fast += ((o.over ? 2.6 : 1) - fast) * Math.min(1, dt * 2.2);
        if ((w -= dt) < 0) {
            spark(1);
            w = 0.11 / fast;
        }
        wipe(g);
        g.globalCompositeOperation = 'lighter';
        const b = 0.5 + 0.5 * Math.sin(t * 2.2 * Math.min(2, fast));
        trace(g, core);
        g.closePath();
        for (const [wd, a] of [
            [46, 0.05],
            [28, 0.08],
            [14, 0.16],
            [6, 0.3],
        ]) {
            g.lineWidth = wd;
            g.strokeStyle = `rgba(182,255,46,${a * (0.35 + b)})`;
            g.stroke();
        }
        for (const q of L) {
            q.h += Math.abs(q.v) * fast * dt;
            comet(g, q.v < 0 ? rev.get(q.p) : q.p, q.h, 30, q.c, 4.4, true);
        }
        for (let i = sp.length; i--;) {
            const q = sp[i];
            q.l -= dt * q.d;
            if (q.l <= 0) {
                sp.splice(i, 1);
                continue;
            }
            q.x += (q.vx + Math.sin(t * 3 + i) * 12) * dt;
            q.y += q.vy * dt;
            q.vy *= 1 - 0.5 * dt;
            g.fillStyle = `rgba(${q.c},${q.l * 0.22})`;
            g.beginPath();
            g.arc(q.x, q.y, q.r * 3.4, 0, 7);
            g.fill();
            g.fillStyle = `rgba(${q.c},${q.l})`;
            g.beginPath();
            g.arc(q.x, q.y, q.r, 0, 7);
            g.fill();
        }
        g.globalCompositeOperation = 'source-over';
    });
}

// care: four cells kept full. Tap one and it is filled again.
{
    const o = board('care'),
        g = o.g,
        cells = [0, 1, 2, 3].map((i) => ({ x: -0.63 + i * 0.42, v: 0, on: i === 0 })),
        P = cells.map((c) => {
            const p = new Path2D();
            round(0.158, 0.692, 0.05).forEach((q, i) => {
                const a = at(GEO.care, q[0] + c.x, q[1]);
                i ? p.lineTo(...a) : p.moveTo(...a);
            });
            p.closePath();
            return p;
        });
    let rest = 0;
    o.down = () => {
        g.save();
        g.setTransform(1, 0, 0, 1, 0, 0);
        const i = P.findIndex((p) => g.isPointInPath(p, o.x, o.y));
        g.restore();
        if (i >= 0) {
            cells[i].drain = true;
            rest = 0;
        }
    };
    scene(
        o.el,
        (dt, t) => {
            const c = cells.find((c) => !c.drain && c.v < 1);
            if (c) c.v = Math.min(1, c.v + dt * 0.62);
            else if ((rest += dt) > 2.6) {
                cells.forEach((c) => (c.drain = true));
                rest = 0;
            }
            wipe(g);
            cells.forEach((c, i) => {
                if (c.drain && (c.v -= dt * 3) <= 0) {
                    c.v = 0;
                    c.drain = false;
                }
                if (c.v <= 0) return;
                const a = -0.7,
                    b = a + c.v * 1.1,
                    q = [
                        [-0.17, a],
                        [0.17, a],
                        [0.17, b],
                        [-0.17, b],
                    ].map(([x, y]) => at(GEO.care, c.x + x, y)),
                    m = at(GEO.care, c.x, a),
                    n = at(GEO.care, c.x, b),
                    f = g.createLinearGradient(...m, ...n);
                f.addColorStop(0, '#2741d0');
                f.addColorStop(0.75, '#3f5bf0');
                f.addColorStop(1, c.v < 1 ? '#b9c6ff' : '#4c67f5');
                g.save();
                g.clip(P[i]);
                trace(g, q);
                g.closePath();
                g.fillStyle = f;
                g.fill();
                if (c.v === 1) {
                    const s = ((t * 0.35 + i * 0.12) % 1) * 1.9 - 0.95,
                        u = at(GEO.care, c.x, s - 0.16),
                        v = at(GEO.care, c.x, s + 0.16),
                        k = g.createLinearGradient(...u, ...v);
                    k.addColorStop(0, '#fff0');
                    k.addColorStop(0.5, '#ffffff73');
                    k.addColorStop(1, '#fff0');
                    g.fillStyle = k;
                    g.fill();
                }
                g.restore();
            });
        },
        () => 0,
    );
}

// getting found: a search is typed, one business climbs to the top
{
    const el = $('#seek'),
        em = $('em', el),
        me = $('.me', el),
        rows = $$('.rows>div:not(.me)', el),
        Q = ['gyms near me', 'solar panels in Lucknow', 'salon open now', 'best cafe nearby'];
    let q = 0,
        n = 0,
        w = 0,
        pos = 0;
    const set = (p) => {
        pos = p;
        me.style.transform = `translateY(${p * 72}px)`;
        rows.forEach((r, i) => (r.style.transform = `translateY(${(i < p ? i : i + 1) * 72}px)`));
    };
    set(0);
    em.textContent = Q[0];
    n = Q[0].length;
    w = 1.2;
    scene(el, (dt) => {
        if ((w -= dt) > 0) return;
        const s = Q[q % Q.length];
        if (n < s.length) {
            em.textContent = s.slice(0, ++n);
            w = 0.055 + Math.random() * 0.05;
            if (n === s.length) w = 0.45;
        } else if (pos > 0) {
            set(pos - 1);
            w = pos ? 0.55 : 2.2;
        } else {
            q++;
            n = 0;
            em.textContent = '';
            set(2);
            w = 0.5;
        }
    });
}

// SolarOS: the sun moves over the panels, or follows the pointer.
// The tile is only there while the product is published.
const solar = $('#solar');
if (solar) {
    const el = solar;
    let x = 0.8,
        y = 0.4,
        m = null;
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
        const a = m || [0.5 + 0.52 * Math.cos(t * 0.45), 0.62 - 0.4 * Math.abs(Math.sin(t * 0.45))],
            k = 1 - Math.exp(-dt * 5);
        x += (a[0] - x) * k;
        y += (a[1] - y) * k;
        el.style.setProperty('--x', (x * 100).toFixed(1) + '%');
        el.style.setProperty('--y', (y * 100).toFixed(1) + '%');
    });
}
