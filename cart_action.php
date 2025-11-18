<?php
session_start();
require 'functions.php';

$action = $_POST['action'] ?? null;
$id = $_POST['id'] ?? null;

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($action === 'add' && $id) {
  // add once, increase qty if exists
  if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] += 1;
  } else {
    $_SESSION['cart'][$id] = 1;
  }
}

if ($action === 'remove' && $id) {
  unset($_SESSION['cart'][$id]);
}

if ($action === 'update' && isset($_POST['qty'])) {
  $qty = max(0, (int)$_POST['qty']);
  if ($qty === 0) {
    unset($_SESSION['cart'][$id]);
  } else {
    $_SESSION['cart'][$id] = $qty;
  }
}

// redirect back
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/browse.php'));
exit;
