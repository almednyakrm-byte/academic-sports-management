<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    $input = $_POST;
}

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['email']) && !isset($input['phone'])) {
    http_response_code(400);
    exit;
}

// Sanitize input data
$input['name'] = htmlspecialchars($input['name']);
$input['email'] = htmlspecialchars($input['email']);
$input['phone'] = htmlspecialchars($input['phone']);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        $stmt = $pdo->prepare('SELECT * FROM مدرسين');
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    try {
        $stmt = $pdo->prepare('SELECT * FROM مدرسين WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($result);
        } else {
            http_response_code(404);
            exit;
        }
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_by_name') {
    try {
        $stmt = $pdo->prepare('SELECT * FROM مدرسين WHERE name = :name');
        $stmt->bindParam(':name', $input['name']);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($result);
        } else {
            http_response_code(404);
            exit;
        }
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        $stmt = $pdo->prepare('INSERT INTO مدرسين (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':email', $input['email']);
        $stmt->bindParam(':phone', $input['phone']);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Teacher created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        $stmt = $pdo->prepare('UPDATE مدرسين SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':email', $input['email']);
        $stmt->bindParam(':phone', $input['phone']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Teacher updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        $stmt = $pdo->prepare('DELETE FROM مدرسين WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Teacher deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        exit;
    }
}