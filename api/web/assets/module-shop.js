// Shop (eCommerce) module — Alpine.js component. Talks to /api/shop*.
document.addEventListener('alpine:init', () => {
    Alpine.data('shopPage', () => ({
        products: window.__PRODUCTS__ || [],
        cartLines: (window.__CART__ && window.__LINES__) ? window.__LINES__ : [],
        partners: window.__PARTNERS__ || [],
        partnerUuid: '',
        message: '',
        async add(p) {
            const r = await fetch('/api/shop/cart-add', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({product_uuid: p.uuid, qty: 1})});
            if (r.ok) { const j = await r.json(); this.cartLines = j.lines; }
        },
        async checkout() {
            if (!this.partnerUuid) { this.message = '請選擇客戶'; return; }
            const r = await fetch('/api/shop/checkout', {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({partner_uuid: this.partnerUuid})});
            if (r.status === 201) { const o = await r.json(); alert('訂單已建立：' + o.name); this.cartLines = []; }
            else { this.message = '結帳失敗 (' + r.status + ')'; }
        }
    }));
});
