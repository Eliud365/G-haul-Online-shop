<?php
// browse.php - FULLY WORKING WITH AUTO DATABASE CREATION
session_start();

// === DATABASE CLASS - AUTO CREATES EVERYTHING IF MISSING ===
class Database {
    private $db_path = __DIR__ . '/ghaul';  // Creates file in same folder
    public $conn;

    public function getConnection() {
        // Try to connect (will succeed even if file is empty)
        $this->conn = new PDO("sqlite:" . $this->db_path);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->conn->exec("PRAGMA foreign_keys = ON");

        // Check if tables exist - if not, create them + sample data
        $check = $this->conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products'");
        if ($check->fetch() === false) {
            $this->createTablesAndData();
        }
        return $this->conn;
    }

    private function createTablesAndData() {
        // Create tables
        $this->conn->exec("CREATE TABLE categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL
        )");

        $this->conn->exec("CREATE TABLE vendors (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT
        )");

        $this->conn->exec("CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            price REAL NOT NULL,
            image_url TEXT,
            category_id INTEGER,
            vendor_id INTEGER,
            condition TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        // Insert sample categories
        $cats = ['Tops','Dresses','Outerwear','Activewear','Footwear','Accessories','Bags','Jewelry','Home Decor','Kitchenware'];
        $stmt = $this->conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        foreach ($cats as $i => $c) {
            $stmt->execute([$c, strtolower(str_replace(' ', '-', $c))]);
        }

        // Insert sample vendors
        $vendors = [
            'Vintage Finch Co.', 'Ecofincoach Used Goods', 'Second Chance Shykes',
            'Thrift Hook', 'Redefined Treasures', 'The Ugoogle Shop'
        ];
        $stmt = $this->conn->prepare("INSERT INTO vendors (name, description) VALUES (?, ?)");
        foreach ($vendors as $v) {
            $stmt->execute([$v, 'Quality second-hand items']);
        }

        // Insert sample products
        $products = [
            ['Vintage Distressed Jacket', 'Beautiful denim jacket', 35.00, 'https://placehold.co/400x400/A5B4FC/3730A3?text=Jacket', 3, 1, 'good'],
            ['Bohemian Maxi Dress', 'Eco-friendly dress', 28.50, 'https://placehold.co/400x400/D1D5DB/1F2937?text=Dress', 2, 2, 'good'],
            ['Leather Tote Bag', 'Genuine leather', 49.99, 'https://placehold.co/400x400/E5E7EB/4B5563?text=Bag', 7, 3, 'good'],
            ['Retro Sneakers', 'Vintage style', 22.00, 'https://placehold.co/400x400/F3F4F6/6B7280?text=Sneakers', 5, 4, 'fair'],
            ['Wool Throw Blanket', 'Hand-knitted', 40.00, 'https://placehold.co/400x400/A5B4FC/3730A3?text=Blanket', 9, 5, 'new'],
            ['Ceramic Plate', 'Antique style', 18.75, 'https://placehold.co/400x400/D1D5DB/1F2937?text=Plate', 10, 6, 'good'],
            ['Knit Sweater', 'Oversized comfort', 29.00, 'https://placehold.co/400x400/E5E7EB/4B5563?text=Sweater', 1, 1, 'excellent'],
            ['Leather Jacket', 'Distressed look', 38.00, 'https://placehold.co/400x400/F3F4F6/6B7280?text=Leather', 3, 2, 'fair'],
        ];
        $stmt = $this->conn->prepare("INSERT INTO products (name, description, price, image_url, category_id, vendor_id, condition) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($products as $p) $stmt->execute($p);
    }
}

// === PRODUCT CLASS ===
class Product {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function read($page = 1, $category = null) {
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $query = "SELECT p.*, c.name as cat_name, v.name as vendor_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN vendors v ON p.vendor_id = v.id";
        if ($category) $query .= " WHERE p.category_id = ?";
        $query .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        if ($category) $stmt->execute([$category, $limit, $offset]);
        else $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count() {
        return $this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    public function getCategories() {
        return $this->conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }
}

// === START APP ===
$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$page = max(1, (int)($_GET['page'] ?? 1));
$category = $_GET['category'] ?? null;

$products = $product->read($page, $category);
$total = $product->count();
$total_pages = ceil($total / 12);
$categories = $product->getCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Products - G-Haul</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem 1rem; }
        .page-title { font-size: 2.5rem; text-align: center; margin: 2rem 0; color: #1f2937; }
        .filters { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem; justify-content: center; }
        .filters a { padding: 0.75rem 1.5rem; background: #f3f4f6; border-radius: 50px; text-decoration: none; color: #374151; font-weight: 500; }
        .filters a.active, .filters a:hover { background: #3730a3; color: white; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; margin: 3rem 0; }
        .product-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); transition: all 0.3s; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .product-card img { width: 100%; height: 250px; object-fit: cover; }
        .product-info { padding: 1.5rem; }
        .product-name { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.5rem; color: #111; }
        .product-price { font-size: 1.6rem; color: #059669; font-weight: 800; margin: 0.5rem 0; }
        .product-vendor { color: #6b7280; font-size: 0.95rem; }
        .condition-badge { display: inline-block; padding: 0.25rem 0.75rem; background: #dbeafe; color: #3730a3; border-radius: 50px; font-size: 0.8rem; margin-top: 0.5rem; }
        .add-to-cart { width: 100%; background: #3730a3; color: white; border: none; padding: 1rem; font-size: 1.1rem; cursor: pointer; border-radius: 8px; margin-top: 1rem; }
        .add-to-cart:hover { background: #31289a; }
        .pagination { text-align: center; margin: 3rem 0; }
        .pagination a { padding: 0.75rem 1.25rem; margin: 0 0.5rem; background: #f3f4f6; border-radius: 8px; text-decoration: none; color: #374151; }
        .pagination a.active { background: #3730a3; color: white; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h1 class="page-title">Browse All Products</h1>

    <!-- Category Filters -->
    <div class="filters">
        <a href="browse.php" class="<?= !$category ? 'active' : '' ?>">All Items</a>
        <?php foreach ($categories as $cat): ?>
            <a href="browse.php?category=<?= $cat['id'] ?>" class="<?= $category == $cat['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <p style="text-align:center; font-size:1.5rem; color:#666; padding:4rem;">No products found.</p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['image_url'] ?? 'https://placehold.co/400x400?text=No+Image') ?>" 
                         alt="<?= htmlspecialchars($p['name']) ?>">
                    <div class="product-info">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                        <div class="product-vendor">by <?= htmlspecialchars($p['vendor_name'] ?? 'Unknown') ?></div>
                        <div class="condition-badge">
                            <?= ['new'=>'Like New','excellent'=>'Excellent','good'=>'Good','fair'=>'Fair'][$p['condition']] ?? ucfirst($p['condition']) ?>
                        </div>
                        <form action="cart_add.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="add-to-cart">Add to Cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>&category=<?= $category ?? '' ?>" class="<?= $i == $page ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>