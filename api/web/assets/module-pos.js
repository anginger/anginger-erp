// POS module — Alpine.js component. Talks to /api/pos* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('posPage', () => ({
        orders: window.__ORDERS__ || [],
        session: window.__SESSION__ || null,
        partners: window.__PARTNERS__ || [],
        products: window.__PRODUCTS__ || [],
        mode: 0, form: {lines: []}, message: '',
        async refresh() {
            const r = await fetch('/api/pos/all', {credentials: 'same-origin'});
            if (r.ok) { const j = await r.json(); this.orders = j.orders; this.session = j.session; }
        },
        async openSession() {
            const r = await fetch('/api/pos/session', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: '{}'});
            if (r.ok) { this.session = await r.json(); }
        },
        async closeSession() {
            if (!this.session) return;
            const r = await fetch('/api/pos/session-close', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({uuid: this.session.uuid})});
            if (r.ok) await this.refresh();
        },
        openCreate() {
            this.mode = 1;
            this.form = {partner_uuid: '', lines: [{product_uuid: '', qty: 1, price_unit: 0}]};
            this.message = '';
        },
        async submit() {
            const r = await fetch('/api/pos/order', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({session_uuid: this.session.uuid, partner_uuid: this.form.partner_uuid, lines: this.form.lines})});
            if (r.status === 201) { this.mode = 0; await this.refresh(); } else { this.message = '送出失敗 (' + r.status + ')'; }
        },
        async pay(o) {
            if (!window.confirm('收款 ' + o.name + '？將產生出貨單與已過帳發票。')) return;
            const r = await fetch('/api/pos/pay', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({uuid: o.uuid})});
            if (r.ok) await this.refresh();
        }
    }));
});
