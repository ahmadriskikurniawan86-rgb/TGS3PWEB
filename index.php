<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$admin = htmlspecialchars($_SESSION['admin']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &mdash; Modul 6</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <div class="card-header">
            <span class="badge">PWEB &middot; Modul 6</span>
            <h1>Dashboard</h1>
            <p class="card-description">Selamat datang, <strong><?= $admin ?></strong>. Session admin sedang aktif.</p>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="info-key">Username</span>
                <span class="info-val"><?= $admin ?></span>
            </div>
            <div class="info-row">
                <span class="info-key">Status</span>
                <span class="info-val" style="color:#16a34a;font-weight:600;">&#10003; Login</span>
            </div>
            <div class="info-row">
                <span class="info-key">Enkripsi Password</span>
                <span class="info-val">MD5</span>
            </div>
        </div>

        <form method="POST">
            <button type="submit" name="logout" class="btn-outline">Logout &rarr;</button>
        </form>
    </div>
</body>

</html>