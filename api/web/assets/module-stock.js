// Stock module — Alpine.js component. Talks to /api/stock* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('stockPage', () => ({
        items: window.__ITEMS__ || [],
        locations: [],
        q: '',
        filtered() {
            const q = (this.q || '').trim().toLowerCase();
            if (!q) return this.items || [];
            return this.items.filter(r => JSON.stringify(r).toLowerCase().includes(q));
        },
        typeLabel(t) { return {incoming: '入庫', outgoing: '出貨', internal: '內部移轉'}[t] || t; },
        loc(id) {
            const l = (this.locations || []).find(x => x._id === id);
            return l ? l.display_name : (id || '—');
        },
        async init() {
            const r = await fetch('/api/stock/locations', {credentials: 'same-origin'});
            if (r.ok) this.locations = await r.json();
        },
        async refresh() {
            const r = await fetch('/api/stock/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        async validate(p) {
            if (!window.confirm('驗證撥貨單 ' + p.name + '？將更新產品庫存數量。')) return;
            const r = await fetch('/api/stock/validate', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: p.uuid})
            });
            if (r.ok) await this.refresh();
        },
        async cancel(p) {
            if (!window.confirm('取消撥貨單 ' + p.name + '？')) return;
            const r = await fetch('/api/stock/cancel', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: p.uuid})
            });
            if (r.ok) await this.refresh();
        }
    }));
    document.addEventListener('alpine:initialized', () => {
        const el = document.querySelector('[x-data="stockPage()"]');
        if (el && el.__x && el.__x.$data && el.__x.$data.init) el.__x.$data.init();
    });
});
