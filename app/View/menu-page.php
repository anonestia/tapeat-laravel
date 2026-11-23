<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TapEat - Smart Campus Canteen Pre-Order System</title>
    <link rel="stylesheet" href="src/css/style.css">
</head>
<body>

    <header>
        <div class="brand-container">
            <div class="brand-logo">TE</div>
            <div class="brand-name">
                <h1>TapEat</h1>
                <span>Smart Campus Canteen</span>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="src/html/keranjang.html" id="cart-link">Keranjang (0)</a></li>
                <li><a href="src/html/status.html">Pesanan Saya</a></li>
                <li><a href="src/html/profile.html">Profil Saya</a></li>
                <li><a href="src/html/login.html" class="btn-auth-nav">Masuk / Portal</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <section class="hero-banner">
            <div class="hero-content">
                <h2>Pre-Order Makanan Kantin Tanpa Antre</h2>
                <p>Katalog Menu Kantin - Arsitektur Model-View-Controller (MVC)</p>
            </div>
        </section>

        <!-- Search & Filter Form -->
        <section class="search-section">
            <form method="GET" action="index.php" style="display:flex; width:100%; gap:16px; flex-wrap:wrap;">
                <div class="search-input-wrap">
                    <input type="text" name="search" placeholder="Cari Nasi Goreng, Mie Ayam..." value="<?= htmlspecialchars($search); ?>">
                </div>
                <div class="filter-select-wrap">
                    <select name="category" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <option value="makanan-berat" <?= ($category === 'makanan-berat') ? 'selected' : ''; ?>>Makanan Berat</option>
                        <option value="minuman" <?= ($category === 'minuman') ? 'selected' : ''; ?>>Minuman</option>
                    </select>
                </div>
                <button type="submit" style="padding: 10px 20px; background: #dc2626; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Cari</button>
            </form>
        </section>

        <!-- Menu Item Cards Display -->
        <section>
            <div class="catalog-header">
                <h3>Datalog Menu Kantin (MVC Data Driven)</h3>
            </div>
            
            <div class="menu-grid">
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as$item): ?>
                        <article class="food-card">
                            <div class="food-image">
                                <img src="<?= $item->img; ?>" alt="<?= $item->title; ?>">
                                <span class="food-badge"><?= strtoupper(str_replace('-', ' ', $item->category)); ?></span>
                            </div>
                            <div class="food-details">
                                <h4><?= $item->title; ?></h4>
                                <div class="stand-name"><?= $item->stand; ?></div>
                                <div class="food-pricing">
                                    <span class="price"><?= $item->getFormattedPrice(); ?></span>
                                    <?= $item->getStockBadge(); ?>
                                </div>
                            </div>
                            <div class="food-actions">
                                <a href="src/html/detailMakanan.html?menu=<?= $item->key; ?>" class="btn-detail">Detail</a>
                                <?php if ($item->isAvailable &&$item->stock > 0): ?>
                                    <button type="button" class="btn-cart" onclick="addToCart('<?= $item->key; ?>')">+ Keranjang</button>
                                <?php else: ?>
                                    <button type="button" class="btn-cart" style="background:#cbd5e1; cursor:not-allowed;" disabled>Habis</button>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align:center; padding:40px; background:#ffffff; border-radius:12px; border:1px dashed #cbd5e1;">
                        <p style="color:#64748b;">🍽️ Tidak ada menu item (makanan/minuman) yang sesuai.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <div id="toast-notification">✓ Menu berhasil ditambahkan ke keranjang!</div>
    <footer><p>&copy; 2026 TapEat Systems. Refactored to MVC Architecture.</p></footer>

    <script>
        function updateCartBadge() {
            let cart = JSON.parse(localStorage.getItem('tapest_cart')) || [];
            let totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
            const cartLink = document.getElementById('cart-link');
            if (cartLink) cartLink.textContent = `Keranjang (${totalItems})`;
        }
        
        function addToCart(key) {
            let cart = JSON.parse(localStorage.getItem('tapest_cart')) || [];
            let existing = cart.find(i => i.key === key);
            if (existing) { existing.qty += 1; }
            else { cart.push({ key: key, qty: 1 }); }
            localStorage.setItem('tapest_cart', JSON.stringify(cart));
            updateCartBadge();
            
            const toast = document.getElementById('toast-notification');
            if (toast) {
                toast.className = "show";
                setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 2200);
            }
        }
        document.addEventListener("DOMContentLoaded", updateCartBadge);
    </script>
</body>
</html>