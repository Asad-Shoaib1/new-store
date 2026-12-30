export default function purchasePopup(endpoint) {
    return {
        visible: false,
        purchase: null,
        timer: null,
        hideTimer: null,
        disposed: false,
        controller: null,
        seen: [],
        storageKey: 'vellora-purchase-popup',
        nextAt: 0,
        init() {
            try {
                const saved = JSON.parse(sessionStorage.getItem(this.storageKey) || '{}');
                this.seen = Array.isArray(saved.seen) ? saved.seen.slice(-100) : [];
                this.nextAt = Math.min(Number(saved.nextAt) || Date.now() + 15000, Date.now() + 15000);
            } catch { this.nextAt = Date.now() + 15000; }
            this.schedule(Math.max(0, this.nextAt - Date.now()));
        },
        save() {
            try { sessionStorage.setItem(this.storageKey, JSON.stringify({ seen: this.seen, nextAt: this.nextAt })); } catch {}
        },
        schedule(delay = 120000 + Math.floor(Math.random() * 60001)) {
            clearTimeout(this.timer);
            this.nextAt = Date.now() + delay;
            this.save();
            this.timer = setTimeout(() => this.showNext(), delay);
        },
        async showNext() {
            if (this.disposed) return;
            if (document.hidden) { this.schedule(); return; }
            this.controller = new AbortController();
            const timeout = setTimeout(() => this.controller?.abort(), 10000);
            try {
                const response = await fetch(endpoint, { signal: this.controller.signal, headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Purchase feed unavailable');
                const data = await response.json();
                if (this.disposed) return;
                let next = data.purchases?.find(item => !this.seen.includes(item.key))
                    || data.featured?.find(item => !this.seen.includes(item.key));
                if (!next && data.featured?.length) {
                    // Rotate product recommendations again without repeating real purchase claims.
                    this.seen = this.seen.filter(key => !key.startsWith('featured-'));
                    next = data.featured[0];
                }
                if (!next || document.hidden) { this.schedule(30000); return; }
                this.purchase = next;
                this.seen = [...this.seen, next.key].slice(-100);
                this.visible = true;
                this.nextAt = Date.now() + 6000 + 120000 + Math.floor(Math.random() * 60001);
                this.save();
                this.resumeDismissal();
            } catch {
                if (!this.disposed) this.schedule(30000);
            } finally { clearTimeout(timeout); }
        },
        pauseDismissal() { clearTimeout(this.hideTimer); },
        resumeDismissal() {
            clearTimeout(this.hideTimer);
            if (this.visible) this.hideTimer = setTimeout(() => this.dismiss(), 6000);
        },
        dismiss() {
            this.visible = false;
            clearTimeout(this.hideTimer);
            this.schedule();
        },
        destroy() {
            this.disposed = true;
            clearTimeout(this.timer);
            clearTimeout(this.hideTimer);
            this.controller?.abort();
        },
    };
}
