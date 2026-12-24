// Small things every page needs. The 3D lane is separate, in home.js.
const $$ = (s, root = document) => [...root.querySelectorAll(s)];

// phone menu
const nav = document.getElementById('nav'),
    burger = document.getElementById('burger');
const menu = (open) => {
    nav.classList.toggle('on', open);
    burger.setAttribute('aria-expanded', open);
};
burger.addEventListener('click', () => menu(!nav.classList.contains('on')));
addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('on')) {
        menu(false);
        burger.focus();
    }
});

// Site recordings: fetched and played only while they are on screen.
const saver = navigator.connection?.saveData || matchMedia('(prefers-reduced-motion: reduce)').matches,
    phone = Math.min(innerWidth, innerHeight) < 620;
const seen = new IntersectionObserver(
    (entries) =>
        entries.forEach(({ target: v, isIntersecting: on }) => {
            if (!on) return v.src && v.pause();
            if (v.dataset.poster) {
                v.poster = v.dataset.poster;
                delete v.dataset.poster;
            }
            if (saver) return;
            if (!v.src) v.src = phone ? v.dataset.srcSmall : v.dataset.src;
            v.play().catch(() => {});
        }),
    { rootMargin: '120px' },
);
$$('video[data-src]').forEach((v) => seen.observe(v));

addEventListener('click', (e) => {
    // reels: press to play, press again to pause, one at a time
    const reel = e.target.closest('[data-reel]');
    if (reel) {
        let v = reel.querySelector('video');
        if (!v) {
            v = Object.assign(document.createElement('video'), {
                src: reel.dataset.reel,
                poster: reel.querySelector('img')?.src || '',
                playsInline: true,
                muted: true,
                loop: true,
            });
            reel.replaceChildren(v);
        }
        $$('[data-reel] video').forEach((other) => {
            if (other === v) return;
            other.pause();
            other.parentNode.classList.remove('pl');
        });
        if (v.paused) v.play().catch(() => {});
        else v.pause();
        reel.classList.toggle('pl', !v.paused);
    }

    // YouTube and Vimeo players are created on demand
    const embed = e.target.closest('[data-embed-src]');
    if (embed) {
        const frame = Object.assign(document.createElement('iframe'), {
            src: embed.dataset.embedSrc,
            title: embed.dataset.title,
            allow: 'autoplay; fullscreen; picture-in-picture',
            allowFullscreen: true,
        });
        embed.replaceWith(frame);
    }
});

// One click, one message.
document.getElementById('contact-form')?.addEventListener('submit', (e) => {
    const button = e.target.querySelector('[data-busy]');
    button.disabled = true;
    button.textContent = button.dataset.busy;
});
addEventListener('pageshow', (e) => e.persisted && location.pathname === '/contact' && location.reload());
