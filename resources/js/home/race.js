import { $, $$, scene, calm } from '../core.js';

// shown: kilobytes downloaded for this page so far
// ---- the race: both pages downloading at the speed you pick
let shown = 0,
    ready;
{
    const el = $('#race'),
        [a, b] = $$('i', el),
        kbs = (v) => (v * 1024 * 8) / 1e6;
    let t = 99,
        seen = false;
    const show = () => {
        const m = +$('input:checked', el).value,
            x = kbs(shown || 480) / m,
            y = kbs(2362) / m;
        $('#mbps').textContent = m;
        a.style.setProperty('--b', Math.min(100, (t / x) * 100));
        b.style.setProperty('--b', Math.min(100, (t / y) * 100));
        const f = (v, n) => Math.min(v, n).toFixed(n < 1 ? 2 : 1) + ' s';
        $('#t1').textContent = f(t, x);
        $('#t2').textContent = f(t, y);
        return t < y;
    };
    ready = show;
    const go = () => {
        if (calm) {
            t = 99;
            show();
            return;
        }
        t = 0;
    };
    $('#net').addEventListener('change', go);
    scene(
        el,
        (dt) => {
            if (!seen) {
                seen = true;
                t = calm ? 99 : 0;
            }
            if (t < 99) {
                t += dt;
                if (!show()) t = 99;
            }
        },
        show,
    );
}

// ---- the weight of this page, measured in the browser: the page itself plus every file it has loaded
function weigh() {
    const all = [...performance.getEntriesByType('navigation'), ...performance.getEntriesByType('resource')];
    const kb = Math.round(all.reduce((n, e) => n + (e.encodedBodySize || 0), 0) / 1024);
    if (!kb || kb === shown) return;
    shown = kb;
    $('#kb').firstChild.textContent = kb;
    ready();
}
addEventListener('load', () => setTimeout(weigh));
new PerformanceObserver(() => setTimeout(weigh, 50)).observe({ type: 'resource', buffered: true });
