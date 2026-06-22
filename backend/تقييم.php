<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true);
if (!$inputData) {
    $inputData = $_POST;
}

// Validate input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['rating'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request data'));
    exit;
}

// Sanitize input data
$inputData['id'] = (int) $inputData['id'];
$inputData['name'] = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
$inputData['rating'] = (int) $inputData['rating'];

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all evaluations
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        $stmt = $db->prepare('SELECT * FROM evaluations');
        $stmt->execute();
        $evaluations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($evaluations);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
    exit;
}

// GET evaluation by ID
if (isset($_GET['action']) && $_GET['action'] == 'get_by_id') {
    try {
        $stmt = $db->prepare('SELECT * FROM evaluations WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        $evaluation = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$evaluation) {
            http_response_code(404);
            echo json_encode(array('error' => 'Evaluation not found'));
        } else {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($evaluation);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
    exit;
}

// POST create evaluation
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        $stmt = $db->prepare('INSERT INTO evaluations (name, rating) VALUES (:name, :rating)');
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':rating', $inputData['rating']);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Evaluation created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
    exit;
}

// PUT update evaluation
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        $stmt = $db->prepare('UPDATE evaluations SET name = :name, rating = :rating WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':rating', $inputData['rating']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Evaluation updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
    exit;
}

// DELETE evaluation
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        $stmt = $db->prepare('DELETE FROM evaluations WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Evaluation deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Handle unknown action
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));

?>