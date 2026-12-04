// Checks if the page has loaded
document.addEventListener("DOMContentLoaded", () => {
    // Accesses the DOM elements needed to update the cart view and summary
    const cartBadge = document.getElementById("cart-badge");
    const subtotalEl = document.getElementById("cart-subtotal");
    const shippingEl = document.getElementById("cart-shipping");
    const totalEl = document.getElementById("cart-total");
    const cartContent = document.getElementById("cart-content");
    const emptyCartState = document.getElementById("empty-cart-state");

    // Sends a JSON request to the cart API and guards against non-JSON responses
    async function sendCartRequest(payload) {
        // Update this URL to match where cart_api.php sits relative to cart.php
        const response = await fetch("./includes/php/cart_api.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });

        const rawText = await response.text();
        let data;

        try {
            data = JSON.parse(rawText);
        } catch {
            throw new Error(`Invalid JSON (${response.status}): ${rawText.slice(0, 120)}`);
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || `Cart update failed (${response.status})`);
        }

        return data;
    }

    // Parses numeric strings that may contain thousands commas
    function parseMoney(value) {
        return parseFloat(String(value ?? 0).replace(/,/g, "")) || 0;
    }

    // Applies updated totals, line values, and empty-state visibility to the DOM
    function applySummary(data, rowEl) {
        if (cartBadge && typeof data.totalItems !== "undefined") {
            cartBadge.textContent = data.totalItems;
        }
        if (subtotalEl && typeof data.subtotal !== "undefined") {
            subtotalEl.textContent = `£${data.subtotal}`;
        }
        if (shippingEl && typeof data.shipping !== "undefined") {
            shippingEl.textContent = parseMoney(data.shipping) === 0 ? "Free" : `£${data.shipping}`;
        }
        if (totalEl && typeof data.total !== "undefined") {
            totalEl.textContent = `£${data.total}`;
        }

        if (rowEl) {
            if (Number(data.quantity) <= 0) {
                rowEl.remove();
            } else {
                const qtyInput = rowEl.querySelector(".qty-input");
                const lineTotalEl = rowEl.querySelector(".line-total");
                if (qtyInput) qtyInput.value = data.quantity;
                if (lineTotalEl && typeof data.lineTotal !== "undefined") {
                    lineTotalEl.textContent = `£${data.lineTotal}`;
                }
            }
        }

        if (Number(data.totalItems) === 0) {
            cartContent?.classList.add("d-none");
            emptyCartState?.classList.remove("d-none");
        }
    }

    // Handles + / - quantity buttons and item removal
    document.addEventListener("click", async (event) => {
        const rowEl = event.target.closest(".cart-item-row");
        if (!rowEl) return;

        const productId = parseInt(rowEl.dataset.productId, 10);
        if (!productId) return;

        const qtyInput = rowEl.querySelector(".qty-input");

        const stepBtn = event.target.closest(".qty-btn");
        if (stepBtn && qtyInput) {
            const delta = parseInt(stepBtn.dataset.delta, 10) || 0;
            const currentQty = parseInt(qtyInput.value, 10) || 1;
            const nextQty = Math.max(0, currentQty + delta);

            try {
                const data = await sendCartRequest({
                    action: "update",
                    product_id: productId,
                    quantity: nextQty
                });
                applySummary(data, rowEl);
            } catch (err) {
                console.error(err);
            }
            return;
        }

        if (event.target.closest(".remove-item-btn")) {
            try {
                const data = await sendCartRequest({
                    action: "remove",
                    product_id: productId
                });
                applySummary(data, rowEl);
            } catch (err) {
                console.error(err);
            }
        }
    });

    // Handles direct edits in the numeric quantity input
    document.addEventListener("change", async (event) => {
        const qtyInput = event.target.closest(".qty-input");
        if (!qtyInput) return;

        const rowEl = qtyInput.closest(".cart-item-row");
        if (!rowEl) return;

        const productId = parseInt(rowEl.dataset.productId, 10);
        if (!productId) return;

        const nextQty = Math.max(0, parseInt(qtyInput.value, 10) || 0);

        try {
            const data = await sendCartRequest({
                action: "update",
                product_id: productId,
                quantity: nextQty
            });
            applySummary(data, rowEl);
        } catch (err) {
            console.error(err);
        }
    });
});
