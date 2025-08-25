<?php
// config.php
declare(strict_types=1);

// Paths
define('DB_PATH', __DIR__ . '/data/db.sqlite');
define('DSN', 'sqlite:' . DB_PATH);

// Ensure data directory exists
$data_dir = __DIR__ . '/data';
if (!is_dir($data_dir) && !mkdir($data_dir, 0777, true)) {
    error_log("Failed to create data directory: " . $data_dir);
    die('Failed to create data directory');
}

// Initialize PDO connection
try {
    $pdo = new PDO(DSN);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    die('DB connection failed: ' . $e->getMessage());
}

// Temporary: Drop products table to reset (remove after seeding)
$pdo->exec("DROP TABLE IF EXISTS products");

// Create tables if they don't exist
$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price_cents INTEGER NOT NULL,
    image TEXT,
    images TEXT,
    sizes TEXT,
    colors TEXT,
    categories TEXT
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT,
    email TEXT,
    phone TEXT,
    address TEXT,
    city TEXT,
    zip TEXT,
    total_cents INTEGER,
    created_at TEXT
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    product_id INTEGER,
    size TEXT,
    color TEXT,
    qty INTEGER,
    unit_price_cents INTEGER
)");

// Seed products table if empty
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$cnt = (int)$stmt->fetchColumn();
if ($cnt === 0) {
    $json_file = __DIR__ . '/data/products.json';
    if (!file_exists($json_file)) {
        error_log("products.json file not found at: " . $json_file);
    } else {
        $json = file_get_contents($json_file);
        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("Error decoding products.json: " . json_last_error_msg());
        } else {
            $ins = $pdo->prepare("INSERT INTO products (name, description, price_cents, image, images, sizes, colors, categories) VALUES (?,?,?,?,?,?,?,?)");
            foreach ($data as $p) {
                $sizes = isset($p['sizes']) ? implode(',', $p['sizes']) : 'S,M,L,XL';
                $colors = isset($p['colors']) ? implode(',', $p['colors']) : 'Black,White,Grey';
                $categories = isset($p['categories']) ? implode(',', $p['categories']) : '';
                $images = isset($p['images']) ? json_encode($p['images']) : json_encode([$p['image'] ?? 'placeholder.jpg']);
                $ins->execute([
                    $p['name'] ?? 'Unnamed Product',
                    $p['description'] ?? '',
                    $p['price_cents'] ?? 0,
                    $p['image'] ?? 'placeholder.jpg',
                    $images,
                    $sizes,
                    $colors,
                    $categories
                ]);
            }
        }
    }
}

// Function to format price in dollars
function money_fmt(int $cents): string {
    return '$' . number_format($cents / 100, 2);
}

// Retrieve products with optional search query
function get_products(PDO $pdo, ?string $q = null): array {
    if ($q) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY id DESC");
        $like = '%' . $q . '%';
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    }
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array_map(function($r) {
        $r['sizes'] = array_filter(array_map('trim', explode(',', $r['sizes'] ?? 'S,M,L,XL')));
        $r['colors'] = array_filter(array_map('trim', explode(',', $r['colors'] ?? 'Black,White,Grey')));
        $r['categories'] = array_filter(array_map('trim', explode(',', $r['categories'] ?? '')));
        $r['images'] = json_decode($r['images'] ?? '[]', true) ?: [$r['image'] ?? 'placeholder.jpg'];
        return $r;
    }, $rows);
}

// Retrieve a single product by ID
function get_product(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) return null;
    $r['sizes'] = array_filter(array_map('trim', explode(',', $r['sizes'] ?? 'S,M,L,XL')));
    $r['colors'] = array_filter(array_map('trim', explode(',', $r['colors'] ?? 'Black,White,Grey')));
    $r['categories'] = array_filter(array_map('trim', explode(',', $r['categories'] ?? '')));
    $r['images'] = json_decode($r['images'] ?? '[]', true) ?: [$r['image'] ?? 'placeholder.jpg'];
    return $r;
}

// Cart management functions
function cart_get(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_add(int $product_id, string $size, string $color, int $qty): void {
    $key = $product_id . '|' . $size . '|' . $color;
    $cart = $_SESSION['cart'] ?? [];
    $cart[$key] = ($cart[$key] ?? 0) + max(1, $qty);
    $_SESSION['cart'] = $cart;
}

function cart_set_qty(int $product_id, string $size, string $color, int $qty): void {
    $key = $product_id . '|' . $size . '|' . $color;
    $cart = $_SESSION['cart'] ?? [];
    if ($qty <= 0) {
        unset($cart[$key]);
    } else {
        $cart[$key] = $qty;
    }
    $_SESSION['cart'] = $cart;
}

function cart_remove(int $product_id, string $size, string $color): void {
    $key = $product_id . '|' . $size . '|' . $color;
    $cart = $_SESSION['cart'] ?? [];
    unset($cart[$key]);
    $_SESSION['cart'] = $cart;
}

function cart_clear(): void {
    unset($_SESSION['cart']);
}

function get_related_products(PDO $pdo, int $pid, int $limit = 3): array {
    $product = get_product($pdo, $pid);
    if (!$product) return [];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id != ? ORDER BY RANDOM() LIMIT ?");
    $stmt->execute([$pid, $limit]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array_map(function($r) {
        $r['sizes'] = array_filter(array_map('trim', explode(',', $r['sizes'] ?? 'S,M,L,XL')));
        $r['colors'] = array_filter(array_map('trim', explode(',', $r['colors'] ?? 'Black,White,Grey')));
        $r['categories'] = array_filter(array_map('trim', explode(',', $r['categories'] ?? '')));
        $r['images'] = json_decode($r['images'] ?? '[]', true) ?: [$r['image'] ?? 'placeholder.jpg'];
        return $r;
    }, $rows);
}
?>