<div class="shop-bot" x-data="velloraChatbot()" @keydown.escape.window="if (open) { open = false; $refs.toggle.focus(); }">
    <section class="shop-bot-panel" id="shop-bot-chat" x-show="open" x-cloak x-transition role="dialog" aria-labelledby="shop-bot-title">
        <header class="shop-bot-header"><div><h2 id="shop-bot-title">Hi, I'm Velli!</h2><p>Your little shopping helper &middot; Automated answers</p></div><button type="button" aria-label="Close chatbot" @click="open = false; $refs.toggle.focus()">&times;</button></header>
        <div class="shop-bot-messages" x-ref="messages" role="log" aria-live="polite" aria-label="Chat messages">
            <template x-for="(item, index) in messages" :key="index"><p class="shop-bot-bubble" :class="{ 'is-user': item.user }" x-text="item.text"></p></template>
        </div>
        <div class="shop-bot-options"><template x-for="question in questions" :key="question"><button type="button" @click="send(question)" x-text="question"></button></template></div>
        <form class="shop-bot-compose" @submit.prevent="send()"><label for="shop-bot-input" class="sr-only">Ask Velli a question</label><input id="shop-bot-input" x-ref="input" x-model="message" placeholder="Ask me a question..." maxlength="500" autocomplete="off"><button type="submit" :disabled="!message.trim()" aria-label="Send message">&#10148;</button></form>
        <a class="shop-bot-human" href="https://wa.me/923425696683" target="_blank" rel="noopener noreferrer">Talk to our team on WhatsApp &#8599;</a>
    </section>
    <button type="button" class="shop-bot-toggle" x-ref="toggle" aria-label="Chat with Velli shopping helper" aria-controls="shop-bot-chat" :aria-expanded="open" @click="open = !open; if (open) $nextTick(() => $refs.input.focus())">
        <svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><path d="M32 14V8" stroke="#fff" stroke-width="3" stroke-linecap="round"/><circle cx="32" cy="6" r="4" fill="#fbbf24"/><rect x="10" y="17" width="44" height="35" rx="14" fill="#fff"/><rect x="4" y="27" width="6" height="15" rx="3" fill="#c4b5fd"/><rect x="54" y="27" width="6" height="15" rx="3" fill="#c4b5fd"/><ellipse cx="23" cy="32" rx="3" ry="4" fill="#4338ca"/><ellipse cx="41" cy="32" rx="3" ry="4" fill="#4338ca"/><circle cx="17" cy="39" r="3" fill="#fda4af"/><circle cx="47" cy="39" r="3" fill="#fda4af"/><path d="M26 40q6 7 12 0" stroke="#4338ca" stroke-width="2.5" stroke-linecap="round"/><path d="m19 50-2 8 11-6" fill="#fff"/></svg>
        <span class="shop-bot-greeting">Ask Velli</span>
    </button>
</div>
