<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'db_klinik_hewan');

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['username'];
            header("Location: dashboard_admin.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
        }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin | Klinik Hewan</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    margin: 0;
    height: 100vh;
    background: 
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url("assets/img/bg-klinik-hewan.jpg") no-repeat center center;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card login */
.login-box {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 35px 30px;
    width: 350px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.5);
    color: #fff;
}

/* Judul */
.login-box h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #ffd6e7;
}

.login-box p {
    text-align: center;
    font-size: 14px;
    margin-bottom: 25px;
    color: #eee;
}

/* Input */
.login-box input[type="text"],
.login-box input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 15px;
    border: none;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

/* Button */
.login-box input[type="submit"] {
    width: 100%;
    padding: 12px;
    background: linear-gradient(to right, #ff7eb3, #ff4d6d);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-box input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

/* Error */
.error {
    background: rgba(255,0,0,0.15);
    color: #ffdede;
    padding: 8px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 15px;
    font-size: 14px;
}

/* Footer kecil */
.footer-text {
    margin-top: 20px;
    text-align: center;
    font-size: 12px;
    color: #ddd;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Admin Klinik Hewan</h2>
    <p>Silakan login untuk mengelola data klinik</p>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username admin" required>
        <input type="password" name="password" placeholder="Password admin" required>
        <input type="submit" value="Login">
    </form>

    <div class="footer-text">
        © <?= date('Y') ?> Klinik Hewan
    </div>
</div>

</body>
</html>
