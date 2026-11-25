<?php
    // Optional: read & clear a one-time flash message from $_SESSION['toast']
    $flashToast = $_SESSION['toast'] ?? null;
    unset($_SESSION['toast']);
?>

<!-- Bootstrap Toast Container (bottom-right) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="echoToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="echoToastBody"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    (function () {
        const toastEl = document.getElementById('echoToast');
        const toastBody = document.getElementById('echoToastBody');
        const toastInstance = toastEl ? new bootstrap.Toast(toastEl, { delay: 3500 }) : null;

        /**
         * Shows the Bootstrap toast with any text message.
         * @param {string} message - Message to display
         * @param {string} variant - Bootstrap bg color: 'dark', 'success', 'danger', 'warning', 'primary'
         */
        window.showEchoToast = function (message, variant = 'dark') {
            if (!toastInstance || !toastEl || !toastBody) return;

            toastEl.className = `toast align-items-center text-bg-${variant} border-0`;
            toastBody.textContent = String(message ?? '');
            toastInstance.show();
        };

        // If PHP echoed a flash toast into the page on load, trigger it automatically
        <?php if (!empty($flashToast['message'])): ?>
            document.addEventListener('DOMContentLoaded', () => {
                window.showEchoToast(
                    <?= json_encode($flashToast['message']) ?>,
                    <?= json_encode($flashToast['variant'] ?? 'dark') ?>
                );
            });
        <?php endif; ?>
    })();
</script>


<!-- Example of use
    <?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // ... your PHP validation / database logic ...

        // Set the toast message before redirecting
        $_SESSION['toast'] = array(
            'message' => 'Your password has been updated!',
            'variant' => 'success' // 'success', 'danger', 'warning', 'dark'
        );

        header('Location: login.php');
        exit;
    }
    ?>
-->