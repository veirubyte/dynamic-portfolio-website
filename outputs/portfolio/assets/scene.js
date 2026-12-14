(() => {
    'use strict';

    const track = document.querySelector('.track');
    const stage = track ? track.querySelector('.stage') : document.querySelector('.auth .view');
    if (!stage) return;
    const distance = stage.querySelector('.distance');
    const city = stage.querySelector('.city');
    const subject = stage.querySelector('.subject');
    const roofs = stage.querySelectorAll('.roof');
    const intro = stage.querySelector('.intro');
    const cue = stage.querySelector('.cue');
    const canvas = stage.querySelector('canvas');
    const ctx = canvas.getContext('2d');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const clamp = x => Math.max(0, Math.min(x, 1));
    const smooth = x => x * x * (3 - 2 * x);

    // All coordinates are relative to the uncropped Mayon photograph.
    const MAYON_SUMMIT = { x: .5, y: .303 };
    const W = 2720, H = 1530;
    const peakX = MAYON_SUMMIT.x * W, peakY = MAYON_SUMMIT.y * H;
    const avenues = [
        [[153,1140], [202,1200], [224,1280], [289,1344], [369,1395], [470,1455], [655,1534]],
        [[2418,1120], [2380,1178], [2300,1227], [2253,1260], [2178,1300], [2048,1374], [1920,1435], [1720,1534]]
    ];
    // Stable layouts across resizes and screen rotation.
    let seed = 703;
    function random() {
        seed = (1664525 * seed + 1013904223) >>> 0;
        return seed / 4294967296;
    }
    const series = (length, create) => Array.from({length}, (_, i) => create(i));
    const smoke = series(32, i => ({
        age: i / 32, drift: 360 + random() * 65, rise: 148 + random() * 72,
        phase: random() * 6.28, size: .72 + random() * .54
    }));
    const mist = series(17, i => ({
        x: i * (W + 800) / 17, y: 920 + random() * 94, speed: 3 + random() * 4,
        width: 170 + random() * 240, depth: 22 + random() * 43
    }));
    const stars = series(150, () => ({
        x: random() * W, y: random() * H * .37, r: .46 + random() ** 3 * 1.3,
        phase: random() * 6.28
    }));
    const cars = series(18, i => ({
        road: avenues[i % 2], outbound: i % 4 < 2,
        offset: (i + random()) / 18, speed: .022 + random() * .017
    }));
    const lights = [];

    // Pick bright window and streetlamp pixels in the lower city, avoiding blank roofs.
    function findLights() {
        if (!ctx || !city.naturalWidth) return;
        const strip = document.createElement('canvas');
        strip.width = W / 2;
        strip.height = 240;
        const sample = strip.getContext('2d');
        if (!sample) return;
        sample.drawImage(city, 0, -505, W / 2, H / 2);
        const pixels = sample.getImageData(0, 0, strip.width, strip.height).data;
        for (let y = 0; y < 235; y += 10) {
            for (let x = 0; x < strip.width; x += 14) {
                let brightest = 295, pos;
                for (let j = y; j < y + 10; j++) {
                    for (let i = x; i < Math.min(x + 14, strip.width); i++) {
                        const k = 4 * (j * strip.width + i);
                        const value = pixels[k] + pixels[k+1] + pixels[k+2];
                        if (value > brightest) { brightest = value; pos = k }
                    }
                }
                if (pos === undefined || random() > .47) continue;
                lights.push({
                    x: (pos / 4 % strip.width) * 2 + 1,
                    y: Math.floor(pos / 4 / strip.width) * 2 + 1011,
                    tone: pixels[pos] > pixels[pos+2] + 16 ? '#ffcf8a' : '#cce3ff',
                    phase: random() * 6.28, speed: .65 + random() * 2,
                    r: .9 + random() * 1.55
                });
            }
        }
    }

    // Reuse a single feathered brush for the halo, wisps and valley fog.
    const brush = document.createElement('canvas');
    brush.width = brush.height = 192;
    const paint = brush.getContext('2d');
    if (paint) {
        const fade = paint.createRadialGradient(96,96,0,96,96,96);
        fade.addColorStop(0, '#e2e9f3');
        fade.addColorStop(.46, 'rgba(198,213,232,.48)');
        fade.addColorStop(1, 'rgba(181,199,220,0)');
        paint.fillStyle = fade;
        paint.fillRect(0,0,192,192);
    }
    // Overlapping soft lobes give each rotating puff an irregular silhouette.
    const puff = document.createElement('canvas');
    puff.width = puff.height = 192;
    const vapor = puff.getContext('2d');
    if (vapor) {
        vapor.globalAlpha = .38;
        vapor.drawImage(brush, 0, 0);
        for (let i = 0; i < 40; i++) {
            const angle = random() * 2 * Math.PI;
            const radius = 62 * Math.sqrt(random());
            const size = 22 + random() * 48;
            const x = 96 + radius * Math.cos(angle) - size / 2;
            const y = 96 + radius * Math.sin(angle) - size / 2;
            vapor.drawImage(brush, x, y, size, size);
        }
    }
    function cloud(x, y, rx, ry, alpha, tilt = 0, texture = brush) {
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.translate(x, y);
        ctx.rotate(tilt);
        ctx.drawImage(texture, -rx, -ry, 2 * rx, 2 * ry);
        ctx.restore();
    }
    function pinpoint(x, y, r, tone, alpha) {
        ctx.fillStyle = tone;
        ctx.globalAlpha = alpha;
        ctx.beginPath();
        ctx.arc(x, y, r, 0, 2 * Math.PI);
        ctx.fill();
    }
    function traffic(car, time) {
        const progress = (time * car.speed + car.offset) % 1;
        const t = car.outbound ? 1 - progress : progress;
        const segment = t * (car.road.length - 1);
        const index = Math.min(Math.floor(segment), car.road.length - 2);
        const [x0, y0] = car.road[index], [x1, y1] = car.road[index + 1];
        const x = x0 + (x1 - x0) * (segment - index);
        const y = y0 + (y1 - y0) * (segment - index) + (car.outbound ? -3 : 3);
        const tone = car.outbound ? '#e68171' : '#ffda96';
        const a = clamp(Math.min(t, 1 - t) * 8);
        const r = 1.35 + 1.55 * t;
        pinpoint(x, y, r * 2.4, tone, a * .14);
        pinpoint(x, y, r, tone, a * .9);
    }

    function draw(time) {
        if (!ctx) return;
        ctx.clearRect(0, 0, W, H);
        for (const star of stars) {
            const a = (.5 + .13 * Math.sin(star.phase + time * .66)) * (1 - star.y / 600);
            pinpoint(star.x, star.y, star.r, '#f1f4ff', a);
        }
        ctx.globalAlpha = 1;
        cloud(peakX, peakY - 22, 220, 164, .095 + .022 * Math.sin(time * .69));
        for (const w of smoke) {
            // Staggered ages give a full plume on the first frame.
            const t = (w.age + time / 7.5) % 1;
            const curl = Math.sin(time * 1.55 + w.phase + 5 * t);
            const wind = Math.sin(time * 1.8 - 8 * t);
            const x = peakX - w.drift * t ** 1.55 + 15 * wind * Math.sin(Math.PI * t);
            const y = peakY - w.rise * t ** .8 + (18 * curl + 12 * wind) * t;
            const r = (17 + 119 * t) * w.size;
            const alpha = (track ? .36 : .48) * smooth(clamp(t * 12)) * (1 - t) ** 1.35;
            cloud(x, y, r, r * .68, alpha, .38 + .48 * curl, puff);
        }
        for (const band of mist) {
            const x = (band.x + time * band.speed) % (W + 800) - 400;
            cloud(x, band.y + 6 * Math.sin(x * .01), band.width, band.depth, .06, -.04);
        }
        for (const light of lights) {
            const twinkle = .5 + .5 * Math.sin(time * light.speed + light.phase);
            pinpoint(light.x, light.y, light.r, light.tone, .14 + .59 * twinkle);
        }
        for (const car of cars) traffic(car, time);
        ctx.globalAlpha = 1;
    }

    let target = 0, progress = 0, travel = 1, start = 0;
    let frame = 0, previous = 0, elapsed = 0, lastDraw = -1;
    let inView = true;
    function compose(p) {
        if (!track) return;
        const clearAt = .62;
        const part = smooth(clamp(p / clearAt));
        const reveal = reduced.matches ? 1 : smooth(clamp((p - clearAt) / .18));
        distance.style.transform = `translateY(${-3.3 * p}%) scale(${1.01 + .09 * p})`;
        subject.style.transform = `translateX(-50%) scale(${1 + .115 * p})`;
        roofs.forEach((roof, i) => {
            const shift = (44 * part + 49 * part ** 4) * (i ? 1 : -1);
            roof.style.transform = `translateX(${shift}%) scale(${1 + .18 * part})`;
            roof.style.opacity = 1 - smooth(clamp(part * 1.11));
            roof.style.setProperty('--blur', (4.5 * part).toFixed(2) + 'px');
        });
        intro.style.opacity = reveal;
        intro.style.setProperty('--reveal', reveal.toFixed(4));
        intro.classList.toggle('is-visible', reveal > .28 || reduced.matches);
        cue.style.opacity = 1 - clamp(p * 16);
        cue.style.pointerEvents = p > .06 ? 'none' : 'auto';
        cue.tabIndex = p > .06 ? -1 : 0;
        document.querySelector('.enter').hidden = reveal < .98 || reduced.matches;
    }
    function update(now) {
        frame = 0;
        const dt = previous ? Math.min((now - previous) / 1000, .08) : 1 / 60;
        previous = now;
        elapsed += dt;
        if (progress !== target) {
            progress += (target - progress) * (1 - Math.exp(-9 * dt));
            if (Math.abs(target - progress) < .0001) progress = target;
            compose(progress);
        }
        // Atmospheric movement is slow enough for 30 fps. Scroll stays at display rate.
        if (elapsed - lastDraw >= 1 / 30) {
            draw(elapsed);
            lastDraw = elapsed;
        }
        wake();
    }
    function wake() {
        if (!frame && inView && !document.hidden && !reduced.matches) {
            frame = requestAnimationFrame(update);
        }
    }
    function onScroll() {
        target = !track || reduced.matches ? 0 : clamp((window.scrollY - start) / travel);
        wake();
    }
    function resize() {
        const width = stage.clientWidth, height = stage.clientHeight;
        if (track) {
            start = track.getBoundingClientRect().top + window.scrollY;
            travel = Math.max(1, track.offsetHeight - height);
        }
        if (ctx) {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            // Match object-fit: cover and the city's object-position above.
            const scale = Math.max(width / W, height / H);
            const [px, py] = getComputedStyle(city).objectPosition.split(' ').map(parseFloat);
            const dx = (width - W * scale) * px / 100;
            const dy = (height - H * scale) * py / 100;
            ctx.setTransform(scale * dpr, 0, 0, scale * dpr, dx * dpr, dy * dpr);
            draw(elapsed);
        }
        onScroll();
        progress = target;
        compose(progress);
    }
    function setMotion() {
        cancelAnimationFrame(frame);
        frame = previous = 0;
        document.documentElement.classList.toggle('animated', !reduced.matches);
        resize();
    }
    if (city.complete) findLights();
    else city.addEventListener('load', () => { findLights(); draw(elapsed) }, {once: true});

    if (track) window.addEventListener('scroll', onScroll, {passive: true});
    else if ('ResizeObserver' in window) new ResizeObserver(resize).observe(stage);
    window.addEventListener('resize', resize, {passive: true});
    window.addEventListener('pageshow', resize);
    reduced.addEventListener('change', setMotion);
    document.addEventListener('visibilitychange', wake);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            wake();
        }).observe(stage);
    }
    setMotion();
})();
