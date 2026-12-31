import { $, $$, cl, ease, mix, seg, calm, scene, track, UP } from './core.js';

// Every answer drops a layer into the block. Sending the message closes it.
const obj = $('#bench'),
    box = obj.parentElement,
    im = $$('img:not(.sh)', obj),
    sh = $('.sh', obj),
    f = $('#contact-form'),
    sent = !f;
const has = (k) => !!(f.elements[k]?.value || '').trim(),
    mail = () => /^\S+@\S+\.\S+$/.test(f.elements.email.value.trim());
const full = () => [true, has('name'), mail(), has('kind'), has('budget'), has('brief')],
    v = sent ? [1, 1, 1, 1, 1, 1] : [1, 0, 0, 0, 0, 0];
let shut = 0;
if (sent) {
    const done = $('#done');
    done.focus({ preventScroll: true });
    track('generate_lead', { kind: done.dataset.kind || undefined });
} else {
    const err = $('#err'),
        button = $('button.btn', f);
    f.addEventListener('input', () => {
        err.textContent = '';
        $$('[aria-invalid]', f).forEach((e) => e.removeAttribute('aria-invalid'));
    });
    f.addEventListener('submit', (e) => {
        const bad = [
            ['name', has('name'), 'your name'],
            ['email', mail(), 'a working email'],
            ['brief', has('brief'), 'a line on what it should do'],
        ].filter((x) => !x[1]);
        if (bad.length) {
            e.preventDefault();
            bad.forEach(([k]) => f.elements[k].setAttribute('aria-invalid', true));
            err.textContent =
                'Please add ' +
                bad
                    .map((x) => x[2])
                    .join(', ')
                    .replace(/, ([^,]*)$/, ' and $1') +
                '.';
            f.elements[bad[0][0]].focus();
            return;
        }
        button.disabled = true;
        button.textContent = 'Sending';
    });
    addEventListener('pageshow', () => {
        button.disabled = false;
        button.textContent = 'Send my message';
    });
}
scene(box, (dt) => {
    const w = box.clientWidth,
        h = box.clientHeight,
        W = Math.min(w * 1.04, h * 0.92),
        k = calm ? 1 : 1 - Math.exp(-dt * 6),
        g = sent ? v : full();
    obj.style.setProperty('--w', W + 'px');
    shut += ((sent ? 1 : 0) - shut) * (calm ? 1 : 1 - Math.exp(-dt * 3.4));
    let y = 0;
    const Z = [];
    im.forEach((e, i) => {
        v[i] += ((g[i] || sent ? 1 : 0) - v[i]) * k;
        const o = ease(cl(v[i]));
        Z[i] = mix(y + (1 - o) * 0.7, [0, 0.47, 0.47, 0.47, 0.47, 0.485][i], shut);
        y += v[i] * (i ? 0.4 : 0.62);
        e.style.opacity = i > 0 && i < 5 ? o * (1 - seg(shut, 0.93, 0.99)) : o;
        e.style.transform = `translate3d(0,${-Z[i] * UP * W}px,0)`;
    });
    sh.style.opacity = 0.6;
    const tall = mix(y, 0.6, shut),
        s = mix(Math.min(1, (h - 40) / (W * (0.52 + tall * UP))), 1, shut);
    obj.style.transform = `translate3d(${w / 2 - (W * s) / 2}px,${h / 2 - W * s * 0.3786 + (tall / 2) * UP * W * s - W * s * 0.03}px,0) scale(${s})`;
});
