// mailing module — Alpine.js component. Talks to /api/mailing* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('mailingPage', () => ({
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
            const r = await fetch('/api/mailing/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        openCreate() {
            this.mode = 1;
            this.form = display_name: '', subject: '', body: '', state: '', sent_count: 0;
            this.message = '';
        },
        openEdit(r) {
            this.mode = 2;
            this.form = Object.assign({}, r);
            this.message = '';
        },
        async submit() {
            const body = new URLSearchParams(this.form);
            const create = this.mode === 1;
            const r = await fetch('/api/mailing', {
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
        async remove(r) {
            if (!confirm('確定刪除？')) return;
            const r2 = await fetch('/api/mailing?uuid=' + encodeURIComponent(r.uuid), {
                method: 'DELETE', credentials: 'same-origin'
            });
            if (r2.status === 204) await this.refresh();
        }
    }));
});
