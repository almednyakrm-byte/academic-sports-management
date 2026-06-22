<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/students' => array('GET', 'POST'),
    '/students/:id' => array('GET', 'PUT', 'DELETE')
);

// Define allowed roles
$allowedRoles = array(
    'GET' => array('student', 'admin'),
    'POST' => array('student', 'admin'),
    'PUT' => array('admin'),
    'DELETE' => array('admin')
);

// Get current route
$currentRoute = $_SERVER['REQUEST_URI'];

// Check if route is allowed
if (!isset($routes[$currentRoute])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Get allowed methods for current route
$allowedMethods = $routes[$currentRoute];

// Check if method is allowed
if (!in_array($_SERVER['REQUEST_METHOD'], $allowedMethods)) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Check if user has required role
if (!in_array($_SESSION['user_role'], $allowedRoles[$_SERVER['REQUEST_METHOD']])) {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Process request
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all students
        $stmt = $pdo->prepare('SELECT * FROM students');
        $stmt->execute();
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($students);
        break;

    case 'POST':
        // Validate input
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }

        // Sanitize input
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);

        // Insert student
        $stmt = $pdo->prepare('INSERT INTO students (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();

        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student created successfully'));
        break;

    case 'PUT':
        // Get student ID
        $id = $_GET['id'];

        // Validate input
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }

        // Sanitize input
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);

        // Update student
        $stmt = $pdo->prepare('UPDATE students SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student updated successfully'));
        break;

    case 'DELETE':
        // Get student ID
        $id = $_GET['id'];

        // Delete student
        $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student deleted successfully'));
        break;
}