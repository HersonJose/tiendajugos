<?php
session_start();
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}
require_once '../includes/config.php';

$conn = getConnection();

// Obtener datos para el panel
$users_result   = mysqli_query($conn, "SELECT id, username, email, role, created_at FROM users ORDER BY id");
$products_result= mysqli_query($conn, "SELECT id, name, price, category, stock FROM products ORDER BY id");
$reviews_result = mysqli_query($conn, "SELECT r.id, r.user_email, r.comment, p.name as product FROM reviews r JOIN products p ON r.product_id=p.id ORDER BY r.id DESC");

$users    = []; while($r=mysqli_fetch_assoc($users_result)) $users[] = $r;
$products = []; while($r=mysqli_fetch_assoc($products_result)) $products[] = $r;
$reviews  = []; while($r=mysqli_fetch_assoc($reviews_result)) $reviews[] = $r;

// Actualizar precio (vulnerable)
$update_msg = '';
if (isset($_POST['update_price'])) {
    $pid   = intval($_POST['product_id']);
    $price = floatval($_POST['new_price']);
    if (mysqli_query($conn, "UPDATE products SET price=$price WHERE id=$pid")) {
        $update_msg = "✅ Precio actualizado correctamente";
    } else {
        $update_msg = "❌ Error: " . mysqli_error($conn);
    }
    header("Location: panel.php?msg=" . urlencode($update_msg));
    exit;
}

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin | FreshSip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a href="../index.php" class="logo">
            <span class="logo-icon">🥤</span>
            <span class="logo-text">FreshSip Admin</span>
        </a>
        <div class="nav-links">
            <a href="../index.php">← Tienda</a>
            <a href="../sqli_demo.php" class="nav-demo">⚠️ SQLi Demo</a>
            <a href="logout.php" style="background:rgba(255,107,107,0.12);border:1px solid rgba(255,107,107,0.3);color:#ff6b6b;padding:6px 14px;border-radius:8px;font-size:0.88rem;">🚪 Salir</a>
        </div>
    </div>
</nav>

<div class="admin-page">
    <div class="admin-header">
        <h1>Panel de Administración</h1>
        <p>Vista completa de la base de datos juice_store</p>
    </div>

    <?php if ($msg): ?>
    <div class="admin-msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-num"><?= count($users) ?></div>
            <div class="stat-label">Usuarios</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🥤</div>
            <div class="stat-num"><?= count($products) ?></div>
            <div class="stat-label">Productos</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-num"><?= count($reviews) ?></div>
            <div class="stat-label">Reseñas</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💳</div>
            <div class="stat-num">3</div>
            <div class="stat-label">Tarjetas</div>
        </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
        <button class="tab active" onclick="showTab('users', this)">👥 Usuarios</button>
        <button class="tab" onclick="showTab('products', this)">🥤 Productos</button>
        <button class="tab" onclick="showTab('reviews', this)">⭐ Reseñas</button>
    </div>

    <!-- TABLA USUARIOS -->
    <div id="tab-users" class="tab-content active">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Username</th><th>Email</th><th>Password</th><th>Rol</th><th>Creado</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge-pass">[oculto en prod]</span></td>
                        <td><span class="role-badge <?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                        <td><?= $u['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABLA PRODUCTOS -->
    <div id="tab-products" class="tab-content">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Stock</th><th>Editar Precio</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                        <td class="price-cell">$<?= number_format($p['price'], 2) ?></td>
                        <td><span class="cat-badge"><?= htmlspecialchars($p['category']) ?></span></td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                            <form method="POST" class="price-form">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="number" name="new_price" value="<?= $p['price'] ?>" step="0.01" min="0" class="price-input">
                                <button type="submit" name="update_price" class="save-btn">Guardar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABLA REVIEWS -->
    <div id="tab-reviews" class="tab-content">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Producto</th><th>Email</th><th>Comentario</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['product']) ?></td>
                        <td><?= htmlspecialchars($r['user_email']) ?></td>
                        <td><?= htmlspecialchars($r['comment']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>Panel Admin — FreshSip Store | Javier Gabriel Pinto Chara</p>
        </div>
    </div>
</footer>

<script>
function showTab(name, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}
</script>
</body>
</html>
