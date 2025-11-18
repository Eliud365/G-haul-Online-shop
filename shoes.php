<?php
session_start();

// === DATABASE & PRODUCT CLASS (same as your other pages) ===
class Database {
    private $db_path = __DIR__ . '/ghaul';
    public $conn;
    public function getConnection() {
        $this->conn = new PDO("sqlite:" . $this->db_path);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $this->conn;
    }
}

class Product {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function read($category_id = null, $page = 1) {
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $query = "SELECT p.*, c.name as category_name, v.name as vendor_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN vendors v ON p.vendor_id = v.id";
        $params = [];
        if ($category_id) {
            $query .= " WHERE p.category_id = ?";
            $params[] = $category_id;
        }
        $query .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count($category_id = null) {
        $query = "SELECT COUNT(*) FROM products";
        $params = [];
        if ($category_id) {
            $query .= " WHERE category_id = ?";
            $params[] = $category_id;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
}

$db = (new Database())->getConnection();
$product = new Product($db);

// Shoes = Footwear = category_id 5 (based on your sample data)
$shoes_category_id = 5;

$page = max(1, (int)($_GET['page'] ?? 1));
$products = $product->read($shoes_category_id, $page);
$total = $product->count($shoes_category_id);
$total_pages = ceil($total / 12);

// Show cart message if exists
$cart_message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoes & Footwear - G-Haul</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #f8fafc; }
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem 1rem; }
        .page-header { text-align: center; margin: 3rem 0; }
        .page-header h1 { font-size: 3.5rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem; }
        .page-header p { font-size: 1.3rem; color: #6b7280; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem; margin: 3rem 0; }
        .product-card { background: white; border-radius: 18px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s; }
        .product-card:hover { transform: translateY(-12px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .product-card img { width: 100%; height: 280px; object-fit: cover; }
        .product-info { padding: 1.8rem; text-align: center; }
        .product-name { font-size: 1.4rem; font-weight: 700; margin: 0.5rem 0; color: #111; }
        .product-price { font-size: 1.8rem; color: #059669; font-weight: 800; margin: 0.5rem 0; }
        .product-vendor { color: #8b5cf6; font-weight: 600; font-size: 0.95rem; }
        .condition-badge { display: inline-block; padding: 0.4rem 1rem; background: #e0e7ff; color: #3730a3; border-radius: 50px; font-size: 0.85rem; margin: 0.8rem 0; }
        .add-to-cart-btn { 
            width: 100%; background: #3730a3; color: white; border: none; padding: 1rem; 
            font-size: 1.1rem; font-weight: 600; border-radius: 12px; cursor: pointer; 
            transition: 0.3s; margin-top: 0.5rem;
        }
        .add-to-cart-btn:hover { background: #31289a; }
        .pagination { text-align: center; margin: 4rem 0; }
        .pagination a { 
            padding: 0.8rem 1.4rem; margin: 0 0.5rem; background: white; 
            border: 1px solid #ddd; border-radius: 10px; text-decoration: none; 
            color: #374151; font-weight: 600; box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .pagination a.active, .pagination a:hover { background: #3730a3; color: white; border-color: #3730a3; }
        .success-msg { 
            background: #d4edda; color: #155724; padding: 1.2rem; margin: 2rem auto; 
            max-width: 800px; border-radius: 12px; text-align: center; font-weight: 600; 
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <!-- Success Message -->
    <?php if ($cart_message): ?>
        <div class="success-msg">
            <?php echo htmlspecialchars($cart_message); ?>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="page-header">
        <h1>Shoes & Footwear</h1>
        <p>Step into style with pre-loved kicks — sustainable and stunning</p>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <p style="text-align:center; font-size:1.6rem; color:#666; padding:5rem;">No shoes available right now. Check back soon!</p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['image_url'] ?? 'https://placehold.co/400x280/8b5cf6/ffffff?text=Shoes') ?>" 
                         alt="<?= htmlspecialchars($p['name']) ?>">
                    <div class="product-info">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                        <div class="product-vendor">by <?= htmlspecialchars($p['vendor_name'] ?? 'Unknown Vendor') ?></div>
                        <div class="condition-badge">
                            <?= ['new'=>'Like New','excellent'=>'Excellent','good'=>'Good','fair'=>'Fair'][$p['condition']] ?? ucfirst($p['condition']) ?>
                        </div>
                        <form action="cart_add.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="add-to-cart-btn">
                                Add to Cart
                            </button>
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
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>