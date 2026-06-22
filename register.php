<?php
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($email) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$username, $email, $hashed_password]);
            header("Location: login.php?msg=success");
            exit;
        } catch (PDOException $e) {
            $error = "Ky email ose username ekziston tashmë!";
        }
    } else {
        $error = "Plotëso të gjitha fushat!";
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Regjistrohu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-black border-warning">
                    <div class="card-body p-4">
                        <h3 class="text-warning text-center">Krijo Llogari</h3>
                        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control bg-dark text-light" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control bg-dark text-light" required>
                            </div>
                            <div class="mb-3">
                                <label>Fjalëkalimi</label>
                                <input type="password" name="password" class="form-control bg-dark text-light" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Regjistrohu</button>
                        </form>
                        <p class="mt-3 text-center">Ke llogari? <a href="login.php" class="text-warning">Hyr këtu</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>