/* The SEO check (resources/views/admin/seo/check.blade.php): reads every page
   of the site in this browser and says what to fix. Nothing is sent anywhere. */
(function () {
    const $ = (id) => document.getElementById(id);
    const el = (tag, props, ...kids) => {
        const node = Object.assign(document.createElement(tag), props);
        node.append(...kids);
        return node;
    };
    const pages = JSON.parse($('pages').textContent);
    const clean = (u) => u.split('#')[0].split('?')[0].replace(/\/$/, '');

    /** Runs jobs four at a time, so a small server is not flooded. */
    async function each(list, job) {
        const queue = [...list];
        await Promise.all(
            Array.from({ length: 4 }, async () => {
                while (queue.length) await job(queue.shift());
            }),
        );
    }

    async function read(p) {
        const start = performance.now();
        const r = await fetch(p.url, { cache: 'no-store' });
        const html = await r.text();
        p.fix = []; // breaks something
        p.better = []; // could be better
        p.time = performance.now() - start;
        if (!r.ok) return p.fix.push(`The page answers with error ${r.status}.`);

        const doc = new DOMParser().parseFromString(html, 'text/html');
        const main = doc.querySelector('main') || doc.body;
        const meta = (s) => doc.querySelector(s)?.getAttribute('content') || '';
        p.title = doc.title.trim();
        p.description = meta('meta[name=description]');
        p.noindex = /noindex/.test(meta('meta[name=robots]'));
        p.links = [...new Set([...doc.querySelectorAll('a[href]')].map((a) => new URL(a.getAttribute('href'), p.url)).filter((u) => u.origin === location.origin && !/^\/admin/.test(u.pathname)).map((u) => u.href.split('#')[0]))];

        if (p.noindex && !p.hidden) p.fix.push('Google is told not to list this page.');
        if (!p.title) p.fix.push('There is no title.');
        else if (p.title.length > 65) p.better.push(`The title has ${p.title.length} characters. Google cuts it near 60.`);
        else if (p.title.length < 25) p.better.push(`The title is short (${p.title.length} characters).`);
        if (!p.description) p.fix.push('There is no description.');
        else if (p.description.length > 165) p.better.push(`The description has ${p.description.length} characters. The end is cut after about 160.`);
        else if (p.description.length < 70) p.better.push(`The description is short (${p.description.length} characters).`);

        const h1 = main.querySelectorAll('h1').length;
        if (h1 !== 1) p.fix.push(h1 ? `There are ${h1} main headings (h1). Keep one.` : 'There is no main heading (h1).');
        const alt = main.querySelectorAll('img:not([alt])').length;
        if (alt) p.fix.push(`${alt} ${alt === 1 ? 'picture has' : 'pictures have'} no alt text.`);
        const canonical = doc.querySelector('link[rel=canonical]')?.href || '';
        if (!canonical) p.fix.push('There is no canonical address.');
        else if (clean(canonical) !== clean(p.url)) p.better.push(`Its canonical address is another page: ${canonical}`);
        if (!meta('meta[property="og:image"]')) p.better.push('There is no picture for sharing.');
        const words = main.textContent.trim().split(/\s+/).length;
        if (words < 120 && !p.hidden && !p.list) p.better.push(`There are only ${words} words of text.`);
        doc.querySelectorAll('script[type="application/ld+json"]').forEach((s) => {
            try {
                JSON.parse(s.textContent);
            } catch {
                p.fix.push('Its structured data can’t be read.');
            }
        });
        if (p.time > 3000) p.better.push(`It took ${(p.time / 1000).toFixed(1)} seconds to answer.`);
    }

    /** Pages that share the same words. */
    function twins(key, name) {
        const seen = {};
        pages.filter((p) => p[key] && !p.noindex).forEach((p) => (seen[p[key]] ??= []).push(p));
        Object.values(seen)
            .filter((l) => l.length > 1)
            .forEach((l) => l.forEach((p) => p.better.push(`Same ${name} as ${l.filter((x) => x !== p).map((x) => x.label).join(', ')}.`)));
    }

    function draw(links) {
        const fix = pages.reduce((n, p) => n + p.fix.length, 0);
        const better = pages.reduce((n, p) => n + p.better.length, 0);
        $('sum-title').textContent = fix + better ? `${pages.length} pages and ${links} links checked. ${fix} to fix, ${better} could be better.` : `${pages.length} pages and ${links} links checked. Everything is fine.`;
        const bad = pages.filter((p) => p.fix.length || p.better.length).sort((a, b) => b.fix.length - a.fix.length || b.better.length - a.better.length);
        $('out').replaceChildren(
            ...bad.map((p) =>
                el(
                    'div',
                    { className: 'adm-card' },
                    el('div', { className: 'adm-page-head' }, el('h2', { textContent: p.label }), el('div', { className: 'adm-head-actions' }, el('a', { href: p.url, target: '_blank', className: 'adm-btn adm-btn--sm', textContent: 'View' }), el('a', { href: p.edit, className: 'adm-btn adm-btn--sm', textContent: 'Edit SEO' }))),
                    el('ul', { className: 'adm-checks' }, ...p.fix.map((t) => el('li', { className: 'is-bad', textContent: t })), ...p.better.map((t) => el('li', { textContent: t }))),
                ),
            ),
        );
        const good = pages.length - bad.length;
        if (good && bad.length) $('out').append(el('p', { className: 'adm-muted', textContent: `Nothing to change on the other ${good}.` }));
    }

    $('run').addEventListener('click', async (e) => {
        e.target.disabled = true;
        $('sum').hidden = false;
        let done = 0;
        const step = (all, what) => {
            $('bar').style.width = (++done / all) * 100 + '%';
            $('sum-title').textContent = `${what} ${done} of ${all}`;
        };
        await each(pages, async (p) => {
            await read(p).catch(() => p.fix.push('The page could not be opened.'));
            step(pages.length, 'Page');
        });
        twins('title', 'title');
        twins('description', 'description');

        const known = new Set(pages.map((p) => clean(p.url)));
        const links = [...new Set(pages.flatMap((p) => p.links || []))];
        const rest = links.filter((u) => !known.has(clean(u)));
        done = 0;
        await each(rest, async (url) => {
            const r = await fetch(url, { method: 'HEAD' }).catch(() => null);
            if (!r || r.status >= 400) pages.filter((p) => p.links?.includes(url)).forEach((p) => p.fix.push(`Broken link: ${url.replace(location.origin, '')}`));
            step(rest.length, 'Link');
        });
        draw(links.length);
        e.target.disabled = false;
        e.target.textContent = 'Check again';
    });
})();
