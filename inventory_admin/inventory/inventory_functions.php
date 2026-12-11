<?php
session_start();

require_once __DIR__ . "/../../database/connection.php";

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function getAllProducts() {
    global $conn;
    $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getAllCategories() {
    global $conn;
    $res = $conn->query("SELECT * FROM categories ORDER BY id ASC");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function addProduct($name, $description, $price, $categoryId, $imageFile = null, $stockQuantity = 0) {
    global $conn;
    $imagePath = null;
    if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imagePath = $uploadDir . basename($imageFile['name']);
        move_uploaded_file($imageFile['tmp_name'], $imagePath);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, stock, image, visible) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("ssdiis", $name, $description, $price, $categoryId, $stockQuantity, $imagePath);
    return $stmt->execute();
}

function editProduct($id, $name, $description, $price, $categoryId, $stockQuantity, $imageFile = null) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category_id=?, stock=? WHERE id=?");
    $stmt->bind_param("ssdiii", $name, $description, $price, $categoryId, $stockQuantity, $id);
    return $stmt->execute();
}

function deleteProduct($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function updateProductPrice($id, $newPrice) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET price=? WHERE id=?");
    $stmt->bind_param("di", $newPrice, $id);
    return $stmt->execute();
}

function updateStockQuantity($id, $newQuantity) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET stock=? WHERE id=?");
    $stmt->bind_param("ii", $newQuantity, $id);
    return $stmt->execute();
}

function updateStockAvailability($id, $isAvailable) {
    global $conn;
    $visible = $isAvailable ? 1 : 0;
    $stmt = $conn->prepare("UPDATE products SET visible=? WHERE id=?");
    $stmt->bind_param("ii", $visible, $id);
    return $stmt->execute();
}

function addCategory($categoryName) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $categoryName);
    return $stmt->execute();
}

function editCategory($categoryId, $newName) {
    global $conn;
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
    $stmt->bind_param("si", $newName, $categoryId);
    return $stmt->execute();
}

function deleteCategory($categoryId) {
    global $conn;
    $check = $conn->query("SELECT id FROM products WHERE category_id = $categoryId");
    if ($check->num_rows > 0) return false;
    
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $categoryId);
    return $stmt->execute();
}

function getLowStockProducts($threshold = 5) {
    global $conn;
    $res = $conn->query("SELECT id, name, stock AS stock_quantity FROM products WHERE stock <= $threshold AND visible = 1 ORDER BY stock ASC");
    return $res->fetch_all(MYSQLI_ASSOC);
}
?>