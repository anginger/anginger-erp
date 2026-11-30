// Barcode module — Alpine.js component. Talks to /api/barcode/lookup.
document.addEventListener('alpine:init', () => {
    Alpine.data('barcodePage', () => ({
        code: '', found: null, message: '',
        async lookup() {
            this.found = null; this.message = '';
            if (!this.code) return;
            const r = await fetch('/api/barcode/lookup?code=' + encodeURIComponent(this.code), {credentials: 'same-origin'});
            if (r.ok) { this.found = await r.json(); this.code = ''; }
            else { this.message = '查無此品號 (' + r.status + ')'; }
        }
    }));
});
