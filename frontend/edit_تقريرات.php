**edit_تقريرات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/تقريرات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Pre-populate form fields
$report_name = $data['report_name'];
$report_description = $data['report_description'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4 text-emerald-600">Edit Report</h1>
        <form id="edit-report-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="report_name" class="block text-gray-700 text-sm font-bold mb-2">Report Name:</label>
                <input type="text" id="report_name" name="report_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $report_name ?>">
            </div>
            <div class="mb-4">
                <label for="report_description" class="block text-gray-700 text-sm font-bold mb-2">Report Description:</label>
                <textarea id="report_description" name="report_description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $report_description ?></textarea>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update Report</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-report-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/تقريرات.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_تقريرات.php';
                        } else {
                            alert('Error updating report');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/تقريرات.php**

<?php
// Check if ID is set
if (isset($_GET['id'])) {
    // Fetch existing record details
    $id = $_GET['id'];
    $query = "SELECT * FROM تقريرات WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    echo json_encode($data);
} else {
    // Handle invalid ID
    echo json_encode(array('error' => 'Invalid ID'));
}