<?php
require_once 'includes/config.php';

$conn = getConnection();

// BUSQUEDA VULNERABLE A SQL INJECTION (intencional para practica)
$search = isset($_GET['q']) ? $_GET['q'] : '';
$category = isset($_GET['cat']) ? $_GET['cat'] : '';
$message = '';
$search_results = [];

if ($search !== '') {
    // ⚠️ VULNERABLE: NO usa prepared statements
    $query = "SELECT * FROM products WHERE name LIKE '%" . $search . "%' OR description LIKE '%" . $search . "%'";
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_results[] = $row;
        }
    } else {
        $message = "Error SQL: " . mysqli_error($conn);
    }
    $products_to_show = $search_results;
} else {
    $cat_filter = ($category !== '') ? "WHERE category = '" . $category . "'" : "";
    $result = mysqli_query($conn, "SELECT * FROM products $cat_filter ORDER BY id");
    $products_to_show = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products_to_show[] = $row;
        }
    }
}

// Obtener categorias
$cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM products");
$categories = [];
while ($row = mysqli_fetch_assoc($cat_result)) {
    $categories[] = $row['category'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🥤 FreshSip Store - Jugos Naturales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-inner">
        <a href="index.php" class="logo">
            <span class="logo-icon">🥤</span>
            <span class="logo-text">FreshSip</span>
        </a>
        <div class="nav-links">
            <a href="index.php">Tienda</a>
            <a href="sqli_demo.php" class="nav-demo">⚠️ SQL Injection Demo</a>
            <a href="admin/panel.php" class="nav-admin">Panel Admin</a>
        </div>
        <form class="nav-search" method="GET" action="index.php">
            <input type="text" name="q" placeholder="Buscar jugos..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">🔍</button>
        </form>
    </div>
</nav>

<!-- HERO -->
<?php if ($search === '' && $category === ''): ?>
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-badge">🌿 100% Natural</div>
        <h1 class="hero-title">Jugos <em>Frescos</em><br>Para Tu Vida</h1>
        <p class="hero-sub">La mejor selección de jugos naturales, smoothies y bebidas orgánicas</p>
        <a href="#products" class="hero-btn">Ver Productos</a>
    </div>
    <div class="hero-visual">
        <div class="hero-circle"></div>
        <div class="floating-items">
            <span class="fi fi-1">🍎</span>
            <span class="fi fi-2">🍋</span>
            <span class="fi fi-3">🥕</span>
            <span class="fi fi-4">🍊</span>
            <span class="fi fi-5">🍌</span>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CATEGORIAS -->
<section class="categories-bar">
    <div class="container">
        <a href="index.php" class="cat-pill <?= $category==='' && $search==='' ? 'active':'' ?>">✨ Todos</a>
        <?php foreach($categories as $cat): ?>
        <a href="?cat=<?= urlencode($cat) ?>" class="cat-pill <?= $category===$cat ? 'active':'' ?>">
            <?= $cat === 'juices' ? '🥤' : ($cat === 'smoothies' ? '🥛' : '🌱') ?>
            <?= ucfirst($cat) ?>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- MENSAJE DE ERROR SQL (para ver inyecciones) -->
<?php if ($message): ?>
<div class="sql-error-box">
    <strong>⚠️ Error de Base de Datos (visible para demo):</strong><br>
    <code><?= $message ?></code>
</div>
<?php endif; ?>

<!-- BUSQUEDA INFO -->
<?php if ($search !== ''): ?>
<div class="search-info container">
    <span>Resultados para: <strong>"<?= htmlspecialchars($search) ?>"</strong> — <?= count($products_to_show) ?> encontrados</span>
    <a href="index.php" class="clear-search">✕ Limpiar</a>
</div>
<?php endif; ?>

<!-- PRODUCTOS -->
<section class="products-section" id="products">
    <div class="container">
        <?php if ($search === '' && $category === ''): ?>
        <div class="section-header">
            <h2>Todos los Productos</h2>
            <p>Frescos, naturales y deliciosos</p>
        </div>
        <?php endif; ?>

        <div class="products-grid">
            <?php if (empty($products_to_show)): ?>
            <div class="no-results">
                <div class="no-results-icon">🔍</div>
                <p>No se encontraron productos</p>
            </div>
            <?php else: ?>
            <?php foreach ($products_to_show as $product): ?>
            <div class="product-card" onclick="openModal(<?= $product['id'] ?>, '<?= addslashes($product['name']) ?>', '<?= $product['price'] ?>', '<?= addslashes($product['description']) ?>', '<?= $product['image_url'] ?>', '<?= $product['category'] ?>')">
                <div class="card-badge"><?= $product['category'] === 'juices' ? '🥤' : ($product['category'] === 'smoothies' ? '🥛' : '🌱') ?></div>
                <div class="card-img-wrap">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2553/2553691.png'">
                </div>
                <div class="card-body">
                    <span class="card-category"><?= htmlspecialchars($product['category']) ?></span>
                    <h3 class="card-name"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($product['description'], 0, 70)) ?>...</p>
                    <div class="card-footer">
                        <span class="card-price">$<?= number_format($product['price'], 2) ?></span>
                        <button class="card-btn">Ver más</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- MODAL DE PRODUCTO -->
<div class="modal-overlay" id="modal" onclick="closeModal(event)">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <div class="modal-inner">
            <div class="modal-img-col">
                <img id="modal-img" src="" alt="">
                <div class="modal-price-tag">$<span id="modal-price"></span></div>
            </div>
            <div class="modal-info-col">
                <span class="modal-cat" id="modal-cat"></span>
                <h2 id="modal-name"></h2>
                <p id="modal-desc"></p>

                <!-- REVIEWS -->
                <div class="reviews-section">
                    <h4>Reseñas</h4>
                    <div id="reviews-list">Cargando...</div>
                </div>

                <!-- AGREGAR RESENA (vulnerable) -->
                <div class="add-review">
                    <h4>Dejar una reseña</h4>
                    <input type="hidden" id="review-product-id">
                    <input type="text" id="review-email" placeholder="Tu email" class="form-input">
                    <textarea id="review-comment" placeholder="Tu comentario..." class="form-textarea"></textarea>
                    <button onclick="submitReview()" class="review-btn">Enviar Reseña</button>
                    <div id="review-msg"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo">🥤 FreshSip Store</div>
                <p>Practica de SQL Injection<br>Entorno controlado de desarrollo</p>
            </div>
            <div>
                <h4>Navegacion</h4>
                <a href="index.php">Tienda</a>
                <a href="sqli_demo.php">Demo SQLi</a>
                <a href="admin/panel.php">Admin Panel</a>
            </div>
            <div>
                <h4>⚠️ Aviso</h4>
                <p style="font-size:0.8rem; opacity:0.7">Este sitio contiene vulnerabilidades intencionales para fines educativos. Solo usar en entorno propio.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 FreshSip Store — Practica SQL Injection | Javier Gabriel Pinto Chara</p>
        </div>
    </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
