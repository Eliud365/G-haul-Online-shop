<?php

session_start();

// Show success message if exists
$cart_message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']); // clear it after showing

class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $image_url;
    public $category_id;
    public $vendor_id;
    public $condition;
    public $created_at;
    public $category_name;
    public $vendor_name;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all products with filtering
    public function read($filters = []) {
        $query = "SELECT 
                    p.*, 
                    c.name as category_name,
                    v.name as vendor_name
                FROM 
                    " . $this->table_name . " p
                    LEFT JOIN categories c ON p.category_id = c.id
                    LEFT JOIN vendors v ON p.vendor_id = v.id
                WHERE 1=1";

        $params = [];

        // Apply filters
        if (!empty($filters['category'])) {
            $query .= " AND p.category_id IN (" . implode(',', array_fill(0, count($filters['category']), '?')) . ")";
            $params = array_merge($params, $filters['category']);
        }

        if (!empty($filters['price_min'])) {
            $query .= " AND p.price >= ?";
            $params[] = $filters['price_min'];
        }

        if (!empty($filters['price_max'])) {
            $query .= " AND p.price <= ?";
            $params[] = $filters['price_max'];
        }

        if (!empty($filters['condition'])) {
            $query .= " AND p.condition IN (" . implode(',', array_fill(0, count($filters['condition']), '?')) . ")";
            $params = array_merge($params, $filters['condition']);
        }

        // Add sorting
        $sort = $filters['sort'] ?? 'newest';
        switch($sort) {
            case 'price-low':
                $query .= " ORDER BY p.price ASC";
                break;
            case 'price-high':
                $query .= " ORDER BY p.price DESC";
                break;
            case 'name':
                $query .= " ORDER BY p.name ASC";
                break;
            default:
                $query .= " ORDER BY p.created_at DESC";
        }

        // Add pagination
        $limit = 12;
        $page = $filters['page'] ?? 1;
        $offset = ($page - 1) * $limit;
        $query .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        
        return $stmt;
    }

    // Get total count for pagination
    public function count($filters = []) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE 1=1";
        $params = [];

        if (!empty($filters['category'])) {
            $query .= " AND category_id IN (" . implode(',', array_fill(0, count($filters['category']), '?')) . ")";
            $params = array_merge($params, $filters['category']);
        }

        if (!empty($filters['price_min'])) {
            $query .= " AND price >= ?";
            $params[] = $filters['price_min'];
        }

        if (!empty($filters['price_max'])) {
            $query .= " AND price <= ?";
            $params[] = $filters['price_max'];
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
}
?>