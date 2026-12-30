import initScrollReveal from './scroll-reveal';
import initDimensionShowcase from './dimension-showcase';

function bootStorefrontMotion() {
    initScrollReveal();
    initDimensionShowcase();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootStorefrontMotion, { once: true });
} else {
    bootStorefrontMotion();
}
import chatbot from './chatbot';
window.velloraChatbot = chatbot;
import purchasePopup from './purchase-popup';

window.velloraPurchasePopup = purchasePopup;

let cartFlightOrigin;
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-add-to-cart]');
    if (!button || button.disabled) return;
    const image = document.querySelector('[data-cart-product-image]');
    if (!image) return;
    const bounds = image.getBoundingClientRect();
    const visible = bounds.bottom > 0 && bounds.top < window.innerHeight;
    cartFlightOrigin = { src: image.currentSrc || image.src, bounds: visible ? bounds : button.getBoundingClientRect() };
});
window.addEventListener('product-added-to-cart', () => {
    const target = document.querySelector('[data-cart-target]');
    const origin = cartFlightOrigin;
    cartFlightOrigin = null;
    if (!target || !origin || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const destination = target.getBoundingClientRect();
    const size = Math.min(160, origin.bounds.width);
    const x = origin.bounds.left + (origin.bounds.width - size) / 2;
    const y = origin.bounds.top + (origin.bounds.height - size) / 2;
    const dx = destination.left + destination.width / 2 - x - size / 2;
    const dy = destination.top + destination.height / 2 - y - size / 2;
    const flying = document.createElement('img');
    flying.src = origin.src;
    flying.alt = '';
    flying.className = 'cart-flying-product';
    flying.style.cssText = `left:${x}px;top:${y}px;width:${size}px;height:${size}px;`;
    document.body.append(flying);
    const flight = flying.animate([
        { transform: 'translate(0, 0) scale(1)', opacity: 1 },
        { transform: `translate(${dx * .45}px, ${dy * .45 - 90}px) scale(.65) rotate(-12deg)`, opacity: .95, offset: .45 },
        { transform: `translate(${dx}px, ${dy}px) scale(.12) rotate(10deg)`, opacity: .15 },
    ], { duration: 900, easing: 'cubic-bezier(.22,.61,.36,1)' });
    flight.finished.then(() => {
        flying.remove();
        const cart = document.querySelector('[data-cart-target]');
        cart?.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.3)' }, { transform: 'scale(1)' }], { duration: 350 });
    }).catch(() => flying.remove());
});
