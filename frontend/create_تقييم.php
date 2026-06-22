**create_تقييم.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/config.php';

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $rating = trim($_POST['rating']);

    // Check for empty fields
    if (empty($name) || empty($description) || empty($rating)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO تقييم (name, description, rating) VALUES (:name, :description, :rating)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':rating', $rating);
        $stmt->execute();

        // Redirect to list page
        header('Location: list_تقييم.php');
        exit;
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create new تقييم form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New تقييم</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-gray-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-bold text-gray-700">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required></textarea>
        </div>
        <div class="mb-4">
            <label for="rating" class="block text-sm font-bold text-gray-700">Rating:</label>
            <input type="number" id="rating" name="rating" class="block w-full p-2 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
        </div>
        <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // AJAX form submission
    document.getElementById('create-form').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: '../backend/تقييم.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_تقييم.php';
                } else {
                    alert('Error creating تقييم');
                }
            }
        });
    });
</script>


**تقييم.php (backend)**

<?php
// Include database connection
require_once 'config.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['rating'])) {
    // Insert data into database
    $sql = "INSERT INTO تقييم (name, description, rating) VALUES (:name, :description, :rating)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $_POST['name']);
    $stmt->bindParam(':description', $_POST['description']);
    $stmt->bindParam(':rating', $_POST['rating']);
    $stmt->execute();

    // Return success message
    echo 'success';
} else {
    // Return error message
    echo 'Error creating تقييم';
}