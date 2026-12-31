/* The SEO editor of one page: tabs, live Google preview, advice, schema maker.
   Used by resources/views/admin/seo/edit.blade.php. */
(function () {
    const $ = (id) => document.getElementById(id);
    const el = (tag, props, ...kids) => {
        const node = Object.assign(document.createElement(tag), props);
        node.append(...kids);
        return node;
    };
    const form = $('seo'),
        base = form.dataset;

    // ---- tabs, remembered in the address
    const tabs = [...document.querySelectorAll('[data-tab]')];
    const show = (id) => {
        tabs.forEach((t) => {
            const on = t.dataset.tab === id;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on);
            $('t-' + t.dataset.tab).hidden = !on;
        });
        $('tab').value = id;
    };
    tabs.forEach((t) =>
        t.addEventListener('click', () => {
            show(t.dataset.tab);
            history.replaceState(null, '', '#' + t.dataset.tab);
        }),
    );
    const wanted = $('tabs').dataset.open || location.hash.slice(1);
    show(tabs.some((t) => t.dataset.tab === wanted) ? wanted : 'search');

    // ---- preview and advice
    let page = null; // the page as it is live
    const text = (id) => $(id).value.trim();
    const full = (t) => (/void\s?layer/i.test(t) ? t : t + base.ending);
    const cut = (t, n) => (t.length > n ? t.slice(0, n).replace(/\s+\S*$/, '') + ' …' : t);
    const lower = (t) => (t || '').toLowerCase();

    function advice(title, description) {
        const list = [];
        const add = (ok, good, bad) => list.push([ok, ok ? good : bad]);
        add(title.length >= 30 && title.length <= 65, 'The title fits in Google.', title.length < 30 ? 'The title is short. There is room to say more.' : `The title is ${title.length} characters. Google cuts it near 60.`);
        add(description.length >= 70 && description.length <= 160, 'The description has a good length.', description.length < 70 ? 'The description is short. Aim for 70 to 160 characters.' : `The description is ${description.length} characters. The end will be cut.`);
        const phrase = lower(text('focus_phrase'));
        if (phrase) {
            const has = (t) => phrase.split(/\s+/).every((w) => lower(t).includes(w));
            add(has(title), 'The phrase is in the title.', 'Put the phrase in the title.');
            add(has(description), 'The phrase is in the description.', 'Use the phrase in the description.');
            if (page) {
                add(has(page.h1), 'The phrase is in the heading of the page.', 'The big heading of the page does not have the phrase.');
                add(has(page.body.slice(0, 1500)), 'The phrase comes early in the text.', 'Use the phrase in the first paragraph of the page.');
            }
        }
        if (page) {
            add(page.h1s === 1, 'The page has one main heading.', `The page has ${page.h1s} main headings. It should have one.`);
            add(page.words >= 250, `${page.words} words of text.`, `Only ${page.words} words of text. Pages that rank usually explain more.`);
            add(page.noAlt === 0, 'Every picture that needs a description has one.', `${page.noAlt} pictures have no alt text at all.`);
        }
        $('checks').replaceChildren(...list.sort((a, b) => a[0] - b[0]).map(([ok, t]) => el('li', { className: ok ? 'is-ok' : '', textContent: t })));
    }

    function preview() {
        const title = full(text('meta_title') || base.title);
        const description = text('meta_description') || base.description;
        $('p-title').textContent = cut(title, 62);
        $('p-text').textContent = cut(description, 158);
        $('s-title').textContent = text('og_title') || title;
        $('s-text').textContent = cut(text('og_description') || description, 110);
        document.querySelectorAll('.adm-count').forEach((o) => {
            const n = (o.dataset.for === 'meta_title' ? title : description).length;
            o.textContent = n;
            o.classList.toggle('is-off', n < +o.dataset.min || n > +o.dataset.max + 5);
        });
        advice(title, description);
    }
    form.addEventListener('input', preview);
    preview();

    $('og_image').addEventListener('change', (e) => {
        if (e.target.files[0]) $('s-image').src = URL.createObjectURL(e.target.files[0]);
    });

    const own = () => ($('own-gtm').hidden = !['also', 'only'].includes(form.elements.gtm_mode.value));
    form.addEventListener('change', own);
    own();

    // ---- read the live page once, for the advice and the automatic schema
    fetch(base.url)
        .then((r) => r.text())
        .then((html) => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const main = doc.querySelector('main') || doc.body;
            const h1s = main.querySelectorAll('h1');
            const body = main.textContent.replace(/\s+/g, ' ');
            page = { h1s: h1s.length, h1: h1s[0]?.textContent, body, words: body.split(' ').length, noAlt: main.querySelectorAll('img:not([alt])').length };
            const names = { WebSite: 'the website', WebPage: 'this page', BreadcrumbList: 'breadcrumbs', FAQPage: 'questions and answers', SoftwareApplication: 'the product', BlogPosting: 'the article', ItemList: 'the list on the page', CollectionPage: 'this page', ContactPage: 'this page', AboutPage: 'this page', Service: 'services', ProfessionalService: 'your business', LocalBusiness: 'your business', Organization: 'your business' };
            const types = [...doc.querySelectorAll('script[type="application/ld+json"]')].flatMap((s) => {
                const d = JSON.parse(s.textContent);
                return (d['@graph'] || [d]).map((x) => [].concat(x['@type'])[0]);
            });
            $('auto').textContent = types.length ? 'On the page now: ' + [...new Set(types)].map((t) => (names[t] ? `${names[t]} (${t})` : t)).join(', ') + '.' : 'Nothing on the page now.';
            preview();
        })
        .catch(() => ($('auto').textContent = 'The page could not be read.'));

    // ---- schema maker
    const TYPES = JSON.parse($('types').textContent);
    let blocks = JSON.parse($('schema_blocks').value || '[]');
    let timer;

    function store() {
        $('schema_blocks').value = JSON.stringify(blocks);
        clearTimeout(timer);
        timer = setTimeout(async () => {
            const body = new FormData();
            body.append('_token', form.elements._token.value);
            body.append('blocks', $('schema_blocks').value);
            body.append('custom', $('schema_custom').value);
            const r = await (await fetch(base.preview, { method: 'POST', body, headers: { Accept: 'application/json' } })).json();
            const empty = !blocks.length && !text('schema_custom');
            $('json').textContent = empty ? 'Nothing yet. Add a block on the left.' : r.json;
            $('custom-help').textContent = r.custom_ok ? 'For anything the blocks above don’t cover. The script tag may stay around it.' : 'This can’t be read yet. Look for a missing comma or bracket, and give every block an "@type".';
            $('custom-help').classList.toggle('adm-due', !r.custom_ok);
        }, 350);
    }

    function field(block, key, f, i) {
        const id = `b${i}-${key}`;
        const value = block.data[key] ?? '';
        let input;
        if (f.input === 'select') {
            input = el('select', { id }, ...Object.entries(f.options).map(([v, t]) => new Option(t, v, false, v === value)));
            block.data[key] ??= Object.keys(f.options)[0];
        } else if (['textarea', 'lines', 'pairs'].includes(f.input)) {
            input = el('textarea', { id, rows: f.input === 'pairs' ? 5 : 3, value });
        } else {
            input = el('input', { id, type: { url: 'url', number: 'number', date: 'date', datetime: 'datetime-local' }[f.input] || 'text', value });
            if (f.input === 'number') input.step = 'any';
        }
        input.addEventListener('input', () => {
            block.data[key] = input.value;
            store();
        });
        const label = el('label', { htmlFor: id, textContent: f.label });
        if (f.required) label.append(el('span', { className: 'adm-muted', textContent: ' needed' }));
        const wide = ['textarea', 'lines', 'pairs'].includes(f.input);
        return el('div', { className: 'adm-field' + (wide ? ' adm-field--full' : '') }, label, input, ...(f.help ? [el('span', { className: 'adm-help', textContent: f.help })] : []));
    }

    function draw() {
        $('blocks').replaceChildren(
            ...blocks
                .filter((b) => TYPES[b.type])
                .map((b, i) => {
                    const remove = el('button', { type: 'button', className: 'adm-btn adm-btn--sm adm-btn--danger', textContent: 'Remove' });
                    remove.addEventListener('click', () => {
                        blocks.splice(blocks.indexOf(b), 1);
                        draw();
                    });
                    return el(
                        'div',
                        { className: 'adm-card' },
                        el('div', { className: 'adm-page-head' }, el('h2', { textContent: TYPES[b.type].label }), remove),
                        el('div', { className: 'adm-grid-2' }, ...Object.entries(TYPES[b.type].fields).map(([k, f]) => field(b, k, f, i))),
                    );
                }),
        );
        store();
    }

    const help = () => ($('add-help').textContent = TYPES[$('add-type').value].help);
    $('add-type').addEventListener('change', help);
    help();
    $('add').addEventListener('click', () => {
        const type = $('add-type').value,
            fields = TYPES[type].fields;
        // What the page already says is filled in.
        const known = { name: base.label, title: '', description: text('meta_description') || base.description, url: base.url, image: base.image, currency: 'INR', country: 'IN', salary_currency: 'INR', datePosted: new Date().toISOString().slice(0, 10) };
        if (['LocalBusiness', 'Person'].includes(type)) known.name = known.description = '';
        const data = {};
        for (const k in fields) if (known[k]) data[k] = known[k];
        blocks.push({ type, data });
        draw();
        $('blocks').lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        $('blocks').lastElementChild.querySelector('input,textarea')?.focus({ preventScroll: true });
    });
    $('schema_custom').addEventListener('input', store);
    $('copy').addEventListener('click', async (e) => {
        await navigator.clipboard.writeText('<script type="application/ld+json">\n' + $('json').textContent + '\n</' + 'script>');
        e.target.textContent = 'Copied';
        setTimeout(() => (e.target.textContent = 'Copy'), 1500);
    });
    draw();
})();
