<aside x-data="velloraPurchasePopup(@js(route('recent-purchases', [], false)))" x-show="visible" x-cloak
    x-transition:enter="purchase-popup-enter" x-transition:enter-start="purchase-popup-offscreen" x-transition:enter-end="purchase-popup-onscreen"
    x-transition:leave="purchase-popup-leave" x-transition:leave-start="purchase-popup-onscreen" x-transition:leave-end="purchase-popup-offscreen"
    @mouseenter="pauseDismissal()" @mouseleave="resumeDismissal()" @focusin="pauseDismissal()" @focusout="if (!$el.contains($event.relatedTarget)) resumeDismissal()"
    @keydown.escape="dismiss()" class="purchase-popup" :aria-label="purchase?.type === 'featured' ? 'Featured product' : 'Recent purchase'">
    <template x-if="purchase">
        <a :href="purchase.url" class="purchase-popup-content">
            <img :src="purchase.image" alt="" class="purchase-popup-image" x-on:error="$el.style.visibility = 'hidden'">
            <div>
                <p class="purchase-popup-eyebrow" x-text="purchase.type === 'featured' ? 'FEATURED PICK' : 'RECENT PURCHASE'"></p>
                <p x-show="purchase.type !== 'featured'" class="purchase-popup-customer"><strong x-text="purchase.firstName"></strong><span x-show="purchase.city"> from <span x-text="purchase.city"></span></span></p>
                <p class="purchase-popup-description"><span x-show="purchase.type !== 'featured'">Purchased </span><span x-text="purchase.product"></span></p>
                <span class="purchase-popup-link">View product &#8599;</span>
            </div>
        </a>
    </template>
    <button type="button" @click="dismiss()" class="purchase-popup-close" aria-label="Close notification">&times;</button>
</aside>
