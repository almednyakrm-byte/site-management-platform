**create_مواقع-تقييم.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $url = filter_var($_POST['url'], FILTER_SANITIZE_URL);
    $rating = filter_var($_POST['rating'], FILTER_SANITIZE_NUMBER_INT);

    // Insert data into database
    $query = "INSERT INTO مواقع_تقييم (name, description, url, rating) VALUES ('$name', '$description', '$url', '$rating')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to list page
        header('Location: list_مواقع-تقييم.php');
        exit;
    } else {
        // Display error message
        $error = 'Error creating record';
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New مواقع تقييم</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" required></textarea>
        </div>
        <div class="mb-4">
            <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
            <input type="url" id="url" name="url" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" required>
        </div>
        <div class="mb-4">
            <label for="rating" class="block text-sm font-medium text-gray-700">Rating</label>
            <input type="number" id="rating" name="rating" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" required>
        </div>
        <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 mt-2"><?= $error ?></p>
    <?php endif; ?>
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
                url: '../backend/مواقع-تقييم.php',
                data: $(this).serialize(),
                success: function(data) {
                    if (data === 'success') {
                        window.location.href = 'list_مواقع-تقييم.php';
                    } else {
                        alert('Error creating record');
                    }
                }
            });
        });
    });
</script>

**backend/مواقع-تقييم.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data has been sent
if (isset($_POST['submit'])) {
    // Insert data into database
    $query = "INSERT INTO مواقع_تقييم (name, description, url, rating) VALUES ('".$_POST['name']."', '".$_POST['description']."', '".$_POST['url']."', '".$_POST['rating']."')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating record';
    }
}