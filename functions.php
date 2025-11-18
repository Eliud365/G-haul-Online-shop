<?php
// functions.php
define('PRODUCTS_FILE', __DIR__ . '/data/products.json');

function load_products() {
  if (!file_exists(PRODUCTS_FILE)) {
    file_put_contents(PRODUCTS_FILE, json_encode([]));
  }
  $json = file_get_contents(PRODUCTS_FILE);
  $arr = json_decode($json, true);
  return is_array($arr) ? $arr : [];
}

function save_products($products) {
  file_put_contents(PRODUCTS_FILE, json_encode(array_values($products), JSON_PRETTY_PRINT));
}

function find_product($id) {
  $products = load_products();
  foreach ($products as $p) {
    if ($p['id'] == $id) return $p;
  }
  return null;
}
