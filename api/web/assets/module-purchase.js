// Purchase module — Alpine.js component. Talks to /api/purchase* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('purchasePage', () => ({
        items: window.__ITEMS__ || [],
        partners: window.__PARTNERS__ || [],
        products: window.__PRODUCTS__ || [],
        q: '',
        filtered() {
            const q = (this.q || '').trim().toLowerCase();
            if (!q) return this.items || [];
            return this.items.filter(r => JSON.stringify(r).toLowerCase().includes(q));
        },
        partnerName(uuid) {
            const p = (this.partners || []).find(x => x.uuid === uuid);
            return p ? p.display_name : (uuid || '');
        },
        mode: 0,
        form: {lines: []},
        message: '',
        async refresh() {
            const r = await fetch('/api/purchase/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        openCreate() {
            this.mode = 1;
            this.form = {partner_uuid: '', note: '', lines: [{product_uuid: '', qty: 1, price_unit: 0, tax_rate: 5}]};
            this.message = '';
        },
        addLine() {
            this.form.lines.push({product_uuid: '', qty: 1, price_unit: 0, tax_rate: 5});
        },
        async submit() {
            const r = await fetch('/api/purchase', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(this.form)
            });
            if (r.status === 201) {
                this.mode = 0;
                await this.refresh();
            } else {
                this.message = '送出失敗 (' + r.status + ')';
            }
        },
        async confirm(o) {
            if (!window.confirm('確認採購單 ' + o.name + '？將產生入庫撥貨單。')) return;
            const r = await fetch('/api/purchase/confirm', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: o.uuid})
            });
            if (r.ok) await this.refresh();
        },
        async cancel(o) {
            if (!window.confirm('取消 ' + o.name + '？')) return;
            const r = await fetch('/api/purchase/cancel', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({uuid: o.uuid})
            });
            if (r.ok) await this.refresh();
        }
    }));
});
