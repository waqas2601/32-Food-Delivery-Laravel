import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Order tracker: polls the status endpoint so the page feels live.
 * `initial` is the server-rendered state, `url` the JSON endpoint.
 */
Alpine.data('orderTracker', (initial, url) => ({
    state: initial,
    url,
    pulse: false,
    lastChecked: null,
    timer: null,
    init() {
        if (this.state.final) return;
        this.timer = setInterval(() => this.refresh(), 8000);
    },
    async refresh() {
        try {
            const res = await fetch(this.url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) return;
            const next = await res.json();
            if (next.status !== this.state.status) {
                this.pulse = true;
                setTimeout(() => (this.pulse = false), 2500);
            }
            this.state = next;
            this.lastChecked = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', second: '2-digit' });
            if (next.final) clearInterval(this.timer);
        } catch (e) {
            /* offline: keep showing last known state */
        }
    },
    stepIndex(key) {
        return ['placed', 'preparing', 'out_for_delivery', 'delivered'].indexOf(key);
    },
    done(key) {
        if (this.state.status === 'cancelled') return key === 'placed';
        return this.stepIndex(key) <= this.stepIndex(this.state.status);
    },
    current(key) {
        return this.state.status === key && !this.state.final;
    },
}));

// Global "loading" state: disable submit buttons & show a spinner once a form is submitted.
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || form.dataset.noLoading !== undefined) return;
    const btn = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
    if (!btn) return;
    setTimeout(() => {
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
        // re-enable after 10s if the response never arrives (e.g. offline)
        setTimeout(() => btn.classList.remove('is-loading'), 10000);
    }, 0);
});

// Restore buttons when the page is shown from the back/forward cache.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('.btn.is-loading').forEach((b) => b.classList.remove('is-loading'));
});

Alpine.start();
