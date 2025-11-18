<?php
session_start();

// === DATABASE CONNECTION (same as your other files) ===
class Database {
    private $db_path = __DIR__ . '/ghaul';
    public $conn;

    public function getConnection() {
        $this->conn = new PDO("sqlite:" . $this->db_path);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $this->conn;
    }
}

$db = (new Database())->getConnection();

// === SECURITY: Validate product exists ===
if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
    header("Location: products.php");
    exit();
}

$product_id = (int)$_POST['product_id'];

// Fetch product details
$stmt = $db->prepare("SELECT id, name, price, image_url FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit();
}

// === ADD TO CART (session-based) ===
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If item already in cart, increase quantity
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

// If not found, add new item
if (!$found) {
    $_SESSION['cart'][] = [
        'id'       => $product['id'],
        'name'     => $product['name'],
        'price'    => $product['price'],
        'image_url'=> $product['image_url'],
        'quantity' => 1
    ];
}

// === SUCCESS: Redirect back with message ===
$_SESSION['cart_message'] = "Added '{$product['name']}' to cart!";
header("Location: products.php");
exit();
?>