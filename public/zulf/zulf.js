(() => {
    const film = document.querySelector('[data-zulf-film]');
    const canvas = document.querySelector('[data-zulf-canvas]');
    if (!film || !canvas) return;

    const ctx = canvas.getContext('2d', { alpha: false });
    const dust = document.querySelector('[data-zulf-dust]');
    const dustCtx = dust.getContext('2d');
    const tilt = document.querySelector('[data-zulf-tilt]');
    const veil = document.querySelector('[data-zulf-veil]');
    const hint = document.querySelector('[data-zulf-hint]');
    const scrub = document.querySelector('[data-zulf-scrub]');
    const total = 96;
    const base = '/media/zulf-kahani/frame-';
    const images = new Array(total);
    const ready = new Array(total).fill(false);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const beats = [...document.querySelectorAll('[data-beat]')].map((el) => ({
        inner: el.querySelector('.zk-beat-inner'),
        a: Number(el.dataset.a),
        b: Number(el.dataset.b),
    }));

    let progress = 0;
    let intro = reduced ? 1 : 0;
    const introStart = performance.now();
    const introMs = 1100;
    let aimX = 0;
    let aimY = 0;
    let tiltX = 0;
    let tiltY = 0;
    let painted = -1;
    let paintedKey = '';

    const motes = Array.from({ length: 32 }, () => ({
        x: Math.random(),
        y: Math.random(),
        r: Math.random() * 1.3 + 0.25,
        s: Math.random() * 0.00018 + 0.00005,
        a: Math.random() * 0.28 + 0.06,
    }));

    function src(index) {
        return `${base}${String(index + 1).padStart(4, '0')}.webp`;
    }

    function loadOne(index) {
        return new Promise((resolve) => {
            const img = new Image();
            img.decoding = 'async';
            img.onload = () => {
                images[index] = img;
                ready[index] = true;
                resolve();
            };
            img.onerror = () => resolve();
            img.src = src(index);
        });
    }

    async function preload() {
        await loadOne(0);
        paint(true);
        let next = 1;
        async function worker() {
            while (next < total) {
                const index = next;
                next += 1;
                await loadOne(index);
            }
        }
        await Promise.all(Array.from({ length: 5 }, worker));
    }

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const width = film.clientWidth || window.innerWidth;
        const stage = canvas.parentElement;
        const height = stage.clientHeight || window.innerHeight;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        dust.width = canvas.width;
        dust.height = canvas.height;
        painted = -1;
    }

    function nearest(index) {
        if (ready[index]) return index;
        for (let step = 1; step < total; step += 1) {
            if (index - step >= 0 && ready[index - step]) return index - step;
            if (index + step < total && ready[index + step]) return index + step;
        }
        return -1;
    }

    function smooth(value) {
        return value * value * (3 - 2 * value);
    }

    function composition(value) {
        const narrow = window.innerWidth < 800;
        let heightRatio = narrow ? 0.68 : 0.74;
        if (value >= 0.22) heightRatio = narrow ? 0.76 : 0.82;
        if (!reduced && intro < 1 && value < 0.01) heightRatio += (1 - intro) * 0.06;
        return { heightRatio, mirror: value > 0.22 };
    }

    function paint(force) {
        const index = nearest(reduced ? 0 : Math.round(progress * (total - 1)));
        const shot = composition(reduced ? 0 : progress);
        const key = `${index}:${shot.heightRatio.toFixed(3)}:${shot.mirror ? 1 : 0}:${canvas.width}`;
        if (!force && key === paintedKey) return;
        const img = index >= 0 ? images[index] : null;
        if (!img) return;
        painted = index;
        paintedKey = key;
        const cw = canvas.width;
        const ch = canvas.height;
        const narrow = window.innerWidth < 800;
        const margin = cw * (narrow ? 0.04 : 0.05);
        const maxW = cw * (narrow ? 0.62 : 0.56);
        let dh = ch * shot.heightRatio;
        let dw = dh * (img.width / img.height);
        if (dw > maxW) {
            dw = maxW;
            dh = dw * (img.height / img.width);
        }
        const dx = cw - margin - dw;
        const dy = (ch - dh) / 2;
        const sx = img.width * 0.04;
        const sy = img.height * 0.045;
        const sw = img.width * 0.86;
        const sh = img.height * 0.91;
        ctx.imageSmoothingQuality = 'high';
        ctx.fillStyle = '#090807';
        ctx.fillRect(0, 0, cw, ch);
        ctx.save();
        if (shot.mirror) {
            ctx.translate(dx + dw, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(img, sx, sy, sw, sh, 0, dy, dw, dh);
        } else {
            ctx.drawImage(img, sx, sy, sw, sh, dx, dy, dw, dh);
        }
        ctx.restore();
        const band = Math.min(dw, dh) * 0.16;
        if (dx > 24) {
            const fade = ctx.createLinearGradient(dx - 8, 0, dx + band, 0);
            fade.addColorStop(0, '#090807');
            fade.addColorStop(1, 'rgba(9, 8, 7, 0)');
            ctx.fillStyle = fade;
            ctx.fillRect(0, 0, dx + band, ch);
        }
        const rightEdge = dx + dw;
        if (cw - rightEdge > 24) {
            const fade = ctx.createLinearGradient(rightEdge - band, 0, rightEdge + 12, 0);
            fade.addColorStop(0, 'rgba(9, 8, 7, 0)');
            fade.addColorStop(1, '#090807');
            ctx.fillStyle = fade;
            ctx.fillRect(rightEdge - band, 0, cw - (rightEdge - band), ch);
        }
    }

    function fade(value, start, end) {
        const edge = 0.05;
        if (value < start || value > end) return 0;
        const inn = start <= 0 ? 1 : Math.min(1, (value - start) / edge);
        const out = Math.min(1, (end - value) / edge);
        return Math.max(0, Math.min(inn, out));
    }

    function readProgress() {
        const distance = film.offsetHeight - window.innerHeight;
        const scrolled = Math.min(distance, Math.max(0, -film.getBoundingClientRect().top));
        progress = distance > 0 ? scrolled / distance : 0;
    }

    function placeCopy() {
        beats.forEach(({ inner, a, b }) => {
            let opacity = reduced ? (a === 0 ? 1 : 0) : fade(progress, a, b);
            if (!reduced && a === 0) opacity *= smooth(Math.min(1, intro));
            inner.style.opacity = opacity;
            inner.style.transform = `translate3d(0, ${(1 - opacity) * 18}px, 0)`;
        });
        if (hint) hint.style.opacity = progress < 0.035 && intro > 0.85 ? '1' : '0';
        if (scrub) scrub.style.transform = `scaleX(${reduced ? 1 : progress})`;
    }

    function drawDust() {
        if (reduced) return;
        const width = dust.width;
        const height = dust.height;
        dustCtx.clearRect(0, 0, width, height);
        motes.forEach((mote) => {
            mote.y -= mote.s * (1 + progress);
            if (mote.y < 0) mote.y = 1;
            dustCtx.beginPath();
            dustCtx.fillStyle = `rgba(228, 207, 164, ${mote.a})`;
            dustCtx.arc(mote.x * width, mote.y * height, mote.r * (window.devicePixelRatio || 1), 0, Math.PI * 2);
            dustCtx.fill();
        });
    }

    window.addEventListener('pointermove', (event) => {
        if (reduced) return;
        aimY = (event.clientX / window.innerWidth - 0.5) * 5.5;
        aimX = -(event.clientY / window.innerHeight - 0.5) * 3.4;
    });

    window.addEventListener('scroll', () => {
        readProgress();
        placeCopy();
        paint(false);
    }, { passive: true });

    window.addEventListener('resize', () => {
        resize();
        readProgress();
        paint(true);
    });

    function frame(now) {
        const before = intro;
        if (!reduced && progress < 0.012) intro = Math.min(1, (now - introStart) / introMs);
        else intro = 1;
        if (veil) {
            veil.style.opacity = String(1 - intro);
            veil.style.visibility = intro > 0.98 ? 'hidden' : 'visible';
        }
        tiltX += (aimX - tiltX) * 0.07;
        tiltY += (aimY - tiltY) * 0.07;
        if (tilt && !reduced) tilt.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
        if (before < 1) {
            paint(false);
            placeCopy();
        }
        drawDust();
        requestAnimationFrame(frame);
    }

    resize();
    readProgress();
    placeCopy();
    preload();
    requestAnimationFrame(frame);
})();
