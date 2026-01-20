<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $mysqli->prepare(
            "SELECT id, username, password, role 
             FROM users 
             WHERE username = ? 
             LIMIT 1"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            $dbpass = $row['password'];

            // Cek password (hash & plaintext lama)
            if (
                password_verify($password, $dbpass) ||
                $password === $dbpass
            ) {
                $_SESSION['user'] = [
                    'id'       => $row['id'],
                    'username' => $row['username'],
                    'role'     => $row['role']
                ];

                header('Location: dashboard.php');
                exit;
            }
        }
    }

    // kalau sampai sini → login gagal
    $err = 'Login gagal: username atau password salah.';
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perbethub</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="auth-page">
<div class="auth-box">
    <h3>Perbethub - Klinik Hewan</h3>

    <?php if ($err): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($err) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input name="username" placeholder="Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p class="muted">
        Default admin: <code>admin</code> / <code>admin</code>
        (ubah setelah login)
    </p>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
