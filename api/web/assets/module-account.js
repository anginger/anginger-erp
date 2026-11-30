// Account module — Alpine.js component. Talks to /api/account* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('accountPage', () => ({
        items: window.__ITEMS__ || [],
        q: '',
        filtered() {
            const q = (this.q || '').trim().toLowerCase();
            if (!q) return this.items || [];
            return this.items.filter(r => JSON.stringify(r).toLowerCase().includes(q));
        },
        async refresh() {
            const r = await fetch('/api/account/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        async post(m) {
            if (!window.confirm('過帳 ' + m.name + '？')) return;
            const r = await fetch('/api/account/post', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: m.uuid})
            });
            if (r.ok) await this.refresh();
        },
        async cancel(m) {
            if (!window.confirm('作廢 ' + m.name + '？')) return;
            const r = await fetch('/api/account/cancel', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: m.uuid})
            });
            if (r.ok) await this.refresh();
        }
    }));
});
