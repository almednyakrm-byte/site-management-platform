<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة مواقع تقييم ومتابعة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen">
    <div class="flex justify-between items-center p-4 bg-white">
        <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة مواقع تقييم ومتابعة</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center h-screen p-4">
        <div class="glassmorphism-card w-96">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <div class="flex justify-between items-center mt-4">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='sites.php'">مواقع تقييم</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='notes.php'">ملاحظات</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='reports.php'">تقريرات</button>
            </div>
            <div class="mt-4">
                <h3 class="text-lg font-bold text-emerald-600">إحصائيات</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-emerald-600">مواقع تقييم</h4>
                        <p id="sites-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-emerald-600">ملاحظات</h4>
                        <p id="notes-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-emerald-600">تقريرات</h4>
                        <p id="reports-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('sites-count').textContent = data.sitesCount;
                document.getElementById('notes-count').textContent = data.notesCount;
                document.getElementById('reports-count').textContent = data.reportsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP backend that handles the API call to fetch the stats. The API endpoint should return a JSON response with the stats data.

You'll need to create a PHP file (e.g. `api.php`) to handle the API request:

<?php
// api.php

// Check if the API endpoint is being accessed directly
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    header('Location: index.php');
    exit;
}

// Fetch stats from the database
$sitesCount = // fetch sites count from database
$notesCount = // fetch notes count from database
$reportsCount = // fetch reports count from database

// Return stats data as JSON
header('Content-Type: application/json');
echo json_encode(['sitesCount' => $sitesCount, 'notesCount' => $notesCount, 'reportsCount' => $reportsCount]);
exit;
?>

Make sure to replace the `// fetch stats from database` comments with your actual database queries to fetch the stats.

Also, ensure that the API endpoint is secured and only accessible via the `XMLHttpRequest` header.