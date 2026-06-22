<?php
require 'db.php';

// Mbrojtja: Vetëm Admini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$msg = '';
$error = '';

// FSHIRJE USHQIMI (DELETE)
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$delete_id]);
    header("Location: admin_menu.php?msg=deleted");
    exit;
}

// MODIFIKIM USHQIMI (UPDATE)
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_item'])) {
        // UPDATE
        $id = $_POST['item_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        $category = trim($_POST['category']);
        
        if (!empty($name) && !empty($price)) {
            $stmt = $pdo->prepare("UPDATE menu_items SET name = ?, description = ?, price = ?, category = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $category, $id]);
            header("Location: admin_menu.php?msg=updated");
            exit;
        }
    } elseif (isset($_POST['add_item'])) {
        // CREATE
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        $category = trim($_POST['category']);
        
        if (!empty($name) && !empty($price)) {
            $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $category]);
            header("Location: admin_menu.php?msg=added");
            exit;
        } else {
            $error = "Emri dhe Çmimi janë të detyrueshme!";
        }
    }
}

// Leximi i të gjitha ushqimeve (READ)
$items = $pdo->query("SELECT * FROM menu_items ORDER BY category, name")->fetchAll();

// Mesazhet
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') $msg = "Ushqimi u shtua me sukses!";
    if ($_GET['msg'] == 'updated') $msg = "Ushqimi u modifikua me sukses!";
    if ($_GET['msg'] == 'deleted') $msg = "Ushqimi u fshi me sukses!";
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Menaxhimi i Menusë</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <nav class="navbar navbar-dark bg-black">
        <div class="container">
            <span class="navbar-brand text-warning">🍽️ Menaxhimi i Menusë</span>
            <div>
                <a href="admin.php" class="btn btn-outline-warning btn-sm me-2">← Kthehu te Userat</a>
                <a href="index.php" class="btn btn-outline-light btn-sm">Faqja Kryesore</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h3 class="text-warning mb-4">CRUD - Menuja e Restorantit</h3>
        
        <?php if ($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <!-- FORMULARI PËR TË SHTUAR USHQIM TË RI (CREATE) -->
        <div class="card bg-black border-warning mb-4">
            <div class="card-body">
                <h5 class="text-warning">➕ Shto Ushqim të Ri</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Emri</label>
                        <input type="text" name="name" class="form-control bg-dark text-light" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Përshkrimi</label>
                        <input type="text" name="description" class="form-control bg-dark text-light">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Çmimi (€)</label>
                        <input type="number" step="0.01" name="price" class="form-control bg-dark text-light" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategoria</label>
                        <select name="category" class="form-control bg-dark text-light">
                            <option value="Pica">Pica</option>
                            <option value="Pasta">Pasta</option>
                            <option value="Sallata">Sallata</option>
                            <option value="Mish">Mish</option>
                            <option value="Peshk">Peshk</option>
                            <option value="Ëmbëlsira">Ëmbëlsira</option>
                            <option value="Pije">Pije</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" name="add_item" class="btn btn-success w-100">+ Shto</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL PËR MODIFIKIM (UPDATE) -->
        <?php if (isset($edit_item)): ?>
        <div class="card bg-secondary border-warning mb-4">
            <div class="card-body">
                <h5 class="text-warning">✏️ Modifiko Ushqimin</h5>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="item_id" value="<?= $edit_item['id'] ?>">
                    <div class="col-md-3">
                        <label class="form-label">Emri</label>
                        <input type="text" name="name" class="form-control bg-dark text-light" value="<?= htmlspecialchars($edit_item['name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Përshkrimi</label>
                        <input type="text" name="description" class="form-control bg-dark text-light" value="<?= htmlspecialchars($edit_item['description']) ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Çmimi (€)</label>
                        <input type="number" step="0.01" name="price" class="form-control bg-dark text-light" value="<?= $edit_item['price'] ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategoria</label>
                        <input type="text" name="category" class="form-control bg-dark text-light" value="<?= htmlspecialchars($edit_item['category']) ?>">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" name="update_item" class="btn btn-primary w-100">💾 Ruaj</button>
                    </div>
                </form>
                <a href="admin_menu.php" class="btn btn-outline-light btn-sm mt-2">Anulo Modifikimin</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- TABELA E USHQIMEVE (READ & DELETE) -->
        <div class="card bg-black border-warning">
            <div class="card-body">
                <h5 class="text-warning mb-3">📋 Lista e Ushqimeve (<?= count($items) ?> gjithsej)</h5>
                <table class="table table-dark table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Emri</th>
                            <th>Përshkrimi</th>
                            <th>Çmimi</th>
                            <th>Kategoria</th>
                            <th>Aksione</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="6" class="text-center text-muted">Nuk ka ushqime në menu. Shto një tani!</td></tr>
                        <?php else: ?>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= $item['id'] ?></td>
                                <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                                <td><?= htmlspecialchars($item['description']) ?></td>
                                <td class="text-warning fw-bold"><?= $item['price'] ?> €</td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($item['category']) ?></span></td>
                                <td>
                                    <a href="?edit_id=<?= $item['id'] ?>" class="btn btn-primary btn-sm">✏️ Modifiko</a>
                                    <a href="?delete_id=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Je i sigurt që dëshiron ta fshish <?= htmlspecialchars($item['name']) ?>?')">🗑️ Fshi</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>