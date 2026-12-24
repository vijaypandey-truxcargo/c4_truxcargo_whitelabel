<style>
#dashboardLoadingOverlay{position:fixed;inset:0;z-index:100000;background:rgba(247,249,252,.96);display:flex;align-items:center;justify-content:center;padding:24px}
#dashboardLoadingOverlay[hidden]{display:none!important}
.dashboard-loading-card{text-align:center;background:#fff;border:1px solid #e8ebf0;border-radius:18px;padding:30px 40px;box-shadow:0 12px 40px rgba(25,40,65,.1);font-family:Arial,sans-serif;color:#263449}
.dashboard-loading-spinner{width:44px;height:44px;margin:0 auto 18px;border:4px solid #f3dddd;border-top-color:#c73535;border-radius:50%;animation:dashboardLoadingSpin .8s linear infinite}
.dashboard-loading-card strong{display:block;font-size:17px;margin-bottom:8px}
.dashboard-loading-card p{margin:0;color:#667085;font-size:13px}
@keyframes dashboardLoadingSpin{to{transform:rotate(360deg)}}
@media(prefers-reduced-motion:reduce){.dashboard-loading-spinner{animation:none;border-top-color:#c73535}}
</style>
<div id="dashboardLoadingOverlay" role="status" aria-live="polite" <?= !empty($initially_visible) ? '' : 'hidden'; ?>>
    <div class="dashboard-loading-card">
        <div class="dashboard-loading-spinner" aria-hidden="true"></div>
        <strong>Loading dashboard</strong>
        <p>Please wait while we prepare your dashboard.</p>
    </div>
</div>
<script>
(function () {
    var overlay = document.getElementById('dashboardLoadingOverlay');
    var fallback;
    function hideLoader() {
        overlay.hidden = true;
        document.body.removeAttribute('aria-busy');
        clearTimeout(fallback);
    }
    function showLoader() {
        overlay.hidden = false;
        document.body.setAttribute('aria-busy', 'true');
        clearTimeout(fallback);
        fallback = setTimeout(hideLoader, 30000);
    }
    if (!overlay.hidden) showLoader();
    window.addEventListener('load', function () { setTimeout(hideLoader, 400); });
    window.addEventListener('pageshow', function (event) { if (event.persisted) hideLoader(); });
    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;
        var form = event.target;
        if (form.matches('.dashboard-filter-form') || /\/admin\/login\/admin_login\/?$/.test(form.action)) {
            showLoader();
        }
    });
    document.addEventListener('click', function (event) {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        var link = event.target.closest('a[href]');
        if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
        var destination = new URL(link.href, window.location.href);
        var dashboard = new URL(<?= json_encode(site_url('admin/dashboard')); ?>, window.location.href);
        function normalizedPath(path) {
            return path.replace(/\/index\.php(?=\/)/i, '').replace(/\/+$/, '').toLowerCase();
        }
        var path = normalizedPath(destination.pathname);
        var dashboardPath = normalizedPath(dashboard.pathname);
        if (destination.origin === dashboard.origin && (path === dashboardPath || path === dashboardPath + '/index')) {
            showLoader();
        }
    });
})();
</script>
<noscript><style>#dashboardLoadingOverlay{display:none!important}</style></noscript>
