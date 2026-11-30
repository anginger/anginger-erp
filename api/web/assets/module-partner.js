// Partner module — Alpine.js component. Talks to /api/partner* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('partnerPage', () => ({
        items: window.__ITEMS__ || [],
        q: '',
        filtered() {
            const q = (this.q || '').trim().toLowerCase();
            if (!q) return this.items || [];
            return this.items.filter(r => JSON.stringify(r).toLowerCase().includes(q));
        },
        mode: 0,
        form: {},
        message: '',
        async refresh() {
            const r = await fetch('/api/partner/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        openCreate() {
            this.mode = 1;
            this.form = {display_name: '', vat: '', customer_rank: 1, supplier_rank: 0, phone: '', mobile: '', email: '', street: '', city: '', zip: '', tags: '', note: '', active: 1};
            this.message = '';
        },
        openEdit(p) {
            this.mode = 2;
            this.form = Object.assign({}, p);
            this.message = '';
        },
        async submit() {
            const body = new URLSearchParams(this.form);
            const create = this.mode === 1;
            const r = await fetch('/api/partner', {
                method: create ? 'POST' : 'PUT',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body
            });
            if (r.status === 201 || r.status === 204) {
                this.mode = 0;
                await this.refresh();
            } else {
                this.message = '送出失敗 (' + r.status + ')';
            }
        },
        async remove(p) {
            if (!confirm('確定刪除「' + p.display_name + '」？')) return;
            const r = await fetch('/api/partner?uuid=' + encodeURIComponent(p.uuid), {
                method: 'DELETE', credentials: 'same-origin'
            });
            if (r.status === 204) await this.refresh();
        }
    }));
});
