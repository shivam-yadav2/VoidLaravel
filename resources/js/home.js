// Home page: the text and buttons over the 3D lane, and the six layers.
// lane.js (with three.js) is a separate download that starts only after the
// page itself is on screen.
const $ = (s, root = document) => root.querySelector(s),
    $$ = (s, root = document) => [...root.querySelectorAll(s)],
    clamp = (x) => Math.min(1, Math.max(0, x)),
    BAR = 64; // height of the fixed header

const top = (e) => e.getBoundingClientRect().top + scrollY,
    span = (e) => e.offsetHeight - innerHeight + BAR,
    progress = (e) => clamp((scrollY - top(e) + BAR) / span(e)),
    travel = (e, t) => scrollTo({ top: top(e) - BAR + span(e) * t, behavior: 'smooth' });

// ---- the lane
const { shops, base, version, trades } = JSON.parse($('#lane-data').textContent),
    LAST = shops.length - 1,
    lane = $('#lane'),
    slides = $('#slides'),
    canvas = $('#gl'),
    hero = $('#hero'),
    own = $('#own'),
    cards = $$('#card article'),
    rail = $$('#rail button'),
    lights = $('#lights');
let api,
    flat = false,
    dark = false,
    at = -1;

// A phone held upright walks the lane sideways: every shop is a slide in a
// normal scroll-snap row, so swiping feels like any other app and scrolling
// down simply goes on to the rest of the page. Wider screens walk by scrolling.
const upright = matchMedia('(max-width: 960px) and (orientation: portrait)'),
    calm = matchMedia('(prefers-reduced-motion: reduce)').matches,
    smooth = calm ? 'instant' : 'smooth',
    phone = () => upright.matches;

const go = (i) =>
    phone()
        ? slides.scrollTo({ left: i * slides.clientWidth, behavior: smooth })
        : travel(lane, i / LAST);

// Scrolling is eased around each stop, so every shop gets a moment to stand.
function position() {
    if (phone()) return slides.scrollLeft / (slides.clientWidth || 1);
    const v = progress(lane) * LAST,
        i = Math.floor(v),
        e = clamp((v - i - 0.16) / 0.68);
    return i + e * e * (3 - 2 * e);
}

function stop(i) {
    if (i === at) return;
    if (phone() && at >= 0 && navigator.userActivation?.hasBeenActive) navigator.vibrate?.(8);
    at = i;
    lane.dataset.at = i;
    rail.forEach((b, k) =>
        k === i ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current'),
    );
    cards.forEach((c) => (c.hidden = !phone() && +c.dataset.stop !== i));
    if (phone()) {
        const tab = rail[i],
            row = tab.parentElement;
        row.scrollTo({ left: tab.offsetLeft - (row.clientWidth - tab.offsetWidth) / 2, behavior: smooth });
    }
    $('#hour').textContent = shops[i].hour;
}

// Called for every drawn frame, and on scroll until the 3D is ready.
function overlay(cur, x, height, tall) {
    if (api && dark !== api.dark) lights.setAttribute('aria-pressed', (dark = api.dark));
    if (phone()) return; // the slides carry the text
    const opacity = tall ? Math.max(0, 1 - cur * 3) : cur > (api ? 1.4 : 0.5) ? 0 : 1,
        near = Math.round(cur),
        off = Math.abs(cur - near),
        card = $('#card'),
        show = off < 0.3 && near > 0 && near < LAST;
    hero.style.transform = tall
        ? `translateY(${-Math.min(1, cur * 2.2) * 70}px)`
        : height
          ? `translateX(${(-(x + 4.35) * canvas.clientHeight) / height}px)`
          : '';
    hero.style.opacity = opacity;
    hero.style.visibility = opacity > 0.02 ? 'visible' : 'hidden';
    card.classList.toggle('on', show);
    card.inert = !show;
    own.classList.toggle('on', near === LAST && off < 0.25);
}

function open(i, here) {
    if (here && shops[i].url) location.href = shops[i].url;
    else go(i);
}

// the visitor's own shop
let paint = '#ff5a36';
function sign() {
    const trade = $('#own-trade').value;
    api?.sign($('#own-name').value.trim().toUpperCase(), paint, trade, trades[trade]);
}
$('#own-name').addEventListener('input', sign);
$('#own-trade').addEventListener('change', sign);
$('#own-paint').addEventListener('click', (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    paint = b.dataset.c;
    $$('button', e.currentTarget).forEach((x) => x.setAttribute('aria-pressed', x === b));
    sign();
});

$('#rail').addEventListener('click', (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    const i = +b.dataset.i;
    if (!flat) go(i);
    else if (shops[i].url) location.href = shops[i].url;
});
$('#walk').addEventListener('click', (e) => {
    if (flat) return; // it is a normal link to the work page
    e.preventDefault();
    go(1);
});
lights.addEventListener('click', () => {
    if (!api) return;
    api.force(api.dark ? 0 : 1);
});

// ---- the lane on a phone
const height = (e) => e.getBoundingClientRect().height;

/** Tell the camera which part of the screen is free of text and panels. */
function measure() {
    slides.style.removeProperty('--dock');
    if (!phone() || flat) {
        if (api) api.phone = null;
        return;
    }
    const dock = Math.max(...cards.map(height), 0);
    slides.style.setProperty('--dock', `${dock}px`);
    if (!api) return;
    const from = canvas.getBoundingClientRect().top;
    api.phone = {
        title: $('h1', hero).getBoundingClientRect().bottom - from,
        hero: height($('.dock', hero)),
        dock,
        own: height(own),
    };
}

/** Turning the phone changes how the lane is walked, so start clean. */
function turn() {
    const i = Math.max(0, at);
    at = -1;
    hero.removeAttribute('style');
    own.classList.remove('on');
    $('#card').classList.remove('on');
    $('#card').inert = false;
    if (!flat) stop(i);
    measure();
    if (phone()) slides.scrollLeft = i * slides.clientWidth;
}
upright.addEventListener('change', turn);
slides.addEventListener('scroll', () => sync(), { passive: true });
slides.addEventListener(
    'touchmove',
    (e) => api?.fly(e.touches[0].clientX, e.touches[0].clientY),
    { passive: true },
);
slides.addEventListener('click', (e) => {
    if (phone() && !e.target.closest('.dock, article, form')) api?.tap(e.clientX, e.clientY);
});

/** One small step to the right and back, to show that the lane moves sideways. */
function nudge() {
    if (!phone() || calm) return;
    const still = () => phone() && slides.scrollLeft < 2 && lane.getBoundingClientRect().bottom > 200;
    setTimeout(() => {
        if (!still()) return;
        api.pace = 4;
        api.set(0.2);
        setTimeout(() => {
            if (still()) api.set(0);
            setTimeout(() => (api.pace = 0), 900);
        }, 650);
    }, 1800);
}

/** No WebGL, data saver on, or the 3D failed: the picture and the links stay. */
function keepPicture() {
    flat = true;
    lane.classList.add('flat');
    hero.removeAttribute('style');
    cards.forEach((c) => (c.hidden = true));
}

async function openLane() {
    const bar = $('#load');
    bar.hidden = false;
    try {
        const { lane: build } = await import('./lane.js');
        api = build(canvas, { shops, base, version, onStop: stop, onOpen: open });
    } catch (e) {
        console.warn(e);
        return keepPicture();
    }
    if (import.meta.env.DEV || self.HOLD) self.LANE = api;
    api.tick = overlay;
    api.onfont = sign;
    api.onprogress((ready) => {
        $('b', bar).style.width = `${Math.min(100, (ready / 2) * 100)}%`;
        if (ready < 2) return;
        if (!lane.classList.contains('ready')) nudge();
        lane.classList.add('ready');
        bar.classList.add('off');
    });
    measure();
    document.fonts.ready.then(measure);
    sign();
    sync();
}

// ---- six layers of a shop, pulled apart by scrolling
const layers = $('#layers'),
    pictures = $$('#stack img'),
    heads = $$('#lay button'),
    bodies = $$('#lay .bd'),
    row = $('#lay');
let active = -2;

// On a phone the six layers are a row of cards: swiping them pulls the shop apart.
const step = () => row.children[1].offsetLeft - row.children[0].offsetLeft;
row.addEventListener('scroll', () => pull(), { passive: true });

function pull() {
    const p = (scrollY - top(layers) + BAR) / span(layers),
        q = phone() ? row.scrollLeft / step() + 0.5 : clamp(p * 1.12 - 0.06) * 6,
        now = Math.max(0, Math.min(5, Math.floor(q))),
        apart = phone() ? 1 : clamp((p + 0.12) * 7),
        h = pictures[0].offsetHeight || 500,
        narrow = innerWidth <= 960;
    pictures.forEach((img, i) => {
        const d = i - Math.min(5, Math.max(0, q - 0.5)),
            near = Math.max(0, 1 - Math.abs(d)),
            y =
                (apart * (Math.sign(d) * Math.min(1, Math.abs(d)) * 0.3 + d * 0.115) +
                    (1 - apart) * (i - 2.5) * 0.07) *
                h,
            x = apart * near * (narrow ? 0 : -0.03) * h,
            scale = 0.78 - 0.06 * apart * Math.min(1, Math.abs(d)) + 0.1 * apart * near;
        img.style.transform = `translate(${x}px, ${y}px) scale(${scale})`;
        img.style.opacity = apart < 1 ? 1 : clamp((d < 0 ? 1.7 : 2.6) - Math.abs(d));
    });
    if (now === active) return;
    active = now;
    heads.forEach((b, i) => b.setAttribute('aria-expanded', i === now));
    bodies.forEach((b, i) => b.classList.toggle('on', i === now));
}
heads.forEach((b, i) =>
    b.addEventListener('click', () =>
        phone()
            ? row.scrollTo({ left: i * step(), behavior: smooth })
            : travel(layers, ((i + 0.5) / 6 + 0.06) / 1.12),
    ),
);

// ---- scroll
function sync() {
    if (!flat) {
        const here = lane.getBoundingClientRect().bottom > 0,
            pos = position();
        if (api) {
            api.run(here);
            api.set(pos);
        } else {
            stop(Math.round(pos));
            overlay(pos, 0, 0, innerWidth / innerHeight < 0.95);
        }
    }
    pull();
}
addEventListener('scroll', sync, { passive: true });
addEventListener('resize', () => {
    measure();
    sync();
});
measure();
sync();

if (navigator.connection?.saveData) keepPicture();
else {
    const start = () => (self.requestIdleCallback || setTimeout)(openLane);
    if (document.readyState === 'complete') start();
    else addEventListener('load', start, { once: true });
}
