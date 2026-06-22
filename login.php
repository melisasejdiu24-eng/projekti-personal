<?php
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username ose fjalëkalim i gabuar!";
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Hyr</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-black border-warning">
                    <div class="card-body p-4">
                        <h3 class="text-warning text-center">Hyr në Llogari</h3>
                        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') echo "<div class='alert alert-success'>U regjistruat me sukses! Hyni tani.</div>"; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control bg-dark text-light" required>
                            </div>
                            <div class="mb-3">
                                <label>Fjalëkalimi</label>
                                <input type="password" name="password" class="form-control bg-dark text-light" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Hyr</button>
                        </form>
                        <p class="mt-3 text-center">Nuk ke llogari? <a href="register.php" class="text-warning">Regjistrohu</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>