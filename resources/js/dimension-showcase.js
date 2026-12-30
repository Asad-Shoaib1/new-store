const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
}

function initWardrobe(root) {
    const viewport = root.querySelector('[data-bag-3d-viewport]');
    const scene = root.querySelector('[data-bag-3d-scene]');
    const spotlight = root.querySelector('[data-wardrobe-spotlight]');
    const items = [...root.querySelectorAll('[data-bag-3d-item]')];
    if (!viewport || !scene || !items.length) return;

    let pointerX = 0;
    let pointerY = 0;
    let hovering = false;
    let activeIndex = -1;
    let frame = 0;

    const openDoors = () => root.classList.add('is-open');
    openDoors();
    window.setTimeout(openDoors, 120);

    root.querySelectorAll('[data-wardrobe-door]').forEach((door) => {
        door.addEventListener('click', () => root.classList.toggle('is-open'));
    });

    const paint = () => {
        const ry = hovering ? pointerX * 16 : pointerX * 6;
        const rx = hovering ? 5 - pointerY * 5 : 6;
        scene.style.setProperty('--scene-ry', `${ry.toFixed(2)}deg`);
        scene.style.setProperty('--scene-rx', `${rx.toFixed(2)}deg`);
        scene.style.setProperty('--scene-z', hovering ? '24px' : '0px');

        items.forEach((item, index) => {
            const offset = Number(item.style.getPropertyValue('--offset')) || 0;
            const spin = hovering ? -offset * 8 + pointerX * 6 : -offset * 3;
            item.style.setProperty('--bag-spin', `${spin.toFixed(2)}deg`);
            item.classList.toggle('is-active', index === activeIndex);
        });

        root.classList.toggle('has-active', activeIndex >= 0);

        if (spotlight && activeIndex >= 0) {
            const active = items[activeIndex];
            const shell = viewport.getBoundingClientRect();
            const bag = active.getBoundingClientRect();
            const left = bag.left + bag.width / 2 - shell.left;
            spotlight.style.left = `${left}px`;
        }
    };

    const schedule = () => {
        if (frame) return;
        frame = requestAnimationFrame(() => {
            frame = 0;
            paint();
        });
    };

    const nearestBag = (clientX) => items.reduce((best, item, index) => {
        const rect = item.getBoundingClientRect();
        const dist = Math.abs(clientX - (rect.left + rect.width / 2));
        return dist < best.dist ? { index, dist } : best;
    }, { index: activeIndex < 0 ? Math.floor(items.length / 2) : activeIndex, dist: Infinity }).index;

    viewport.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch') return;
        const rect = viewport.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        hovering = true;
        pointerX = clamp(((event.clientX - rect.left) / rect.width) * 2 - 1, -1, 1);
        pointerY = clamp(((event.clientY - rect.top) / rect.height) * 2 - 1, -1, 1);
        activeIndex = nearestBag(event.clientX);
        schedule();
    });

    viewport.addEventListener('pointerleave', () => {
        hovering = false;
        pointerX = 0;
        pointerY = 0;
        activeIndex = -1;
        schedule();
    });

    items.forEach((item, index) => {
        item.addEventListener('pointerenter', () => {
            activeIndex = index;
            schedule();
        });
        item.addEventListener('focus', () => {
            activeIndex = index;
            schedule();
        });
    });

    paint();
}

export default function initDimensionShowcase() {
    const boots = () => {
        document.querySelectorAll('[data-bag-3d]').forEach((root) => {
            if (root.dataset.bag3dBound) return;
            root.dataset.bag3dBound = '1';
            if (!reduceMotion()) initWardrobe(root);
            else root.classList.add('is-open');
        });
    };

    boots();
    new MutationObserver(boots).observe(document.body, { childList: true, subtree: true });
}
