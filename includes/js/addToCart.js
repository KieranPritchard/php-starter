// Checks if the page is loaded
document.addEventListener("DOMContentLoaded", () => {
    // Targets the cart badge so we can update item count
    const cartBadge = document.getElementById("cart-badge");

    // Listens for clicks across the document using event delegation
    document.addEventListener("click", async (event) => {
        // Finds the closest add-to-cart button that was clicked
        const btn = event.target.closest("[data-add-to-cart]");
        if (!btn) return;

        // Reads product ID and defaults quantity to 1 if omitted
        const productId = parseInt(btn.dataset.productId, 10);
        const quantity = parseInt(btn.dataset.quantity, 10) || 1;

        // Guard against invalid product IDs
        if (!productId) return;

        // Prevents duplicate clicks while the request is in flight
        btn.disabled = true;

        try {
            // Resolves relative to the current page URL (update to match where cart_api.php sits)
            const response = await fetch("./includes/php/cart_api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    action: "add",
                    product_id: productId,
                    quantity: quantity
                })
            });

            // Reads body as text first so non-JSON 404/500 HTML doesn't cause an opaque parse error
            const rawText = await response.text();
            let data;

            try {
                // Parses JSON payload
                data = JSON.parse(rawText);
            } catch {
                // Surfaces HTTP status and response preview when PHP returns HTML/text
                throw new Error(`Invalid JSON (${response.status}): ${rawText.slice(0, 120)}`);
            }

            // Surfaces backend error messages when success is false or HTTP status failed
            if (!response.ok || !data.success) {
                throw new Error(data.message || `Cart request failed (${response.status})`);
            }

            // Updates badge count when request succeeds
            if (cartBadge && typeof data.totalItems !== "undefined") {
                cartBadge.textContent = data.totalItems;
            }
        } catch (err) {
            // Logs network, status, or JSON parsing errors
            console.error(err);
        } finally {
            // Re-enables the button regardless of outcome
            btn.disabled = false;
        }
    });
});
