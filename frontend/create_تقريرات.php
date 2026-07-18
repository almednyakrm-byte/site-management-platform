**create_تقريرات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة تقرير جديد</h2>
        <form id="create-report-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">عنوان التقرير</label>
                    <input type="text" id="title" name="title" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="عنوان التقرير">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">وصف التقرير</label>
                    <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="وصف التقرير"></textarea>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">تاريخ التقرير</label>
                    <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="تاريخ التقرير">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">حالة التقرير</label>
                    <select id="status" name="status" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600">
                        <option value="">اختر حالة التقرير</option>
                        <option value="pending">قيد الانتظار</option>
                        <option value="in_progress">في طور التنفيذ</option>
                        <option value="completed">مكتمل</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-lg">حفظ التقرير</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-report-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/تقريرات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_تقريرات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/تقريرات.php**

<?php
// Check if form data is submitted
if (isset($_POST['title']) && isset($_POST['description']) && isset($_POST['date']) && isset($_POST['status'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    if (!$conn) {
        die('Error: ' . mysqli_connect_error());
    }

    // Prepare and execute query
    $query = "INSERT INTO تقريرات (title, description, date, status) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssss', $_POST['title'], $_POST['description'], $_POST['date'], $_POST['status']);
    mysqli_stmt_execute($stmt);
    $affected_rows = mysqli_stmt_affected_rows($stmt);

    // Check if query was successful
    if ($affected_rows == 1) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }

    // Close database connection
    mysqli_close($conn);
} else {
    echo 'Error: Form data is missing';
}
?>