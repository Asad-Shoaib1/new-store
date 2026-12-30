const selector = '[data-scroll-reveal], [data-arrival-reveal]';

export default function initScrollReveal() {
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const observed = new WeakSet();
    const observer = new IntersectionObserver(entries => {
        entries.forEach(({ target, isIntersecting, boundingClientRect }) => {
            if (isIntersecting) {
                target.classList.remove('reveal-pending');
                target.classList.add('is-revealed');
            } else if (boundingClientRect.bottom <= 0 || boundingClientRect.top >= window.innerHeight) {
                // Reset only after the entire card leaves view, so it can replay in either direction.
                target.classList.remove('is-revealed');
                target.classList.add('reveal-pending');
            }
        });
    }, { threshold: [0, 0.12], rootMargin: '0px' });
    function observe(root) {
        const elements = [...(root.matches?.(selector) ? [root] : []), ...root.querySelectorAll(selector)];
        elements.forEach((element, index) => {
            if (observed.has(element)) return;
            observed.add(element);
            if (!element.style.getPropertyValue('--reveal-delay')) {
                element.style.setProperty('--reveal-delay', (index % 4) * 70 + 'ms');
            }
            element.classList.add('reveal-pending');
            observer.observe(element);
        });
    }
    observe(document);
    // Include cards inserted by Livewire filters, pagination, or navigation.
    new MutationObserver(records => {
        records.forEach(record => record.addedNodes.forEach(node => {
            if (node.nodeType === 1) observe(node);
        }));
    }).observe(document.body, { childList: true, subtree: true });
}
