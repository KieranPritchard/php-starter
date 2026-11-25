// Checks if the page has loaded
document.addEventListener("DOMContentLoaded", () => {
    // Accesses the 6 DOM elements that are needed to make the cart work
    const cartBadge = document.getElementById('cart-badge');
    const subtotalEl = document.getElementById('cart-subtotal');
    const shippingEl = document.getElementById('cart-shipping');
    const totalEl = document.getElementById('cart-total');
    const cartContent = document.getElementById('cart-content');
    const emptyCartState = document.getElementById('empty-cart-state');

    // Handler function for the sending a cart request
    async function sendCartRequest(payload) {
        // Awaits a post request
        const response = await fetch('cart-api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        // Stores the data
        const data = await response.json();
        
        // Stores the response
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Cart update failed');
        }

        // Returns the data
        return data;
    }

    // Handler function to apply the cart summary
    function applySummary(data, rowEl) {
        // Checks if the elements needed are available and applies the content to them
        if (cartBadge) cartBadge.textContent = data.totalItems;
        if (subtotalEl) subtotalEl.textContent = `£${data.subtotal}`;
        if (shippingEl) {
            shippingEl.textContent = parseFloat(data.shipping) === 0 ? 'Free' : `£${data.shipping}`;
        }
        if (totalEl) totalEl.textContent = `£${data.total}`;

        if (rowEl) {
            if (data.quantity <= 0) {
                rowEl.remove();
            } else {
                const qtyInput = rowEl.querySelector('.qty-input');
                const lineTotalEl = rowEl.querySelector('.line-total');
                if (qtyInput) qtyInput.value = data.quantity;
                if (lineTotalEl) lineTotalEl.textContent = `£${data.lineTotal}`;
            }
        }

        if (data.totalItems === 0) {
            cartContent?.classList.add('d-none');
            emptyCartState?.classList.remove('d-none');
        }
    }

    document.addEventListener('click', async (event) => {
        const rowEl = event.target.closest('.cart-item-row');
        if (!rowEl) return;

        const productId = parseInt(rowEl.dataset.productId, 10);
        const qtyInput = rowEl.querySelector('.qty-input');

        // + / - quantity buttons
        const stepBtn = event.target.closest('.qty-btn');
        if (stepBtn && qtyInput) {
            const delta = parseInt(stepBtn.dataset.delta, 10);
            const nextQty = Math.max(0, (parseInt(qtyInput.value, 10) || 1) + delta);
            try {
                const data = await sendCartRequest({
                    action: 'update',
                    product_id: productId,
                    quantity: nextQty
                });
                applySummary(data, rowEl);
            } catch (err) {
                console.error(err);
            }
        }

        // Remove button
        if (event.target.closest('.remove-item-btn')) {
            try {
                const data = await sendCartRequest({
                    action: 'remove',
                    product_id: productId
                });
                applySummary(data, rowEl);
            } catch (err) {
                console.error(err);
            }
        }
    });

    // Direct number input changes
    document.addEventListener('change', async (event) => {
        const qtyInput = event.target.closest('.qty-input');
        if (!qtyInput) return;

        const rowEl = qtyInput.closest('.cart-item-row');
        if (!rowEl) return;

        const productId = parseInt(rowEl.dataset.productId, 10);
        const nextQty = Math.max(0, parseInt(qtyInput.value, 10) || 0);

        try {
            const data = await sendCartRequest({
                action: 'update',
                product_id: productId,
                quantity: nextQty
            });
            applySummary(data, rowEl);
        } catch (err) {
            console.error(err);
        }
    });
});