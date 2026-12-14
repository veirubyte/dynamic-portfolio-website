(() => {
    'use strict';
    const dataNode = document.getElementById('itec311-data');
    let entries = [];
    if (dataNode?.textContent) {
        try { entries = JSON.parse(dataNode.textContent); } catch {}
    }
    if (!entries.length) {
        const finals = [...(window.itecFinals || [])].reverse().map(entry => ({...entry, term: 'Finals'}));
        const midterms = [...(window.itecMidterms || [])].reverse().map(entry => ({...entry, term: 'Midterms'}));
        entries = [...finals, ...midterms];
    }
    const projects = document.querySelector('#projects');
    if (!projects || !entries.length) return;
    const siteRoot = new URL('../../', document.currentScript.src);
    const itecRoot = new URL('.', document.currentScript.src);
    const media = (file, entry = current) => {
        if (!file) return '';
        if (/^https?:/i.test(file)) return file;
        if (file.startsWith('assets/')) return new URL(file, siteRoot).href;
        if (/^(?:finals|midterms)\//.test(file)) return new URL(file, itecRoot).href;
        return new URL((entry?.term === 'Finals' ? 'finals/' : 'midterms/') + file, itecRoot).href;
    };
    const heading = projects.parentElement.querySelector('h1');
    const header = document.createElement('div');
    header.className = 'collections';
    heading.before(header);
    header.append(heading);
    header.insertAdjacentHTML('beforeend', `
        <nav aria-label="Project collections">
            <a href="#personal">Personal projects</a>
            <a href="#itec311"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round" aria-hidden="true"><path d="M2 9 12 4l10 5-10 5zM6 11v5q6 5 12 0v-5M22 9v7"/></svg>ITEC 311</a>
        </nav>`);
    const [personal, course] = header.querySelectorAll('a');
    const panel = document.createElement('section');
    panel.className = 'course';
    panel.hidden = true;
    panel.setAttribute('aria-labelledby','course-name');
    projects.after(panel);
    panel.innerHTML = `
        <aside>
            <div class="course-eyebrow">Finals &amp; Midterms · 2026</div>
            <h2 id="course-name">Web Systems and Technologies 2</h2>
            <nav aria-label="ITEC 311 coursework"></nav>
            <select class="course-picker" aria-label="Choose an activity or project"></select>
        </aside>
        <article aria-labelledby="lesson-name">
            <div class="lesson-info"><span></span><a target="_blank" rel="noopener">Brief PDF ↗</a></div>
            <h3 id="lesson-name"></h3>
            <div class="lesson-dates"></div>
            <div class="lesson-controls">
                <select aria-label="Choose a problem"></select>
                <button aria-label="Previous problem">←</button>
                <button aria-label="Next problem">→</button>
            </div>
            <div class="lesson-pages" role="group" aria-label="Website pages"></div>
            <div class="lesson-prompt" aria-live="polite" aria-atomic="true">
                <div class="course-eyebrow">Problem</div>
                <p></p>
            </div>
            <div class="lesson-stage">
                <div class="lesson-view">
                    <div class="lesson-tools">
                        <button data-mode="output">Output</button>
                        <button data-mode="source">Source code</button>
                        <button data-mode="css">CSS</button>
                        <a target="_blank" rel="noopener"></a>
                    </div>
                    <div class="lesson-result"></div>
                </div>
                <figure class="lesson-shot" hidden>
                    <figcaption><span></span><a target="_blank" rel="noopener">Open full size ↗</a></figcaption>
                    <div class="shot-tabs" role="group" aria-label="Submitted screenshots" hidden></div>
                    <a class="shot-frame" target="_blank" rel="noopener"><img alt=""></a>
                </figure>
            </div>
            <p class="lesson-note"></p>
        </article>`;
    const find = selector => panel.querySelector(selector);
    const picker = find('.course-picker');
    const controls = find('.lesson-controls');
    const problemSelect = find('.lesson-controls select');
    const [previous,next] = controls.querySelectorAll('button');
    const pages = find('.lesson-pages');
    const shot = find('.lesson-tools a');
    const shotPanel = find('.lesson-shot');
    const shotLabel = find('.lesson-shot figcaption span');
    const shotTabs = find('.shot-tabs');
    const shotLinks = panel.querySelectorAll('.lesson-shot > a, .lesson-shot figcaption a');
    const shotImg = find('.lesson-shot img');
    const result = find('.lesson-result');
    const modes = panel.querySelectorAll('[data-mode]');
    const brief = find('.lesson-info a');
    const nav = find('aside nav');
    const terms = ['Finals', 'Midterms'].filter(term => entries.some(entry => entry.term === term));
    const links = [];
    for (const term of terms) {
        const group = document.createElement('div');
        group.className = 'course-group';
        group.textContent = term + ' · 2026';
        nav.append(group);
        const optgroup = document.createElement('optgroup');
        optgroup.label = term + ' · 2026';
        picker.append(optgroup);
        for (const entry of entries.filter(e => e.term === term)) {
            const link = document.createElement('a');
            link.href = '#itec311/' + entry.slug;
            const meta = document.createElement('span');
            meta.textContent = entry.posted + '  ·  ' + entry.kind;
            link.append(meta, entry.title);
            nav.append(link);
            optgroup.append(new Option(entry.posted + ' · ' + entry.title, entry.slug));
            links.push({entry, link});
        }
    }
    let current, item, position, mode;
    function mark(link,active) {
        if (active) link.setAttribute('aria-current','location');
        else link.removeAttribute('aria-current');
    }
    function showMode(value) {
        mode = value;
        for (const button of modes) {
            button.hidden = button.dataset.mode === 'css' && !current.css;
            button.setAttribute('aria-pressed',String(button.dataset.mode === mode));
        }
        result.replaceChildren();
        if (current.css && mode === 'output') {
            const link = document.createElement('a');
            link.href = shot.href;
            link.target = '_blank';
            link.rel = 'noopener';
            const image = new Image();
            image.src = shot.href;
            image.alt = 'Personal Profile Website, ' + item.label + ' page. Open full size.';
            link.append(image);
            result.append(link);
        } else {
            const pre = document.createElement('pre');
            pre.textContent = mode === 'css' ? current.css : item[mode];
            pre.className = mode === 'output' ? 'course-output' : 'course-code';
            pre.tabIndex = 0;
            result.append(pre);
        }
    }
    const compact = matchMedia('(max-width:600px)');
    function labelProblem() {
        if (!item) return;
        const kind = current.itemKind || 'Problem';
        for (const option of problemSelect.options) {
            const part = current.items[option.index];
            option.text = kind + ' ' + part.number + (compact.matches ? '' : ' · ' + part.label);
        }
        find('.lesson-prompt .course-eyebrow').textContent =
            compact.matches && item.number ? item.label : kind;
    }
    compact.addEventListener('change',labelProblem);
    function loadEntry(entry) {
        current = entry;
        links.forEach(({entry: itemEntry, link}) => mark(link, itemEntry === entry));
        picker.value = entry.slug;
        const count = entry.items.length;
        const unit = entry.css ? 'pages' : (entry.itemUnit || 'problems');
        find('.lesson-info span').textContent = entry.term + ' · ' + entry.kind + (count > 1 ? ' · ' + count + ' ' + unit : '');
        brief.hidden = !entry.pdf;
        if (entry.pdf) brief.href = media(entry.pdf, entry);
        find('h3').textContent = entry.title;
        find('.lesson-dates').textContent = 'Posted ' + entry.posted + ', 2026' +
            (entry.due ? '   ·   ' + (/^\d|^Aug|^Sep|^Oct|^Nov|^Dec/.test(entry.due) ? 'Due ' : '') + entry.due : '');
        controls.hidden = !!entry.css || entry.items.length <= 1;
        pages.hidden = !entry.css;
        problemSelect.replaceChildren();
        pages.replaceChildren();
        entry.items.forEach((part,i) => {
            if (entry.css) {
                const button = document.createElement('button');
                button.textContent = part.label;
                button.addEventListener('click',()=>go(i));
                pages.append(button);
            } else if (part.number) {
                problemSelect.add(new Option('',String(i)));
            }
        });
    }
    function route() {
        const [section,slug,key] = location.hash.split('/');
        const active = section === '#itec311';
        projects.hidden = active;
        panel.hidden = !active;
        mark(personal,!active);
        mark(course,active);
        if (!active) return;
        const entry = entries.find(e=>e.slug===slug) || entries[0];
        const changed = current !== entry;
        if (changed) loadEntry(entry);
        position = Math.max(0,entry.items.findIndex((part,i)=>String(part.number || i+1) === key));
        item = entry.items[position] || {
            label: 'No problems added yet',
            problem: 'Add problems or deliverables for this coursework entry in Admin → Projects → ITEC 311.',
            source: '',
            output: '',
        };
        if (entry.items.length) problemSelect.value = String(position);
        previous.disabled = !position;
        next.disabled = !entry.items.length || position === entry.items.length-1;
        Array.from(pages.children).forEach((button,i)=>button.setAttribute('aria-pressed',String(i===position)));
        labelProblem();
        find('.lesson-prompt p').textContent = item.problem;
        find('.lesson-note').textContent = item.note || '';
        function showShot(list, index = 0) {
            const activeShot = list[index] || list[0];
            const url = media(activeShot.src, entry);
            const fallback = entry.slug === 'variables' ? 'Original code' : 'Screenshot';
            const label = activeShot.label || fallback;
            shotLabel.textContent = list.length > 1 ? label : fallback;
            for (const link of shotLinks) link.href = url;
            shotImg.src = url;
            shotImg.alt = entry.title + (item.label ? ', ' + item.label : '') + ' ' + label.toLowerCase();
            Array.from(shotTabs.children).forEach((button, i) => button.setAttribute('aria-pressed', String(i === index)));
        }
        const shots = item.images?.length
            ? item.images
            : (item.image ? [{src: item.image, label: entry.slug === 'variables' ? 'Original code' : 'Screenshot'}] : []);
        const firstSrc = shots[0] ? media(shots[0].src, entry) : '';
        shot.href = firstSrc;
        shot.hidden = !current.css || !firstSrc;
        shot.textContent = 'Full size ↗';
        shotPanel.hidden = !!current.css || !shots.length;
        shotTabs.replaceChildren();
        shotTabs.hidden = shots.length <= 1;
        if (!current.css && shots.length) {
            if (shots.length > 1) {
                shots.forEach((entryShot, i) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = entryShot.label || ('View ' + (i + 1));
                    button.addEventListener('click', () => showShot(shots, i));
                    shotTabs.append(button);
                });
            }
            showShot(shots, 0);
        }
        showMode(changed ? 'output' : mode);
        course.href = location.hash;
        if (changed && header.getBoundingClientRect().bottom < 80) {
            panel.scrollIntoView({block:'start'});
        }
    }
    function go(i) {
        const part = current.items[i];
        if (part) location.hash = 'itec311/'+current.slug+'/'+(part.number || i+1);
    }
    for (const button of modes) button.addEventListener('click',()=>showMode(button.dataset.mode));
    picker.addEventListener('change',()=>{location.hash = 'itec311/'+picker.value});
    problemSelect.addEventListener('change',()=>go(Number(problemSelect.value)));
    previous.addEventListener('click',()=>go(position-1));
    next.addEventListener('click',()=>go(position+1));
    window.addEventListener('hashchange',route);
    route();
})();
