<?php
require __DIR__ . '/config.php';

$q = $_GET['q'] ?? '';
$category = $_GET['category'] ?? 'all';

try {
    $products = get_products($pdo, $q);

    // Apply category filter
    if ($category !== 'all') {
        $products = array_filter($products, function($p) use ($category) {
            return in_array($category, $p['categories'] ?? []);
        });
    }
} catch (Exception $e) {
    error_log("Error fetching products: " . $e->getMessage());
    $products = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Street Stylings - Premium T-Shirts</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #ffffff; }
        .header { 
            background: #1e3a8a; 
            position: sticky; 
            top: 0; 
            z-index: 30; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
            padding: 1rem 0; 
        }
        .brand { 
            font-size: 2.25rem; 
            font-weight: 800; 
            color: #ffffff; 
            text-decoration: none; 
            transition: color 0.3s ease; 
        }
        .brand:hover { color: #f43f5e; }
        .search { 
            display: flex; 
            align-items: center; 
            width: 100%; 
            max-width: 500px; 
            background: #ffffff; 
            border-radius: 9999px; 
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); 
        }
        .search input { 
            background: transparent; 
            border: none; 
            padding: 0.75rem 1.5rem; 
            width: 100%; 
            font-size: 1rem; 
            color: #1e3a8a; 
        }
        .search input:focus { outline: none; box-shadow: inset 0 0 0 2px #f43f5e; }
        .search input::placeholder { color: #6b7280; }
        .search button { 
            background: #f43f5e; 
            color: #ffffff; 
            padding: 0.75rem 1.5rem; 
            border-radius: 9999px; 
            border: none; 
            transition: background 0.3s ease; 
        }
        .search button:hover { background: #e11d48; }
        .nav-link { 
            color: #ffffff; 
            font-weight: 600; 
            font-size: 1rem; 
            text-decoration: none; 
            padding: 0.5rem 1.25rem; 
            border-radius: 9999px; 
            background: #374151; 
            transition: background 0.3s ease, transform 0.3s ease; 
            display: flex; 
            align-items: center; 
        }
        .nav-link:hover { background: #f43f5e; transform: translateY(-2px); }
        .filter-btn { 
            background: #1e3a8a; 
            color: #ffffff; 
            font-weight: 600; 
            border-radius: 9999px; 
            padding: 0.75rem 1.5rem; 
            transition: all 0.3s ease; 
        }
        .filter-btn:hover { 
            background: #f43f5e; 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
        }
        .card { 
            background: #ffffff; 
            border-radius: 12px; 
            overflow: hidden; 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
        }
        .card:hover { 
            transform: translateY(-6px); 
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15); 
        }
        .badge { 
            background: #e5e7eb; 
            color: #1e3a8a; 
            font-weight: 600; 
            font-size: 0.75rem; 
            border-radius: 9999px; 
            padding: 0.5rem 1rem; 
            transition: all 0.3s ease; 
        }
        .badge:hover { background: #f43f5e; color: #ffffff; }
        .section-title { 
            font-size: 2rem; 
            font-weight: 800; 
            color: #1e3a8a; 
        }
        .carousel { 
            display: flex; 
            overflow-x: auto; 
            scroll-snap-type: x mandatory; 
            -webkit-overflow-scrolling: touch; 
            scrollbar-width: none; 
            -ms-overflow-style: none; 
            padding-bottom: 1rem; 
        }
        .carousel::-webkit-scrollbar { display: none; }
        .carousel-item { 
            flex: 0 0 auto; 
            scroll-snap-align: start; 
            margin-right: 1.25rem; 
            width: 250px; 
        }
        .view-all-btn { 
            background: #f43f5e; 
            color: #ffffff; 
            font-weight: 600; 
            border-radius: 9999px; 
            padding: 0.75rem 1.5rem; 
            transition: all 0.3s ease; 
        }
        .view-all-btn:hover { 
            background: #e11d48; 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
        }
        .fade-in { animation: fadeIn 0.8s ease-in; }
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        @media (max-width: 640px) {
            .brand { font-size: 1.75rem; }
            .search { max-width: 100%; }
            .nav-link { font-size: 0.9rem; padding: 0.5rem 1rem; }
            .section-title { font-size: 1.75rem; }
            .carousel-item { width: 200px; }
        }
    </style>
</head>
<body class="bg-white">
    <?php include '_header.php'; ?>

    <!-- Category Filters -->
    <section class="container mx-auto px-4 py-8">
        <div class="flex flex-wrap justify-center gap-4 mb-10">
            <button class="filter-btn" onclick="filterCategory('all')">All T-Shirts</button>
            <button class="filter-btn" onclick="filterCategory('men')">Men</button>
            <button class="filter-btn" onclick="filterCategory('women')">Women</button>
            <button class="filter-btn" onclick="filterCategory('kids')">Kids</button>
        </div>
        <?php if ($q): ?>
            <p class="text-center text-lg text-gray-600 mb-8 fade-in">Showing results for <strong>"<?= htmlspecialchars($q) ?>"</strong></p>
        <?php endif; ?>
    </section>

    <!-- Trending Designs Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="section-title fade-in">Trending Designs</h2>
            <a href="category.php?category=trending" class="view-all-btn">View All</a>
        </div>
        <div class="carousel">
            <?php 
            $trending_products = array_filter($products, function($p) { return in_array('trending', $p['categories'] ?? []); });
            if (empty($trending_products)) {
                echo '<p class="text-gray-600">No trending products found.</p>';
            } else {
                foreach (array_slice($trending_products, 0, 8) as $p): ?>
                    <a class="carousel-item card" href="product.php?id=<?= htmlspecialchars($p['id'] ?? '') ?>">
                        <img src="<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name'] ?? 'Product') ?>" class="w-full h-56 object-cover">
                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($p['name'] ?? 'Unnamed Product') ?></h3>
                                <span class="text-fuchsia-600 font-bold"><?= isset($p['price_cents']) ? money_fmt((int)$p['price_cents']) : 'N/A' ?></span>
                            </div>
                            <div class="flex gap-2">
                                <?php foreach (array_slice($p['colors'] ?? [], 0, 3) as $c): ?>
                                    <span class="badge"><?= htmlspecialchars($c) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; 
            } ?>
        </div>
    </section>

    <!-- Male Designs Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="section-title fade-in">Male Designs</h2>
            <a href="category.php?category=men" class="view-all-btn">View All</a>
        </div>
        <div class="carousel">
            <?php 
            $male_products = array_filter($products, function($p) { return in_array('men', $p['categories'] ?? []); });
            if (empty($male_products)) {
                echo '<p class="text-gray-600">No male products found.</p>';
            } else {
                foreach (array_slice($male_products, 0, 8) as $p): ?>
                    <a class="carousel-item card" href="product.php?id=<?= htmlspecialchars($p['id'] ?? '') ?>">
                        <img src="<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name'] ?? 'Product') ?>" class="w-full h-56 object-cover">
                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($p['name'] ?? 'Unnamed Product') ?></h3>
                                <span class="text-fuchsia-600 font-bold"><?= isset($p['price_cents']) ? money_fmt((int)$p['price_cents']) : 'N/A' ?></span>
                            </div>
                            <div class="flex gap-2">
                                <?php foreach (array_slice($p['colors'] ?? [], 0, 3) as $c): ?>
                                    <span class="badge"><?= htmlspecialchars($c) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; 
            } ?>
        </div>
    </section>

    <!-- Female Designs Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="section-title fade-in">Female Designs</h2>
            <a href="category.php?category=women" class="view-all-btn">View All</a>
        </div>
        <div class="carousel">
            <?php 
            $female_products = array_filter($products, function($p) { return in_array('women', $p['categories'] ?? []); });
            if (empty($female_products)) {
                echo '<p class="text-gray-600">No female products found.</p>';
            } else {
                foreach (array_slice($female_products, 0, 8) as $p): ?>
                    <a class="carousel-item card" href="product.php?id=<?= htmlspecialchars($p['id'] ?? '') ?>">
                        <img src="<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name'] ?? 'Product') ?>" class="w-full h-56 object-cover">
                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($p['name'] ?? 'Unnamed Product') ?></h3>
                                <span class="text-fuchsia-600 font-bold"><?= isset($p['price_cents']) ? money_fmt((int)$p['price_cents']) : 'N/A' ?></span>
                            </div>
                            <div class="flex gap-2">
                                <?php foreach (array_slice($p['colors'] ?? [], 0, 3) as $c): ?>
                                    <span class="badge"><?= htmlspecialchars($c) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; 
            } ?>
        </div>
    </section>

    <!-- JavaScript for Category Filtering -->
    <script>
        const searchQuery = <?= json_encode($q ?? '') ?>;
        function filterCategory(category) {
            let url = `index.php?category=${encodeURIComponent(category)}`;
            if (searchQuery) {
                url += `&q=${encodeURIComponent(searchQuery)}`;
            }
            window.location.href = url;
        }
    </script>

    <?php include '_footer.php'; ?>
</body>
</html>