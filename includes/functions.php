<?php
require_once 'db_connect.php';

// Function to get all categories
function getAllCategories() {
    global $conn;
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result;
}

// Function to get a single category by ID
function getCategoryById($id) {
    global $conn;
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Function to update a category
function updateCategory($id, $name, $description) {
    global $conn;
    $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $description, $id);
    return $stmt->execute();
}

// Function to delete a category
function deleteCategory($id) {
    global $conn;
    $sql = "DELETE FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Function to add a new category
function addCategory($name, $description) {
    global $conn;
    $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $description);
    return $stmt->execute();
}

// Function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to check if category exists
function categoryExists($name, $excludeId = null) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM categories WHERE name = ?";
    if ($excludeId) {
        $sql .= " AND id != ?";
    }
    $stmt = $conn->prepare($sql);
    if ($excludeId) {
        $stmt->bind_param("si", $name, $excludeId);
    } else {
        $stmt->bind_param("s", $name);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}
?> 