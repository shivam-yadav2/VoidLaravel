import { $, $$, track } from './core.js';
import talk from './talk.js';

// phone menu
const menu = $('#menu'),
    nav = $('#nav');
const open = (o) => {
    nav.classList.toggle('open', o);
    menu.setAttribute('aria-expanded', o);
    menu.textContent = o ? 'Close' : 'Menu';
    document.documentElement.style.overflow = o ? 'hidden' : '';
};
menu.addEventListener('click', () => open(!nav.classList.contains('open')));
addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('open')) {
        open(false);
        menu.focus();
    }
});
addEventListener('pageshow', () => open(false));

if ($('#talk')) talk($('#talk'));

// product videos: nothing is loaded from YouTube or Vimeo before the click
$$('[data-embed]').forEach((b) =>
    b.addEventListener('click', () => {
        const f = Object.assign(document.createElement('iframe'), {
            src: b.dataset.embed + '&autoplay=1',
            title: b.dataset.title,
            allow: 'autoplay; fullscreen',
            allowFullscreen: true,
        });
        const box = document.createElement('div');
        box.className = 'clip';
        box.append(f);
        b.replaceWith(box);
    }),
);

// which contact links people use
const WAYS = [
    [/^tel:/, 'phone'],
    [/^mailto:/, 'email'],
    [/wa\.me|api\.whatsapp/, 'whatsapp'],
];
addEventListener('click', (e) => {
    const a = e.target.closest('a[href]'),
        way = a && WAYS.find(([r]) => r.test(a.href));
    if (way) track('contact_click', { method: way[1] });
});
