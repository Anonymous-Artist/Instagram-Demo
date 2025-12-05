<?php
require_once 'config.php';
session_start();

if (isset($_POST['admin_pass'])) {
    if ($_POST['admin_pass'] === ADMIN_PASS) {
        $_SESSION['demo_admin'] = true;
    } else {
        $bad = true;
    }
}

if (!isset($_SESSION['demo_admin']) || $_SESSION['demo_admin'] !== true) {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="styles.css"></head><body style="display:flex;align-items:center;justify-content:center;height:100vh">';
    echo '<div style="width:360px;padding:20px;background:rgba(0,0,0,0.5);border-radius:10px">';
    if (!empty($bad)) echo '<div class="alert">Incorrect admin password</div>';
    echo '<form method="post"><input type="password" name="admin_pass" placeholder="Admin password" style="width:100%;padding:10px;margin-bottom:10px"><button class="primary" type="submit">Enter</button></form>';
    echo '<p style="margin-top:8px;color:var(--muted)">Use this viewer locally only. Do not expose captured data.</p></div></body></html>';
    exit;
}

// fetch entries
$res = $mysqli->query("SELECT id, username, password_plain, ip, agent, cookie_remember, created_at FROM captured_logins ORDER BY created_at DESC LIMIT 500");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Captured Demo Entries</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body style="padding:20px;background:linear-gradient(180deg,#030612,#071627);color:var(--white)">
    <h2>Captured Demo Entries (Local)</h2>
    <p class="muted">Show up to 500 recent demo entries. Purge after demo: <code>TRUNCATE TABLE captured_logins;</code></p>
    <table style="width:100%;border-collapse:collapse;margin-top:12px">
        <thead>
            <tr style="text-align:left;color:var(--muted)">
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>IP</th>
                <th>Remember</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.03)">
                    <td><?php echo htmlspecialchars($r['id']); ?></td>
                    <td><?php echo htmlspecialchars($r['username']); ?></td>
                    <td><?php echo htmlspecialchars($r['password_plain']); ?></td>
                    <td><?php echo htmlspecialchars($r['ip']); ?></td>
                    <td><?php echo $r['cookie_remember'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="margin-top:12px"><a class="link" href="index.php">Back to demo</a></p>
</body>

</html>