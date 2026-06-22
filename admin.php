<?php
require 'db.php';

// Mbrojtja: Vetëm Admini mund ta hapë këtë faqe
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ============================================
// FSHIRJE USERI (DELETE)
// ============================================
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    // Parandalon fshirjen e vetvetes ose adminëve të tjerë
    if ($delete_id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->execute([$delete_id]);
    }
    header("Location: admin.php");
    exit;
}

// ============================================
// SHTIM USERI TË RI (CREATE)
// ============================================
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $new_user = trim($_POST['new_username']);
    $new_email = trim($_POST['new_email']);
    $new_pass = $_POST['new_password'];
    $new_role = $_POST['new_role'];
    
    if (!empty($new_user) && !empty($new_pass)) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$new_user, $new_email, $hashed, $new_role]);
            $msg = "Përdoruesi '$new_user' u shtua me sukses!";
        } catch (Exception $e) {
            $error = "Gabim: Username ose Email ekziston tashmë.";
        }
    } else {
        $error = "Username dhe Fjalëkalimi janë të detyrueshme!";
    }
}

// ============================================
// LEXIMI I USERAVE (READ)
// ============================================
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Statistikat për dashboard
$total_users = count($users);
$total_admins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
$total_regular = $total_users - $total_admins;

// Numri i ushqimeve në menu
$menu_count = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paneli Admin - Gourmet Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-dark text-light">
    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-black shadow">
        <div class="container">
            <span class="navbar-brand text-warning fw-bold">⚙️ Paneli i Administratorit</span>
            <div>
                <a href="admin_menu.php" class="btn btn-warning btn-sm me-2">🍽️ Menaxho Menunë</a>
                <a href="index.php" class="btn btn-outline-warning btn-sm me-2">🏠 Faqja Kryesore</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">🚪 Dil</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="text-warning mb-4">Mirëseerdhe, <?= htmlspecialchars($_SESSION['username']) ?> 👋</h2>

        <!-- MESAZHET -->
        <?php if ($msg) echo "<div class='alert alert-success alert-dismissible fade show'><strong>Sukses!</strong> $msg<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger alert-dismissible fade show'><strong>Gabim!</strong> $error<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

        <!-- DASHBOARD ME STATISTIKA -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card bg-black border-warning text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Total Përdorues</h6>
                        <h2 class="text-warning"><?= $total_users ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card bg-black border-primary text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Përdorues të Rregullt</h6>
                        <h2 class="text-primary"><?= $total_regular ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card bg-black border-success text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Ushqime në Menu</h6>
                        <h2 class="text-success"><?= $menu_count ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-warning">

        <h3 class="text-warning mt-4 mb-3">👥 Menaxhimi i Përdoruesve (CRUD)</h3>

        <!-- FORMULARI PËR TË SHTUAR USER (CREATE) -->
        <div class="card bg-black border-warning mb-4 shadow">
            <div class="card-body">
                <h5 class="text-warning">➕ Shto Përdorues të Ri</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="new_username" class="form-control bg-dark text-light" placeholder="p.sh. john_doe" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="new_email" class="form-control bg-dark text-light" placeholder="email@shembull.com">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Fjalëkalimi</label>
                        <input type="password" name="new_password" class="form-control bg-dark text-light" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Roli</label>
                        <select name="new_role" class="form-control bg-dark text-light">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="add_user" class="btn btn-success w-100">+ Shto User</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABELA E PERDORUESVE (READ & DELETE) -->
        <div class="card bg-black border-warning shadow">
            <div class="card-body">
                <h5 class="text-warning mb-3">📋 Lista e Përdoruesve (<?= $total_users ?> gjithsej)</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover align-middle">
                        <thead class="table-warning text-dark">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Roli</th>
                                <th>Data e Regjistrimit</th>
                                <th>Aksione</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge <?= $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                        <?= strtoupper($user['role']) ?>
                                    </span>
                                </td>
                                <td><?= date('d-m-Y H:i', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge bg-secondary">Je ti</span>
                                    <?php elseif ($user['role'] == 'admin'): ?>
                                        <span class="text-muted small">🔒 Admin</span>
                                    <?php else: ?>
                                        <a href="?delete_id=<?= $user['id'] ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Je i sigurt që dëshiron ta fshish përdoruesin <?= htmlspecialchars($user['username']) ?>?')">
                                            🗑️ Fshi
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-4 mt-5 border-top border-secondary">
        <small>© 2026 Gourmet Restaurant - Paneli i Administratorit</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>