<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign-in</title>
    <?= link_tag('backend/css/bootstrap.min.css') ?>
</head>
<body>
    <main class="container">
        <h1>Signed in</h1>
        <p>The admin dashboard is pending migration to CodeIgniter 4.</p>
        <p><a class="btn btn-default" href="<?= esc(site_url('admin/logout'), 'attr') ?>">Log out</a></p>
    </main>
</body>
</html>
