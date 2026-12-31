import { $, calm } from './core.js';

// Topics and search are ordinary links and a form. With JavaScript only the list is swapped.
const list = $('#list'),
    form = $('#find'),
    q = $('#q');
let wait = 0,
    turn = 0;
async function show(url, push) {
    const my = ++turn;
    try {
        const r = await fetch(url, { headers: { Accept: 'text/html' } });
        if (!r.ok) throw r;
        const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
        if (my !== turn) return;
        const put = () => {
            list.replaceChildren(...$('#list', doc).childNodes);
            $('#tags').replaceChildren(...$('#tags', doc).childNodes);
            $('h1').textContent = $('h1', doc).textContent;
            document.title = doc.title;
        };
        if (push) history.pushState({}, '', url);
        else history.replaceState({}, '', url);
        if (document.startViewTransition && !calm) document.startViewTransition(put);
        else put();
    } catch {
        if (my === turn) location.href = url;
    }
}
$('#tags').addEventListener('click', (e) => {
    const a = e.target.closest('a');
    if (!a || e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    q.value = '';
    show(a.href, true);
});
const search = () => show(form.action + (q.value.trim() ? '?q=' + encodeURIComponent(q.value.trim()) : ''), false);
q.addEventListener('input', () => {
    clearTimeout(wait);
    wait = setTimeout(search, 250);
});
form.addEventListener('submit', (e) => {
    e.preventDefault();
    clearTimeout(wait);
    search();
});
addEventListener('popstate', () => show(location.href, false));
