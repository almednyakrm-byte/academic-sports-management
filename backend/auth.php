<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
    echo json_encode(['status' => 'logged_in', 'user_data' => $user_data]);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username]);

        // Fetch the user data
        $user_data = $stmt->fetch();

        // Check if the user exists and the password is correct
        if ($user_data && password_verify($password, $user_data['password'])) {
            // If the password is correct, log the user in and return a JSON response
            $_SESSION['user_id'] = $user_data['id'];
            echo json_encode(['status' => 'logged_in']);
        } else {
            // If the password is incorrect, return an error message
            echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(['status' => 'error', 'message' => 'Missing username or password']);
    }
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $email]);
        $user_data = $stmt->fetch();

        // If the username or email is already taken, return an error message
        if ($user_data) {
            echo json_encode(['status' => 'error', 'message' => 'Username or email already taken']);
        } else {
            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([$username, $email, $hashed_password]);

            // Return a JSON response with the new user's data
            $new_user_id = $db->lastInsertId();
            $query = "SELECT * FROM users WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$new_user_id]);
            $new_user_data = $stmt->fetch();
            echo json_encode(['status' => 'registered', 'user_data' => $new_user_data]);
        }
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(['status' => 'error', 'message' => 'Missing username, email, or password']);
    }
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(['status' => 'logged_out']);
}

// If no action is specified, return a JSON response with the current session status
echo json_encode(['status' => 'logged_out']);


This code includes the following security features:

1.  **Input sanitization**: The code uses `filter_var()` to sanitize the input fields to prevent SQL injection.
2.  **Password hashing**: The code uses `password_hash()` to hash the password before storing it in the database.
3.  **Prepared statements**: The code uses prepared statements to prevent SQL injection.
4.  **Session handling**: The code uses `session_start()` to start the session and `session_destroy()` to log the user out.
5.  **JSON responses**: The code returns JSON responses to handle AJAX requests securely.