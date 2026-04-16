<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; Modul 6</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <div class="card-header">
            <span class="badge">PWEB &middot; Modul 6</span>
            <h1>Login</h1>
            <p class="card-description">Masukkan username dan password untuk melanjutkan.</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error">
                <span>&#9888;</span>
                Username atau password salah.
            </div>
        <?php endif; ?>

        <form action="checklogin.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-primary">Login &rarr;</button>
        </form>
    </div>
</body>

</html>