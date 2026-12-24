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
    canvas = $('#gl'),
    hero = $('#hero'),
    own = $('#own'),
    cards = $$('#card article'),
    rail = $$('#rail button'),
    lights = $('#lights');
let api,
    flat = false,
    at = -1;

const go = (i) => travel(lane, i / LAST);

// Scrolling is eased around each stop, so every shop gets a moment to stand.
function position() {
    const v = progress(lane) * LAST,
        i = Math.floor(v),
        e = clamp((v - i - 0.16) / 0.68);
    return i + e * e * (3 - 2 * e);
}

function stop(i) {
    if (i === at) return;
    at = i;
    rail.forEach((b, k) =>
        k === i ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current'),
    );
    cards.forEach((c) => (c.hidden = +c.dataset.stop !== i));
    $('#hour').textContent = shops[i].hour;
}

// Called for every drawn frame, and on scroll until the 3D is ready.
function overlay(cur, x, height, tall) {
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
    const night = api.night < 0.5;
    api.force(night ? 1 : 0);
    lights.setAttribute('aria-pressed', night);
});

/** No WebGL, data saver on, or the 3D failed: the picture and the links stay. */
function keepPicture() {
    flat = true;
    lane.classList.add('flat');
    hero.removeAttribute('style');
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
        lane.classList.add('ready');
        bar.classList.add('off');
    });
    sign();
    sync();
}

// ---- six layers of a shop, pulled apart by scrolling
const layers = $('#layers'),
    pictures = $$('#stack img'),
    heads = $$('#lay button'),
    bodies = $$('#lay .bd');
let active = -2;

function pull() {
    const p = (scrollY - top(layers) + BAR) / span(layers),
        q = clamp(p * 1.12 - 0.06) * 6,
        now = Math.min(5, Math.floor(q)),
        apart = clamp((p + 0.12) * 7),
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
heads.forEach((b, i) => b.addEventListener('click', () => travel(layers, ((i + 0.5) / 6 + 0.06) / 1.12)));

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
addEventListener('resize', sync);
sync();

if (navigator.connection?.saveData) keepPicture();
else {
    const start = () => (self.requestIdleCallback || setTimeout)(openLane);
    if (document.readyState === 'complete') start();
    else addEventListener('load', start, { once: true });
}
