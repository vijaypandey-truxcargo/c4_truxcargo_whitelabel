<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PAFEX Admin</title>
    <link rel="icon" href="<?= esc(base_url('assets/images/favicon.png'), 'attr') ?>">
    <?= link_tag('backend/css/font-awesome.css') ?>
    <?= link_tag('backend/css/admin-login.css') ?>
</head>
<body>
<?= view('admin/dashboard_loader', ['initially_visible' => false]) ?>
<main class="login-page">
    <div class="login-artwork">
        <img src="<?= esc(base_url('backend/images/admin-login-artwork.png'), 'attr') ?>"
             alt="Fast, reliable and secure express courier and cargo solutions">
    </div>
    <section class="login-panel" aria-labelledby="login-heading">
        <?php if ($logo !== ''): ?>
            <img class="login-brand" src="<?= esc(base_url("uploads/profile/{$logo}"), 'attr') ?>"
                 alt="PAFEX Express Courier &amp; Cargo">
        <?php endif; ?>
        <h1 id="login-heading">Welcome Back</h1>
        <p class="login-subtitle">Please log in to access your account</p>

        <?php if ($error): ?>
            <p class="login-message login-error" role="alert"><?= esc($error) ?></p>
        <?php endif; ?>
        <?php if ($warning): ?>
            <p class="login-message" role="alert"><?= esc($warning) ?></p>
        <?php endif; ?>
        <?php if ($expired): ?>
            <p class="login-message" role="alert">Your login form expired. Please enter your credentials again.</p>
        <?php endif; ?>

        <form id="admin-login-form" method="post" action="<?= esc(site_url('admin/login/admin_login'), 'attr') ?>">
            <?= csrf_field() ?>
            <div class="login-field">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input type="text" id="login-username" name="username" placeholder="Username" aria-label="Username"
                       autocomplete="username" value="<?= esc($username, 'attr') ?>" required>
            </div>
            <div class="login-field">
                <i class="fa fa-lock" aria-hidden="true"></i>
                <input type="password" id="login-password" name="password" placeholder="Password" aria-label="Password"
                       autocomplete="current-password" required>
                <button type="button" id="password-toggle" class="password-toggle" aria-label="Show password"
                        aria-controls="login-password" hidden>
                    <i class="fa fa-eye-slash" aria-hidden="true"></i>
                </button>
            </div>
            <label class="remember-username" id="remember-option" hidden>
                <input type="checkbox" id="remember-username"> Remember username
            </label>
            <input type="hidden" name="continue_login" value="<?= $warning ? '1' : '' ?>">
            <button class="login-submit" type="submit">
                <?= $warning ? 'Continue login' : 'Login' ?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
            </button>
        </form>
    </section>
</main>
<script>
    const password = document.getElementById('login-password');
    const passwordToggle = document.getElementById('password-toggle');
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        passwordToggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        passwordToggle.firstElementChild.className = visible ? 'fa fa-eye' : 'fa fa-eye-slash';
    });

    const username = document.getElementById('login-username');
    const remember = document.getElementById('remember-username');
    const storageKey = 'pafex.admin.login.username';
    try {
        const savedUsername = localStorage.getItem(storageKey);
        remember.checked = savedUsername !== null;
        if (!username.value && savedUsername !== null) username.value = savedUsername;
        document.getElementById('remember-option').hidden = false;
        remember.addEventListener('change', () => {
            if (!remember.checked) localStorage.removeItem(storageKey);
        });
        document.getElementById('admin-login-form').addEventListener('submit', () => {
            if (remember.checked) localStorage.setItem(storageKey, username.value.trim());
        });
    } catch {
        // The form still works when browser storage is unavailable.
    }
</script>
</body>
</html>
