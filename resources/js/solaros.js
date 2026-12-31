import { $, $$, cl, ease, calm, pin, onScroll } from './core.js';

// One roof, one day: scrolling moves the sun and the work with it.
const f = $('#sky'),
    lay = $$('.lay', f),
    t = $$('.say2', f);
lay[0].style.opacity = 1;
pin($('#day'), (p) => {
    const x = p * 5.15,
        s = Math.min(4, Math.floor(x));
    // dawn, noon, late sun, night: each picture melts into the next at the change of step
    const a = [1, cl((x - 1.75) / 0.5), cl((x - 2.75) / 0.5), cl((x - 3.75) / 0.5)];
    lay.forEach((e, i) => {
        e.style.opacity = ease(a[i]);
        e.style.visibility = a[i] > 0 && !(a[i + 1] >= 1) ? 'visible' : 'hidden';
    });
    f.classList.toggle('lt', x < 3.98);
    t.forEach((e, i) => {
        e.classList.toggle('on', i === s);
        e.classList.toggle('past', i < s);
        if (i) $$('li', e).forEach((l, j) => l.classList.toggle('hot', (x - i) * 4.6 >= j + 0.2));
    });
});
const li = $$('#lit li');
onScroll(() =>
    li.forEach((e) => {
        const r = e.getBoundingClientRect();
        e.style.setProperty('--o', calm ? 1 : cl((innerHeight * 0.82 - r.top) / (innerHeight * 0.22)).toFixed(2));
    }),
);
