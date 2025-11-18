<?php
require 'functions.php';
include 'header.php';

$cart = $_SESSION['cart'] ?? [];
$products = load_products();

$items = [];
$total = 0.0;
foreach ($cart as $id => $qty) {
  $prod = find_product($id);
  if ($prod) {
    $prod['qty'] = $qty;
    $prod['line_total'] = $qty * $prod['price'];
    $items[] = $prod;
    $total += $prod['line_total'];
  }
}
?>
<main class="container page">
  <h2>Checkout</h2>

  <div class="checkout-grid">
    <div class="checkout-left">
      <h3>Shipping Details</h3>
      <form method="POST" action="/checkout.php">
        <label>Name</label>
        <input name="name" required />
        <label>Phone</label>
        <input name="phone" required />
        <label>Address</label>
        <textarea name="address" required></textarea>

        <button class="btn-primary" type="submit" name="place_order">Place Order</button>
      </form>
    </div>

    <aside class="checkout-right">
      <h3>Order Summary</h3>
      <?php foreach ($items as $it): ?>
        <div class="order-line">
          <div class="thumb"><img src="<?php echo $it['image']; ?>" /></div>
          <div class="info">
            <div class="name"><?php echo $it['name']; ?></div>
            <div class="small"><?php echo $it['qty']; ?> × $<?php echo number_format($it['price'],2); ?></div>
          </div>
          <div class="price">$<?php echo number_format($it['line_total'],2); ?></div>
        </div>
      <?php endforeach; ?>

      <div class="order-total">
        <strong>Total</strong>
        <strong>$<?php echo number_format($total,2); ?></strong>
      </div>
    </aside>
  </div>
</main>

<?php
// handle placing order (demo only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
  // in real app: validate, save order to DB, process payment
  $_SESSION['cart'] = [];
  echo "<script>alert('Order placed — this is a demo.'); location.href='/browse.php';</script>";
}
include 'footer.php';
?>
