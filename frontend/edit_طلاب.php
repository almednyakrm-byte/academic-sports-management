**edit_طلاب.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$data = json_decode(file_get_contents('../backend/طلاب.php?id=' . $id), true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit طالب';
$mod_slug = 'طلاب';

// Include header and navigation
require_once '../includes/header.php';
require_once '../includes/navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <form id="edit-form" class="bg-white p-4 rounded shadow-md">
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md" value="<?= $data['name'] ?>">
        </div>
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email:</label>
            <input type="email" id="email" name="email" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md" value="<?= $data['email'] ?>">
        </div>
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md" value="<?= $data['phone'] ?>">
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Update</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/طلاب.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        const formData = new FormData(event.target);
        const id = <?= $id ?>;

        fetch('../backend/طلاب.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'X-CSRF-Token': <?= csrf_token() ?>,
            },
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_' + <?= $mod_slug ?> + '.php';
                } else {
                    console.error(data.message);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**backend/طلاب.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID not set']);
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID exists in database
// Replace with your database query
$data = [
    'id' => $id,
    'name' => 'John Doe',
    'email' => 'john.doe@example.com',
    'phone' => '1234567890',
];

echo json_encode($data);
?>


**includes/header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-emerald-600 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <h1 class="text-3xl font-bold"><?= $page_title ?></h1>
            <ul class="flex items-center space-x-4">
                <li><a href="list_<?= $mod_slug ?>.php" class="text-white hover:text-teal-500">List</a></li>
                <li><a href="create_<?= $mod_slug ?>.php" class="text-white hover:text-teal-500">Create</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
    <footer class="bg-gray-100 text-gray-600 p-4">
        &copy; <?= date('Y') ?> <?= $page_title ?>
    </footer>
</body>
</html>


**includes/navigation.php**

<?php
// Replace with your navigation menu
?>
<nav class="container mx-auto p-4 pt-6">
    <ul class="flex items-center space-x-4">
        <li><a href="index.php" class="text-gray-600 hover:text-gray-800">Home</a></li>
        <li><a href="about.php" class="text-gray-600 hover:text-gray-800">About</a></li>
    </ul>
</nav>


**includes/footer.php**

</body>
</html>


**csrf_token() function**

<?php
function csrf_token() {
    return hash('sha256', session_id());
}
?>