(() => {
    'use strict';
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const motion = () => reduced.matches ? 'instant' : 'smooth';
    const nav = document.querySelector('.glass');
    const toggle = nav.querySelector('.menu-toggle');
    const account = nav.querySelector('.account');
    const menuOpen = () => toggle.getAttribute('aria-expanded') === 'true';
    function setMenu(open) {
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        if (open && account) account.open = false;
    }
    toggle.addEventListener('click', () => setMenu(!menuOpen()));
    account?.addEventListener('toggle', () => { if (account.open) setMenu(false) });
    function closeOutside(event) {
        if (!event.target.closest('.menu-toggle,#main-links')) setMenu(false);
        if (account && !account.contains(event.target)) account.open = false;
    }
    document.addEventListener('click', closeOutside);
    document.addEventListener('focusin', closeOutside);
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        if (menuOpen()) {
            setMenu(false);
            toggle.focus();
        } else if (account?.open) {
            account.open = false;
            account.querySelector('summary').focus();
        }
    });
    matchMedia('(max-width:1120px)').addEventListener('change', () => setMenu(false));
    nav.querySelector('.main-links').addEventListener('click', event => {
        if (event.target.closest('a')) setMenu(false);
    });
    window.addEventListener('pageshow', () => {
        setMenu(false);
        if (account) account.open = false;
    });

    // Keep bookmarks from the former single-page gallery working.
    if (document.querySelector('#home')) {
        const followBookmark = () => {
            const key = location.hash.slice(1);
            if (!key) return;
            const legacy = {contact:'about.php#contact', certificates:'certifications.php#certificates', experiences:'experience.php'};
            if (legacy[key]) { location.replace(legacy[key]); return; }
            for (const link of nav.querySelectorAll('.main-links a')) {
                if (link.getAttribute('href') === key + '.php') location.replace(link.href);
            }
        };
        followBookmark();
        window.addEventListener('hashchange', followBookmark);
    }
    for (const link of document.querySelectorAll('a[href^="#"]')) {
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const section = document.getElementById(link.hash.slice(1));
            if (!section) return;
            event.preventDefault();
            history.replaceState(null, '', link.hash);
            section.scrollIntoView({behavior:motion()});
            section.focus({preventScroll:true});
        });
    }

    const search = document.querySelector('.archive-tools input');
    if (search) {
        const records = document.querySelectorAll('.record');
        const results = document.querySelector('.results');
        const categories = document.querySelector('.certificate-filters');
        categories.hidden = false;
        let selected = '';
        categories.addEventListener('click', event => {
            const choice = event.target.closest('button');
            if (!choice) return;
            selected = choice.dataset.category;
            for (const button of categories.children) button.setAttribute('aria-pressed',button === choice);
            searchRecords();
        });
        function searchRecords() {
            const terms = search.value.toLowerCase().trim().split(/\s+/);
            let count = 0;
            for (const record of records) {
                const text = record.textContent.toLowerCase();
                record.hidden = (selected !== '' && selected !== record.dataset.category) || !terms.every(term => text.includes(term));
                if (!record.hidden) count++;
            }
            results.textContent = count === 1 ? '1 certificate' : count + ' certificates';
            if (!count && records.length) results.textContent = 'No matching certificates';
        }
        search.addEventListener('input',searchRecords);
        window.addEventListener('pageshow',searchRecords);
    }

    for (const button of document.querySelectorAll('[data-pause]')) {
        button.addEventListener('click', () => {
            const paused = button.closest('.tech, #projects').classList.toggle('paused');
            button.textContent = paused ? '▶' : 'Ⅱ';
            button.setAttribute('aria-label', (paused ? 'Play ' : 'Pause ') + button.dataset.pause);
        });
    }

    const gallery = document.querySelector('#projects');
    if (gallery) setupProjects(gallery);
    function setupProjects(gallery) {
        const reel = gallery.querySelector('.reel');
        const view = gallery.querySelector('.view-mode');
        const filters = gallery.querySelectorAll('[data-filter]');
        const pause = gallery.querySelector('[data-pause]');
        pause.addEventListener('click', schedule);
        view.addEventListener('click', () => {
            const grid = gallery.classList.toggle('grid-view');
            view.setAttribute('aria-pressed', String(grid));
            reel.setAttribute('aria-label', grid ? 'Project grid' : 'Project carousel');
            reel.scrollLeft = 0;
            filterProjects();
            schedule();
        });

        let savedOnly = false;
        let visible = false;
        let timer;
        const playingArea = new Set();
        function updateMovies() {
            const active = !document.hidden && !reduced.matches && !gallery.classList.contains('paused');
            for (const movie of reel.querySelectorAll('video')) {
                if (!active || !playingArea.has(movie)) {
                    movie.pause();
                    if (reduced.matches) movie.classList.remove('playing');
                    continue;
                }
                if (!movie.src) movie.src = movie.dataset.src;
                movie.muted = true;
                movie.play().then(() => movie.classList.add('playing'))
                    .catch(() => movie.classList.remove('playing'));
            }
        }
        const observeMovies = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (entry.intersectionRatio >= .3) playingArea.add(entry.target);
                else playingArea.delete(entry.target);
            }
            updateMovies();
        }, {threshold:.3});
        for (const movie of reel.querySelectorAll('video')) observeMovies.observe(movie);
        function move(step) {
            const first = reel.querySelector('.project:not([hidden])');
            if (!first) return;
            const width = first.offsetWidth + parseFloat(getComputedStyle(reel).columnGap);
            const max = reel.scrollWidth - reel.clientWidth;
            let left = reel.scrollLeft + width * step;
            if (step > 0 && reel.scrollLeft >= max - 2) left = 0;
            if (step < 0 && reel.scrollLeft < 2) left = max;
            reel.scrollTo({left,behavior:motion()});
        }
        function schedule() {
            clearInterval(timer);
            updateMovies();
            if (gallery.classList.contains("grid-view") || !visible || reduced.matches || gallery.classList.contains('paused') || document.hidden) return;
            timer = setInterval(() => {
                if (!reel.matches(':hover,:focus-within,:active')) move(1);
            }, 6500);
        }
        new IntersectionObserver(entries => {
            visible = entries[0].isIntersecting;
            schedule();
        },{threshold:.25}).observe(reel);
        document.addEventListener('visibilitychange', schedule);
        reduced.addEventListener('change', schedule);
        reel.addEventListener('scrollend', schedule);
        for (const button of document.querySelectorAll('[data-step]')) {
            button.addEventListener('click', () => { move(Number(button.dataset.step)); schedule() });
        }
        function filterProjects() {
            let count = 0;
            for (const card of reel.children) {
                card.hidden = savedOnly && card.dataset.saved !== '1';
                if (!card.hidden) count++;
            }
            const empty = document.querySelector('#empty');
            empty.hidden = count > 0;
            empty.textContent = savedOnly ? 'No saved projects yet. Use the bookmark on a project to save it here.' : 'No projects published yet.';
            const canMove = !gallery.classList.contains('grid-view') && reel.scrollWidth > reel.clientWidth + 1;
            for (const arrow of gallery.querySelectorAll('[data-step]')) arrow.hidden = !canMove;
            pause.hidden = !reel.querySelector('.project:not([hidden]) video');
        }
        new ResizeObserver(filterProjects).observe(reel);
        gallery.addEventListener('savedchange',filterProjects);
        function selectFilter() {
            savedOnly = location.hash === '#saved' && filters.length > 1;
            for (const item of filters) {
                const active = (item.dataset.filter === 'saved') === savedOnly;
                item.classList.toggle('selected',active);
                item.setAttribute('aria-pressed',String(active));
            }
            reel.scrollLeft = 0;
            filterProjects();
        }
        for (const filter of filters) {
            filter.addEventListener('click', () => {
                history.replaceState(null,'',location.pathname + (filter.dataset.filter === 'saved' ? '#saved' : ''));
                selectFilter();
            });
        }
        window.addEventListener('hashchange',selectFilter);
        selectFilter();
    }


    // Decode one upcoming image at a time. Keep navigation and captions stationary.
    document.querySelectorAll('[data-flips]').forEach((sample, index) => {
        if (!('IntersectionObserver' in window) || !sample.animate) return;
        const images = JSON.parse(sample.dataset.flips);
        let visible = false, busy = false, current = 0, timer;
        const active = () => visible && !reduced.matches && !document.hidden;
        function schedule() {
            clearTimeout(timer);
            if (active() && !busy) timer = setTimeout(turn, 4200 + index * 1300);
        }
        async function turn() {
            if (!active()) return;
            busy = true;
            const next = new Image();
            next.alt = '';
            current = (current + 1) % images.length;
            next.src = images[current];
            try {
                await next.decode();
                if (!active()) return;
                const motion = sample.animate([
                    {transform:'rotateY(0deg)'}, {transform:'rotateY(-90deg)'}
                ], {duration:340, easing:'ease-in', fill:'forwards'});
                await motion.finished;
                sample.replaceChildren(next);
                motion.cancel();
                if (active()) await sample.animate([
                    {transform:'rotateY(90deg)'}, {transform:'rotateY(0deg)'}
                ], {duration:420, easing:'ease-out'}).finished;
            } catch {
                // Retain the current picture if a preview is unavailable.
            } finally {
                busy = false;
                schedule();
            }
        }
        new IntersectionObserver(([entry]) => {
            visible = entry.intersectionRatio >= .3;
            schedule();
        }, {threshold:.3}).observe(sample.closest('.tile'));
        document.addEventListener('visibilitychange', schedule);
        reduced.addEventListener('change', schedule);
    });

    const journey = document.querySelector('.journey');
    if (journey) {
        const filters = document.querySelector('.journey-filters');
        filters.hidden = false;
        filters.addEventListener('click', event => {
            const choice = event.target.closest('button');
            if (!choice) return;
            for (const button of filters.children) button.setAttribute('aria-pressed', button === choice);
            for (const entry of journey.children) {
                entry.hidden = choice.dataset.kind !== 'All' && choice.dataset.kind !== entry.dataset.kind;
            }
        });
    }

    setupReveals();
    function setupReveals() {
        if (reduced.matches || !('IntersectionObserver' in window)) return;
        const groups = [
            ['.identity-stage', ['.lanyard-rig', '.identity-copy .eyebrow', '.identity-copy h2', '.identity-copy .identity-role', '.identity-copy .identity-location', '.identity-copy .identity-actions', '.identity-copy .identity-hint'], 65],
            ['.tech', ['.tech-head', '.tech-card'], 95],
            ['#explore', ['#explore .tile'], 60],
            ['.spread', ['.cover', '.panel > *'], 55],
            ['#projects', ['.row', '.project'], 60],
            ['.cert-archive', ['.cert-archive-head', '.archive-tools', '.record'], 45],
            ['.page-resume', ['.resume-row', '.paper'], 90],
            ['footer', ['footer'], 0],
        ];
        const items = [];
        for (const [scopeSel, selectors, step] of groups) {
            for (const scope of document.querySelectorAll(scopeSel)) {
                let i = 0;
                for (const sel of selectors) {
                    const nodes = sel === scopeSel ? [scope] : scope.querySelectorAll(sel);
                    for (const el of nodes) {
                        if (el.hasAttribute('data-reveal')) continue;
                        el.setAttribute('data-reveal', '');
                        el.style.setProperty('--reveal-delay', Math.min(i * step, 380) + 'ms');
                        items.push(el);
                        i++;
                    }
                }
            }
        }
        if (!items.length) return;
        document.documentElement.classList.add('has-reveal');
        const show = el => {
            el.classList.add('is-revealed');
            io.unobserve(el);
        };
        const io = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (entry.isIntersecting) show(entry.target);
            }
        }, {threshold: .06, rootMargin: '0px 0px -3% 0px'});
        const scan = () => {
            const cut = innerHeight * .96;
            for (const el of items) {
                if (el.classList.contains('is-revealed')) continue;
                const r = el.getBoundingClientRect();
                if (r.width === 0 && r.height === 0) continue;
                if (r.top < cut) show(el);
            }
        };
        for (const el of items) io.observe(el);
        requestAnimationFrame(scan);
        window.addEventListener('scroll', scan, {passive: true});
        window.addEventListener('hashchange', () => setTimeout(scan, 60));
    }

    const idRig = document.querySelector('.lanyard-rig');
    if (idRig) setupIdentityCard(idRig);
    // A hanging badge: drag it to swing it on its single strap, scroll to sway it, click to flip.
    function setupIdentityCard(rig) {
        const card = rig.querySelector('.id-card');
        const strap = rig.querySelector('.lanyard-strap');
        const band = strap.querySelector('.strap-band');
        const stitch = strap.querySelector('.strap-stitch');
        const front = card.querySelector('.id-front');
        const back = card.querySelector('.id-back');
        const links = card.querySelectorAll('.qr-link');
        const toggle = document.querySelector('[data-flip-id]');
        const range = (v, lo, hi) => Math.max(lo, Math.min(hi, v));
        const soft = (v, limit) => limit * Math.tanh(v / limit);
        // x, y in px; rz, rx, ty (rotateY tilt) in degrees; v* are velocities.
        const s = {x:0, y:0, vx:0, vy:0, rz:0, vrz:0, rx:0, vrx:0, ty:0, vty:0, trx:0, tty:0, trz:0};
        let flipped = false, dragging = false, frame = 0, last = 0;
        let startX = 0, startY = 0, lastX = 0, lastY = 0, lastT = 0, startT = 0, travel = 0;
        let lastScrollY = window.scrollY, inStage = false, entered = false;

        function renderStrap() {
            const w = strap.clientWidth, h = strap.clientHeight;
            if (!w || !h) return;
            const kx = 360 / w, ky = 160 / h, rad = s.rz * Math.PI / 180;
            const ex = 180 + (s.x - 10 * Math.sin(rad)) * kx;
            const ey = 150 + (s.y + 10 * (Math.cos(rad) - 1)) * ky;
            const slack = s.y < 0 ? -s.y * .75 * ky : 0;
            const cx = 180 + (ex - 180) * .35;
            const cy = (ey - 4) * .55 + slack;
            const d = `M180 -4 Q${cx.toFixed(1)} ${cy.toFixed(1)} ${ex.toFixed(1)} ${ey.toFixed(1)}`;
            band.setAttribute('d', d);
            stitch.setAttribute('d', d);
        }
        function render() {
            card.style.transform = `translate3d(${s.x.toFixed(2)}px,${s.y.toFixed(2)}px,0) rotateZ(${s.rz.toFixed(2)}deg) rotateX(${s.rx.toFixed(2)}deg) rotateY(${s.ty.toFixed(2)}deg)`;
            renderStrap();
        }
        function settled() {
            const small = (...v) => v.every(n => Math.abs(n) < .05);
            return !dragging && small(s.x, s.y, s.vx / 10, s.vy / 10, s.rz, s.vrz, s.rx - s.trx, s.vrx, s.ty - s.tty, s.vty);
        }
        function step(now) {
            frame = 0;
            const dt = last ? Math.min((now - last) / 1000, .033) : 1 / 60;
            last = now;
            if (dragging) {
                s.vrz += ((s.trz - s.rz) * 150 - s.vrz * 10) * dt;
            } else {
                s.vx += (-185 * s.x - 13.5 * s.vx) * dt;
                s.vy += (-185 * s.y - 13.5 * s.vy) * dt;
                s.x += s.vx * dt;
                s.y += s.vy * dt;
                s.vrz += (-s.rz * 150 - s.vrz * 10 - s.vx * .35) * dt;
            }
            s.rz += s.vrz * dt;
            s.vrx += ((s.trx - s.rx) * 120 - s.vrx * 14) * dt;
            s.rx += s.vrx * dt;
            s.vty += ((s.tty - s.ty) * 120 - s.vty * 14) * dt;
            s.ty += s.vty * dt;
            render();
            if (settled()) {
                Object.assign(s, {x:0, y:0, vx:0, vy:0, rz:0, vrz:0, rx:s.trx, vrx:0, ty:s.tty, vty:0});
                render();
                last = 0;
            } else {
                frame = requestAnimationFrame(step);
            }
        }
        function wake() {
            if (reduced.matches) {
                if (!dragging) Object.assign(s, {x:0, y:0, vx:0, vy:0, rz:0, vrz:0, rx:0, ty:0, trx:0, tty:0});
                render();
            } else if (!frame) {
                frame = requestAnimationFrame(step);
            }
        }
        function glare(event, opacity) {
            const box = card.getBoundingClientRect();
            card.style.setProperty('--glare-x', ((event.clientX - box.left) / box.width * 100).toFixed(1) + '%');
            card.style.setProperty('--glare-y', ((event.clientY - box.top) / box.height * 100).toFixed(1) + '%');
            card.style.setProperty('--glare-o', opacity);
        }
        function setFlipped(next) {
            flipped = next;
            card.classList.toggle('is-flipped', flipped);
            front.setAttribute('aria-hidden', String(flipped));
            back.setAttribute('aria-hidden', String(!flipped));
            for (const link of links) link.tabIndex = flipped ? 0 : -1;
            if (toggle) {
                toggle.setAttribute('aria-pressed', String(flipped));
                toggle.firstChild.textContent = flipped ? 'Show front portrait ' : 'Flip ID card ';
                toggle.lastElementChild.textContent = flipped ? '↺' : '↻';
            }
            if (!reduced.matches) {
                s.vrz += flipped ? 42 : -42;
                wake();
            }
        }

        card.addEventListener('pointerdown', event => {
            if (event.button > 0 || event.target.closest('a, button')) return;
            dragging = true;
            card.setPointerCapture(event.pointerId);
            card.classList.add('is-dragging');
            startX = lastX = event.clientX;
            startY = lastY = event.clientY;
            startT = lastT = performance.now();
            travel = 0;
            s.vx = s.vy = 0;
            s.trx = s.tty = 0;
            glare(event, .72);
            wake();
        });
        card.addEventListener('pointermove', event => {
            if (!dragging) {
                if (event.pointerType !== 'mouse' || reduced.matches) return;
                const box = card.getBoundingClientRect();
                const nx = (event.clientX - box.left) / box.width - .5;
                const ny = (event.clientY - box.top) / box.height - .5;
                s.trx = -ny * 13;
                s.tty = nx * 15;
                glare(event, .55);
                wake();
                return;
            }
            const now = performance.now();
            const dx = event.clientX - startX, dy = event.clientY - startY;
            travel = Math.max(travel, Math.hypot(dx, dy));
            const room = Math.max(60, Math.min(145, (innerWidth - card.offsetWidth) / 2 + 36));
            const nx = soft(dx, room), ny = dy < 0 ? soft(dy, 65) : soft(dy, 135);
            const elapsed = Math.max(now - lastT, 1) / 1000;
            s.vx = range((nx - s.x) / elapsed, -1600, 1600);
            s.vy = range((ny - s.y) / elapsed, -1600, 1600);
            s.x = nx;
            s.y = ny;
            s.trz = range(-nx * .11 - s.vx * .006, -22, 22);
            s.trx = range(-ny * .08, -14, 14);
            s.tty = range(nx * .1, -16, 16);
            lastX = event.clientX;
            lastY = event.clientY;
            lastT = now;
            glare(event, .72);
            if (reduced.matches) s.rz = s.trz;
            wake();
            render();
        });
        function release(event, cancelled) {
            if (!dragging) return;
            dragging = false;
            card.classList.remove('is-dragging');
            if (card.hasPointerCapture(event.pointerId)) card.releasePointerCapture(event.pointerId);
            s.trx = s.tty = 0;
            card.style.setProperty('--glare-o', 0);
            if (!cancelled && travel < 7 && performance.now() - startT < 500) setFlipped(!flipped);
            wake();
        }
        card.addEventListener('pointerup', event => release(event, false));
        card.addEventListener('pointercancel', event => release(event, true));
        card.addEventListener('pointerleave', () => {
            if (dragging) return;
            s.trx = s.tty = 0;
            card.style.setProperty('--glare-o', 0);
            wake();
        });
        card.addEventListener('keydown', event => {
            if (event.target !== card || (event.key !== 'Enter' && event.key !== ' ')) return;
            event.preventDefault();
            setFlipped(!flipped);
        });
        toggle?.addEventListener('click', () => setFlipped(!flipped));
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => {
                inStage = entry.isIntersecting;
                if (inStage && !entered && !reduced.matches && !dragging) {
                    entered = true;
                    s.vrz += 32;
                    s.vx -= 28;
                    wake();
                }
            }, {threshold: .15}).observe(rig);
        }
        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            const dy = y - lastScrollY;
            lastScrollY = y;
            if (!inStage || dragging || reduced.matches || Math.abs(dy) < .5) return;
            const push = range(dy, -80, 80);
            s.vy = range(s.vy + push * 1.15, -300, 300);
            s.vrz = range(s.vrz + push * 1.35, -220, 220);
            s.vx = range(s.vx - push * .6, -200, 200);
            s.vrx = range(s.vrx - push * .4, -80, 80);
            wake();
        }, {passive: true});
        window.addEventListener('resize', renderStrap, {passive: true});
        reduced.addEventListener('change', wake);
        window.addEventListener('pageshow', render);
        render();
    }

    for (const form of document.querySelectorAll('.save,.contact-form')) {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const contact = form.classList.contains('contact-form');
            const status = contact ? form.querySelector('[role=status]') : document.querySelector('#save-status');
            const button = form.querySelector('button');
            button.disabled = true;
            status.textContent = '';
            try {
                const response = await fetch(form.action,{method:'POST',body:new FormData(form)});
                if (!response.headers.get('content-type')?.includes('application/json')) throw new Error('Refresh the page and try again.');
                const result = await response.json();
                if (!response.ok) throw new Error(result.message);
                if (contact) {
                    form.reset();
                    status.className = 'good';
                    status.textContent = result.message;
                } else {
                    const card = form.closest('article');
                    card.dataset.saved = result.saved ? '1' : '0';
                    button.setAttribute('aria-pressed', String(result.saved));
                    document.querySelector('#saved-count').textContent = result.count;
                    gallery.dispatchEvent(new Event('savedchange'));
                }
            } catch (error) {
                status.className = 'bad';
                status.textContent = error.message;
            } finally {
                button.disabled = false;
            }
        });
    }
})();
