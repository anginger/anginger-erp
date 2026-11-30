// hr module — Alpine.js component. Talks to /api/hr* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('hrPage', () => ({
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
            const r = await fetch('/api/hr/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        openCreate() {
            this.mode = 1;
            this.form = display_name: '', department: '', job_title: '', work_email: '', work_phone: '', user_uuid: '', note: '', active: 1;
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
            const r = await fetch('/api/hr', {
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
            const r2 = await fetch('/api/hr?uuid=' + encodeURIComponent(r.uuid), {
                method: 'DELETE', credentials: 'same-origin'
            });
            if (r2.status === 204) await this.refresh();
        }
    }));
});
