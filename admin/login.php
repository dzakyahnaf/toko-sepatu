<?php
// admin/login.php
session_start();
require_once '../config/db.php';

// Jika admin sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$errorMsg = '';

// Proses Form Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(htmlspecialchars($_POST['username']));
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            // Pengecekan username dan pencocokan hash password (bcrypt)
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $errorMsg = 'Username atau Password salah!';
            }
        } catch (PDOException $e) {
            $errorMsg = 'Kesalahan database: ' . $e->getMessage();
        }
    } else {
        $errorMsg = 'Semua kolom wajib diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?php echo STORE_NAME; ?></title>
    <!-- Gunakan css utama untuk reset dan admin.css untuk login box -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-title">Admin <span>Panel</span></div>
            <p class="login-subtitle">Silakan login untuk mengelola toko sepatu Anda.</p>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger">
                    <?php echo $errorMsg; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required placeholder="Masukkan username">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan password">
                </div>

                <button type="submit" class="order-btn-primary" style="width: 100%;">Masuk Ke Dashboard</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="../index.php" style="font-size: 0.85rem; color: var(--text-secondary); text-decoration: underline;">Kembali ke Toko</a>
            </div>
        </div>
    </div>

</body>
</html>
