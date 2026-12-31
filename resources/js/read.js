import { $, $$, cl, calm, onScroll } from './core.js';

// Reading pages: the list of sections follows along, and a thin bar shows how far you are.
const links = $$('.toc a'),
    heads = links.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1)))),
    bar = $('#bar'),
    prose = $('.prose');
links.forEach((a, i) =>
    a.addEventListener('click', (e) => {
        e.preventDefault();
        history.replaceState({}, '', a.hash);
        heads[i].scrollIntoView({ behavior: calm ? 'auto' : 'smooth' });
    }),
);
onScroll(() => {
    let n = 0;
    heads.forEach((h, i) => {
        if (h.getBoundingClientRect().top < innerHeight * 0.35) n = i;
    });
    links.forEach((a, i) => a.classList.toggle('on', i === n));
    if (bar) {
        const r = prose.getBoundingClientRect();
        bar.style.transform = `scaleX(${cl((innerHeight * 0.6 - r.top) / r.height)})`;
    }
});
