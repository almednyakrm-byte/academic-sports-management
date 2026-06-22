<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $limit = isset($inputData['limit']) ? intval($inputData['limit']) : 10;
    $offset = isset($inputData['offset']) ? intval($inputData['offset']) : 0;
    $sort = isset($inputData['sort']) ? $inputData['sort'] : 'id';
    $order = isset($inputData['order']) ? $inputData['order'] : 'ASC';

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM دورات ORDER BY :sort :order LIMIT :limit OFFSET :offset');
    $stmt->bindParam(':sort', $sort);
    $stmt->bindParam(':order', $order);
    $stmt->bindParam(':limit', $limit);
    $stmt->bindParam(':offset', $offset);

    // Execute query
    $stmt->execute();

    // Fetch and return data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = isset($inputData['name']) ? trim($inputData['name']) : '';
    $description = isset($inputData['description']) ? trim($inputData['description']) : '';
    $price = isset($inputData['price']) ? floatval($inputData['price']) : 0;

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO دورات (name, description, price) VALUES (:name, :description, :price)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);

    // Execute query
    $stmt->execute();

    // Return ID of newly inserted row
    $lastID = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $lastID]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input
    $id = isset($inputData['id']) ? intval($inputData['id']) : 0;
    $name = isset($inputData['name']) ? trim($inputData['name']) : '';
    $description = isset($inputData['description']) ? trim($inputData['description']) : '';
    $price = isset($inputData['price']) ? floatval($inputData['price']) : 0;

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE دورات SET name = :name, description = :description, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);

    // Execute query
    $stmt->execute();

    // Return number of affected rows
    $affectedRows = $stmt->rowCount();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['affectedRows' => $affectedRows]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input
    $id = isset($inputData['id']) ? intval($inputData['id']) : 0;

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $id);

    // Execute query
    $stmt->execute();

    // Return number of affected rows
    $affectedRows = $stmt->rowCount();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['affectedRows' => $affectedRows]);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}