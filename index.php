<?php
require_once 'config.php';

// If remember cookie exists, prefills username (not password)
$remember = '';
if (!empty($_COOKIE['demo_remember'])) {
    $remember = htmlspecialchars($_COOKIE['demo_remember'], ENT_QUOTES, 'UTF-8');
}

// get error code if redirected
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>SocialHub — Login (Educational Demo)</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="page">
        <section class="visual">
            <div class="collage" aria-hidden="true">
                <div class="card c1"></div>
                <div class="card c2"></div>
                <div class="card c3"></div>
            </div>
            <div class="tagline">
                <h3>Share moments. Learn to stay safe.</h3>
                <p class="muted">Educational demo — do not enter real account credentials.</p>
            </div>
        </section>

        <aside class="auth">
            <div class="auth-card">
                <div class="brand">SocialHub<span class="dot">•</span></div>
                <?php if ($error === '1'): ?>
                    <div class="alert">Incorrect username or password</div>
                <?php endif; ?>

                <form id="loginForm" action="process.php" method="post" autocomplete="off">
                    <label class="vis">Username</label>
                    <input id="username" name="username" type="text" placeholder="Username" value="<?php echo $remember; ?>" required>

                    <label class="vis">Password</label>
                    <div class="pw-row">
                        <input id="password" name="password" type="password" placeholder="Password" required>
                        <button type="button" id="showPass" aria-label="Show password">Show</button>
                    </div>

                    <div class="row small">
                        <label><input id="remember" name="remember" type="checkbox"> Remember me</label>
                        <a class="right" href="forgot.php">Forgot password?</a>
                    </div>

                    <button id="submitBtn" class="primary" type="submit">Log In</button>

                    <div class="or">— or —</div>

                    <div class="alt">
                        <button type="button" class="link" id="demoUsersBtn">Use demo accounts</button>
                        <span class="muted"> · Educational use only</span>
                    </div>
                </form>

                <p class="ethical">Demo only • Non-branded UI • Do not use real credentials</p>
            </div>
        </aside>
    </div>

    <script src="app.js"></script>
</body>

</html>