// MRP module — Alpine.js component. Talks to /api/mrp* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('mrpPage', () => ({
        boms: window.__BOMS__ || [],
        work_orders: window.__WOS__ || [],
        products: window.__PRODUCTS__ || [],
        mode: 0, bomForm: {lines: []}, message: '',
        async refresh() {
            const r = await fetch('/api/mrp/all', {credentials: 'same-origin'});
            if (r.ok) { const j = await r.json(); this.boms = j.boms; this.work_orders = j.work_orders; }
        },
        openBom() {
            this.mode = 1;
            this.bomForm = {display_name: '', product_uuid: '', qty: 1, lines: [{product_uuid: '', qty: 1}]};
            this.message = '';
        },
        async submitBom() {
            const r = await fetch('/api/mrp/bom', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(this.bomForm)});
            if (r.status === 201) { this.mode = 0; await this.refresh(); } else { this.message = '送出失敗 (' + r.status + ')'; }
        },
        async makeWo(b) {
            const r = await fetch('/api/mrp/workorder', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({bom_uuid: b.uuid, qty: b.qty})});
            if (r.status === 201) await this.refresh();
        },
        async produce(w) {
            if (!window.confirm('生產 ' + w.display_name + ' x' + w.qty + '？將扣原料、增加成品庫存。')) return;
            const r = await fetch('/api/mrp/produce', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({uuid: w.uuid})});
            if (r.ok) await this.refresh();
        }
    }));
});
