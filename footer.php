<!-- JavaScript Files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="js/datatables-simple-demo.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const timeoutMeta = document.querySelector('meta[name="idle-timeout"]');
        const idleTimeoutSeconds = timeoutMeta ? parseInt(timeoutMeta.getAttribute('content'), 10) : 180;
        let idleTimer = null;

        function startIdleTimer() {
            if (!idleTimeoutSeconds || Number.isNaN(idleTimeoutSeconds)) {
                return;
            }

            clearTimeout(idleTimer);
            idleTimer = window.setTimeout(function () {
                window.location.href = 'logout.php?reason=timeout';
            }, idleTimeoutSeconds * 1000);
        }

        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (eventName) {
            document.addEventListener(eventName, startIdleTimer, { passive: true });
        });
        startIdleTimer();

        const backButton = document.getElementById("pageBackButton");
        if (backButton) {
            backButton.addEventListener("click", function () {
                const fallbackUrl = backButton.getAttribute("data-default-url") || "show_dashboard_details.php";
                let canGoBack = false;
                try { canGoBack = !!document.referrer && new URL(document.referrer).origin === window.location.origin; } catch (error) { canGoBack = false; }
                if (window.history.length > 1 && canGoBack) { window.history.back(); return; }
                window.location.href = fallbackUrl;
            });
        }
    });
</script>
</body>
</html>
