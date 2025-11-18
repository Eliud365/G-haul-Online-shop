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

// Household categories: Home Decor (9), Kitchenware (10)
$household_categories = [9, 10];

$page = max(1, (int)($_GET['page'] ?? 1));
$products = $product->read($household_categories, $page);
$total = $product->count($household_categories);
$total_pages = ceil($total / 12);

// Cart message
$cart_message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home & Kitchen - G-Haul</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #f9fafb; font-family: 'Inter', sans-serif; }
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem 1rem; }

        .page-header {
            text-align: center;
            padding: 5rem 0 4rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 0 0 40px 40px;
            margin-bottom: 3rem;
        }
        .page-header h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin: 0;
            text-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        .page-header p {
            font-size: 1.5rem;
            opacity: 0.95;
            margin-top: 1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 3rem;
            margin: 4rem 0;
        }
        .product-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.15);
            transition: all 0.5s;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-20px);
            box-shadow: 0 35px 70px rgba(16, 185, 129, 0.25);
        }
        .product-card img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .product-card:hover img {
            transform: scale(1.08);
        }
        .product-info {
            padding: 2rem;
            text-align: center;
        }
        .product-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0.8rem 0;
        }
        .product-price {
            font-size: 2.2rem;
            color: #10b981;
            font-weight: 900;
            margin: 1rem 0;
        }
        .product-vendor {
            color: #059669;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        .condition-badge {
            display: inline-block;
            background: #d1fae5;
            color: #065f46;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            margin: 1rem 0;
        }
        .add-to-cart-btn {
            width: 100%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            padding: 1.3rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.4s;
            margin-top: 1rem;
        }
        .add-to-cart-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(5, 150, 105, 0.4);
        }

        .pagination {
            text-align: center;
            margin: 5rem 0;
        }
        .pagination a {
            padding: 1rem 2rem;
            margin: 0 0.8rem;
            background: white;
            border: 3px solid #10b981;
            border-radius: 50px;
            text-decoration: none;
            color: #10b981;
            font-weight: 800;
            font-size: 1.1rem;
            transition: all 0.4s;
        }
        .pagination a:hover,
        .pagination a.active {
            background: #10b981;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
        }

        .success-msg {
            background: #d1fae5;
            color: #065f46;
            padding: 1.5rem;
            margin: 2rem auto;
            max-width: 900px;
            border-radius: 20px;
            text-align: center;
            font-weight: 700;
            font-size: 1.2rem;
            border: 3px solid #a7f3d0;
        }

        @mediamax-width: 768px) {
            .page-header h1 { font-size: 3rem; }
            .page-header p { font-size: 1.2rem; }
            .products-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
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
        <h1>Home Treasures</h1>
        <p>Curated pre-loved home decor, kitchenware, vases, lamps & more — give them a second story in your home</p>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <p style="text-align:center; font-size:2rem; color:#666; padding:8rem; background:white; border-radius:30px; box-shadow:0 10px 30px rgba(0,0,0,0.1);">
            No home items available right now. New treasures arriving daily!
        </p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['image_url'] ?? 'https://placehold.co/500x500/10b981/ffffff?text=Home+Decor') ?>"
                         alt="<?= htmlspecialchars($p['name']) ?>">
                    <div class="product-info">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                        <div class="product-vendor">by <?= htmlspecialchars($p['vendor_name'] ?? 'Curated Seller') ?></div>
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