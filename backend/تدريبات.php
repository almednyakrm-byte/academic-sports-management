<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'get',
    '/create' => 'create',
    '/update/:id' => 'update',
    '/delete/:id' => 'delete',
);

// Get route
$match = null;
foreach ($routes as $route => $method) {
    if (preg_match('/^' . $route . '$/', $_SERVER['REQUEST_URI'], $matches)) {
        $match = $method;
        break;
    }
}

// Handle route
if ($match == 'get') {
    get();
} elseif ($match == 'create') {
    create();
} elseif ($match == 'update') {
    update();
} elseif ($match == 'delete') {
    delete();
}

// Helper functions
function get() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM تدريبات');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
}

function create() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = $db->quote($input['name']);
    $description = $db->quote($input['description']);
    
    // Insert data
    $stmt = $db->prepare('INSERT INTO تدريبات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return ID of newly created row
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $db->lastInsertId()));
}

function update() {
    global $db;
    // Get ID from URL
    $id = (int) $_GET['id'];
    
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = $db->quote($input['name']);
    $description = $db->quote($input['description']);
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Update data
    $stmt = $db->prepare('UPDATE تدريبات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
}

function delete() {
    global $db;
    // Get ID from URL
    $id = (int) $_GET['id'];
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Delete data
    $stmt = $db->prepare('DELETE FROM تدريبات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
}
?>