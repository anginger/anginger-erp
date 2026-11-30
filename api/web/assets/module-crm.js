// CRM module — Alpine.js component. Talks to /api/crm* (JSON API).
document.addEventListener('alpine:init', () => {
    Alpine.data('crmPage', () => ({
        items: window.__ITEMS__ || [],
        partners: window.__PARTNERS__ || [],
        stages: window.__STAGES__ || {},
        q: '',
        filtered() {
            const q = (this.q || '').trim().toLowerCase();
            if (!q) return this.items || [];
            return this.items.filter(r => JSON.stringify(r).toLowerCase().includes(q));
        },
        stageLabel(s) { return this.stages[s] || s; },
        partnerName(uuid) {
            const p = (this.partners || []).find(x => x.uuid === uuid);
            return p ? p.display_name : (uuid || '');
        },
        mode: 0,
        form: {},
        message: '',
        async refresh() {
            const r = await fetch('/api/crm/all', {credentials: 'same-origin'});
            if (r.ok) this.items = await r.json();
        },
        openCreate() {
            this.mode = 1;
            this.form = {display_name: '', partner_uuid: '', stage: 'new', probability: 10, expected_revenue: 0, next_action: '', description: '', active: 1};
            this.message = '';
        },
        openEdit(l) {
            this.mode = 2;
            this.form = Object.assign({}, l);
            this.message = '';
        },
        async submit() {
            const body = new URLSearchParams(this.form);
            const create = this.mode === 1;
            const r = await fetch('/api/crm', {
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
        async remove(l) {
            if (!confirm('確定刪除「' + l.display_name + '」？')) return;
            const r = await fetch('/api/crm?uuid=' + encodeURIComponent(l.uuid), {
                method: 'DELETE', credentials: 'same-origin'
            });
            if (r.status === 204) await this.refresh();
        }
    }));
});
