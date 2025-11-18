<?php
require 'functions.php';
include 'header.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $vendor = trim($_POST['vendor'] ?? 'Vendor');
  $category = trim($_POST['category'] ?? 'Clothes');
  $condition = trim($_POST['condition'] ?? '');
  $image = trim($_POST['image'] ?? '/assets/images/placeholder.jpg');

  if ($name === '') $errors[] = 'Product name required';
  if ($price <= 0) $errors[] = 'Price must be > 0';

  if (empty($errors)) {
    $products = load_products();
    $new = [
      'id' => uniqid(),
      'name' => $name,
      'price' => $price,
      'vendor' => $vendor,
      'category' => $category,
      'condition' => $condition,
      'image' => $image,
      'description' => $_POST['description'] ?? ''
    ];
    $products[] = $new;
    save_products($products);
    $success = true;
  }
}
?>

<main class="container page">
  <h2>Vendor Dashboard - Add Product</h2>

  <?php if ($success): ?>
    <div class="notice success">Product added.</div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="notice error"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>

  <form method="POST" class="product-form">
    <label>Product Name</label>
    <input name="name" required />
    <label>Price (USD)</label>
    <input name="price" type="number" step="0.01" required />
    <label>Vendor</label>
    <input name="vendor" value="Thrift Haven" />
    <label>Category</label>
    <select name="category">
      <option>Clothes</option>
      <option>Shoes</option>
      <option>Household</option>
    </select>
    <label>Condition</label>
    <select name="condition">
      <option>Used - Like New</option>
      <option>Used - Good</option>
      <option>Used - Fair</option>
      <option>New</option>
    </select>

    <label>Image URL (relative to /assets/images)</label>
    <input name="image" placeholder="/assets/images/vintage-jacket.jpg" />

    <label>Description</label>
    <textarea name="description"></textarea>

    <button class="btn-primary" type="submit">Add New Product</button>
  </form>

  <h3>Your Listings</h3>
  <table class="listings">
    <thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Category</th></tr></thead>
    <tbody>
      <?php foreach (load_products() as $p): ?>
        <tr>
          <td><img src="<?php echo $p['image']; ?>" alt="" style="height:48px"></td>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td>$<?php echo number_format($p['price'],2); ?></td>
          <td><?php echo htmlspecialchars($p['category']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>

<?php include 'footer.php'; ?>
