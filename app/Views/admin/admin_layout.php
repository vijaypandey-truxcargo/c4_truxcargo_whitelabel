<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($page_title ?? 'Admin Panel') ?></title>
    <link rel="icon" href="<?= esc(base_url('assets/images/favicon.png'), 'attr') ?>">
    <?= link_tag('backend/css/bootstrap.min.css') ?>
    <?= link_tag('backend/css/style.css') ?>
    <?= link_tag('backend/css/lines.css') ?>
    <?= link_tag('backend/css/font-awesome.css') ?>
    <?= link_tag('backend/css/custom.css') ?>
    <script src="<?= esc(base_url('backend/js/jquery.min.js'), 'attr') ?>"></script>
    <script src="<?= esc(base_url('backend/js/bootstrap.min.js'), 'attr') ?>"></script>
    <script src="<?= esc(base_url('backend/js/metisMenu.min.js'), 'attr') ?>"></script>
    <script src="<?= esc(base_url('backend/js/custom.js'), 'attr') ?>"></script>
    <style>
        .ci4-admin-topbar { min-height: 62px; display: flex; align-items: center; gap: 31px; padding: 0 10px; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .ci4-admin-brand { flex: 0 0 210px; }
        .ci4-admin-brand img { display: block; width: 190px; height: 56px; }
        .ci4-admin-account { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .header-summary-search { display: flex; align-items: center; gap: 10px; flex: 1 1 50%; max-width: 50%; margin: 0; }
        .header-summary-search .form-control { flex: 1; min-width: 0; }
        .ci4-admin-account .dropdown-toggle { display: flex; align-items: center; gap: 4px; color: #333; white-space: nowrap; }
        .ci4-admin-account .avatar-image { height: 40px; }
        .ci4-admin-account .account-dots { height: 21px; margin-left: 8px; }
        #wrapper.ci4-admin-shell { position: relative; display: block; width: 100%; min-height: calc(100vh - 62px); margin-top: 0; }
        .ci4-admin-sidebar { position: absolute; z-index: 1; top: 0; left: 0; width: 250px; margin: 0; padding: 0; background: linear-gradient(180deg, #d66a6a 0%, #b63b3b 100%); }
        .ci4-admin-sidebar .sidebar-nav { padding: 0; }
        .ci4-admin-sidebar .nav > li > a { margin-bottom: 0; border-radius: 0; color: #e8edf5; }
        .ci4-admin-sidebar .nav > li > a:hover, .ci4-admin-sidebar .nav > li > a:focus { background: #34445d; color: #fff; }
        #wrapper.ci4-admin-shell > .ci4-admin-sidebar .nav > li > a { color: #e8edf5; }
        .ci4-admin-sidebar ul.nav ul.nav { display: none; padding-left: 10px; }
        .ci4-admin-sidebar ul.nav li.active > ul.nav { display: block; }
        .ci4-admin-content { min-width: 0; margin-left: 250px; padding: 14px 22px 30px; }
        .master-page .bs-example4 { min-height: 0; }
        .master-page .bs-example4 .table { margin-bottom: 0; }
        .master-page .master-pagination { margin-top: 16px; }
        .master-page .master-entry-count { color: #333; font-size: 14px; }
        .master-page .master-pagination .pagination { display: flex; flex-wrap: wrap; gap: 2px; margin: 24px 0 0; }
        .master-page .master-pagination .pagination > li > a,
        .master-page .master-pagination .pagination > li > span { float: none; display: block; border: 0; border-radius: 0; margin: 0; padding: 7px 14px; font-size: 12px; color: #fff; background: #7939cc; }
        .master-page .master-pagination .pagination > li.active > span { background: #000; }
        .master-page .master-pagination .pagination > li > a:hover,
        .master-page .master-pagination .pagination > li > a:focus { background: #5f24ad; color: #fff; }
        .ci4-admin-mobile-menu { display: none; }
        @media (max-width: 900px) {
            .ci4-admin-topbar { flex-wrap: wrap; gap: 8px; padding-bottom: 8px; }
            .header-summary-search { order: 3; flex-basis: 100%; max-width: none; }
            #wrapper.ci4-admin-shell { display: block; }
            .ci4-admin-content { margin-left: 0; }
            .ci4-admin-sidebar { position: fixed; z-index: 999; top: 62px; left: 0; width: 250px; max-height: calc(100vh - 62px); overflow-y: auto; transform: translateX(-100%); transition: transform .2s ease; box-shadow: 8px 0 24px #17233730; }
            .ci4-admin-sidebar.is-open { transform: translateX(0); }
            .ci4-admin-mobile-menu { display: inline-block; }
        }
        @media (max-width: 640px) { .ci4-admin-topbar { padding: 4px 12px; } .ci4-admin-brand { flex-basis: 125px; } .ci4-admin-brand img { width: 125px; height: auto; } .ci4-admin-content { padding: 10px; } }
    </style>
</head>
<body>
<?= view('admin/dashboard_loader', ['initially_visible' => ($page_title ?? '') === 'Dashboard']) ?>
<header class="ci4-admin-topbar">
    <a class="ci4-admin-brand" href="<?= esc(site_url('admin/dashboard'), 'attr') ?>">
        <?php if (! empty($wconfig->logo)): ?>
            <img src="<?= esc(base_url('uploads/profile/' . $wconfig->logo), 'attr') ?>" alt="PAFEX">
        <?php else: ?>
            <strong>PAFEX Admin</strong>
        <?php endif; ?>
    </a>
    <form class="header-summary-search" action="<?= esc(site_url('admin/dashboard/summary'), 'attr') ?>" method="get">
        <input type="text" class="form-control" name="lrn" placeholder="Search by Tracking No." aria-label="Search by Tracking No." required>
        <button type="submit" class="btn btn-warning">Get Summary</button>
    </form>
    <div class="ci4-admin-account">
        <button class="btn btn-default btn-sm ci4-admin-mobile-menu" type="button" aria-label="Toggle admin menu" aria-expanded="false">Menu</button>
        <div class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                <img class="avatar-image" src="<?= esc(base_url('backend/images/pic2.png'), 'attr') ?>" alt="">
                <?= esc($admin_user->userName ?? 'Admin') ?>
                <img class="account-dots" src="<?= esc(base_url('backend/images/dots.png'), 'attr') ?>" alt="">
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                <li><?= anchor('admin/dashboard/changepassword', '<i class="fa fa-wrench"></i> Change Password') ?></li>
                <li><?= anchor('admin/login/logout', '<i class="fa fa-lock"></i> Logout') ?></li>
            </ul>
        </div>
    </div>
</header>
<div id="wrapper" class="ci4-admin-shell">
<?= view('admin/sidebar', ['permission' => $permission ?? []]) ?>
<main class="ci4-admin-content">
    <?= $content ?? '' ?>
</main>
</div>
<script>
    var menuButton = document.querySelector('.ci4-admin-mobile-menu');
    var adminSidebar = document.querySelector('.ci4-admin-sidebar');
    menuButton.addEventListener('click', function () {
        var isOpen = adminSidebar.classList.toggle('is-open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
    });
    document.querySelectorAll('.dashboard-filter-form, .dashboard-search-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var overlay = document.getElementById('dashboardLoadingOverlay');
            if (overlay) overlay.hidden = false;
        });
    });
</script>
<?= view('admin/screen_time_tracker') ?>
</body>
</html>
