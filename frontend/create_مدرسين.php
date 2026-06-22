**create_مدرسين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $errors = [];

    $name = trim($_POST['name']);
    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    $email = trim($_POST['email']);
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email';
    }

    $phone = trim($_POST['phone']);
    if (empty($phone)) {
        $errors[] = 'Phone is required';
    }

    $address = trim($_POST['address']);
    if (empty($address)) {
        $errors[] = 'Address is required';
    }

    if (empty($errors)) {
        // Insert data into database
        $sql = "INSERT INTO مدرسين (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $email, $phone, $address]);

        // Redirect back to list page
        header('Location: list_مدرسين.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New مدرسين</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="John Doe">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email:</label>
            <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="john.doe@example.com">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="+1234567890">
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-gray-700">Address:</label>
            <textarea id="address" name="address" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="123 Main St, Anytown, USA"></textarea>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مدرسين.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_مدرسين.php';
                    } else {
                        alert('Error creating record');
                    }
                }
            });
        });
    });
</script>


**Note:** This code assumes you have a `db.php` file that connects to your database and a `backend/مدرسين.php` file that handles the form submission. You'll need to replace these with your actual database connection and backend logic.

Also, this code uses the `emerald-600` and `teal-500` colors from the Tailwind UI color palette. You can adjust these to match your desired color scheme.

Make sure to include the necessary JavaScript libraries (e.g. jQuery) and CSS files (e.g. Tailwind CSS) in your HTML header.