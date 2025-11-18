<?php
session_start();

// === DATABASE & PRODUCT CLASS ===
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

    public function read($category_ids = [], $page = 1) {
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $query = "SELECT p.*, c.name as category_name, v.name as vendor_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN vendors v ON p.vendor_id = v.id";
        $params = [];

        if (!empty($category_ids)) {
            $placeholders = str_repeat('?,', count($category_ids) - 1) . '?';
            $query .= " WHERE p.category_id IN ($placeholders)";
            $params = $category_ids;
        }

        $query .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count($category_ids = []) {
        $query = "SELECT COUNT(*) FROM products";
        $params = [];
        if (!empty($category_ids)) {
            $placeholders = str_repeat('?,', count($category_ids) - 1) . '?';
            $query .= " WHERE category_id IN ($placeholders)";
            $params = $category_ids;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
}

$db = (new Database())->getConnection();
$product = new Product($db);

// Clothing categories: Tops (1), Dresses (2), Outerwear (3), Activewear (4)
$clothing_categories = [1, 2, 3, 4];

$page = max(1, (int)($_GET['page'] ?? 1));
$products = $product->read($clothing_categories, $page);
$total = $product->count($clothing_categories);
$total_pages = ceil($total / 12);

// Cart success message
$cart_message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothes & Fashion - G-Haul</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #fdfafb; font-family: 'Inter', sans-serif; }
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem 1rem; }
        .page-header { text-align: center; padding: 4rem 0 3rem; background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%); color: white; border-radius: 0 0 30px 30px; }
        .page-header h1 { font-size: 4rem; font-weight: 800; margin: 0; text-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        .page-header p { font-size: 1.4rem; opacity: 0.95; margin-top: 1rem; }

        .products-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); 
            gap: 2.5rem; 
            margin: 4rem 0; 
        }
        .product-card { 
            background: white; 
            border-radius: 24px; 
            overflow: hidden; 
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.15); 
            transition: all 0.4s; 
            position: relative;
        }
        .product-card:hover { 
            transform: translateY(-15px); 
            box-shadow: 0 25px 50px rgba(236, 72, 153, 0.25); 
        }
        .product-card img { 
            width: 100%; 
            height: 320px; 
            object-fit: cover; 
            transition: transform 0.4s;
        }
        .product-card:hover img { transform: scale(1.05); }
        .product-info { padding: 1.8rem; text-align: center; }
        .product-name { font-size: 1.35rem; font-weight: 700; color: #1f2937; margin: 0.5rem 0; }
        .product-price { font-size: 2rem; color: #ec4899; font-weight: 800; margin: 0.8rem 0; }
        .product-vendor { color: #f43f5e; font-weight: 600; font-size: 0.95rem; }
        .condition-badge { 
            display: inline-block; 
            background: #fce7f3; 
            color: #be185d; 
            padding: 0.4rem 1rem; 
            border-radius: 50px; 
            font-size: 0.85rem; 
            margin: 0.8rem 0; 
            font-weight: 600;
        }
        .add-to-cart-btn { 
            width: 100%; 
            background: linear-gradient(135deg, #ec4899, #f43f5e); 
            color: white; 
            border: none; 
            padding: 1.1rem; 
            font-size: 1.1rem; 
            font-weight: 700; 
            border-radius: 16px; 
            cursor: pointer; 
            transition: all 0.3s;
        }
        .add-to-cart-btn:hover { 
            background: linear-gradient(135deg, #be185d, #e11d48); 
            transform: translateY(-3px);
        }

        .pagination { text-align: center; margin: 4rem 0; }
        .pagination a { 
            padding: 0.9rem 1.6rem; 
            margin: 0 0.5rem; 
            background: white; 
            border: 2px solid #ec4899; 
            border-radius: 50px; 
            text-decoration: none; 
            color: #ec4899; 
            font-weight: 700; 
            transition: all 0.3s;
        }
        .pagination a:hover, .pagination a.active { 
            background: #ec4899; 
            color: white; 
            transform: translateY(-3px);
        }

        .success-msg { 
            background: #d1fae5; 
            color: #065f46; 
            padding: 1.2rem; 
            margin: 2rem auto; 
            max-width: 800px; 
            border-radius: 16px; 
            text-align: center; 
            font-weight: 700; 
            border: 2px solid #a7f3d0;
        }

        @media (max-width: 768px) {
            .page-header h1 { font-size: 2.8rem; }
            .products-grid { grid-template-columns: 1fr 1fr; gap: 1.5rem; }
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
        <h1>Fashion Finds</h1>
        <p>Pre-loved clothes with soul — dresses, tops, jackets & more</p>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <p style="text-align:center; font-size:1.8rem; color:#666; padding:6rem;">
            No clothing items available right now. Check back soon!
        </p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['image_url'] ?? 'https://placehold.co/400x500/ec4899/ffffff?text=Clothing') ?>" 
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