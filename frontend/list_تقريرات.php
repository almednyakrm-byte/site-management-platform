<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقريرات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-emerald-600 text-white p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="mr-2"><?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-lg font-bold">تسجيل الخروج</a>
            </div>
        </nav>
    </header>
    <main class="p-4">
        <h1 class="text-3xl font-bold mb-4">تقريرات</h1>
        <div class="flex justify-between mb-4">
            <a href="create_تقريرات.php" class="bg-emerald-600 text-white px-4 py-2 rounded">إضافة جديد</a>
            <input type="search" id="search" class="px-4 py-2 rounded" placeholder="بحث...">
        </div>
        <table id="records" class="w-full table-auto border-collapse border border-teal-500">
            <thead class="bg-teal-500 text-white">
                <tr>
                    <th class="border border-teal-500 p-2">العنوان</th>
                    <th class="border border-teal-500 p-2">الوصف</th>
                    <th class="border border-teal-500 p-2">العمليات</th>
                </tr>
            </thead>
            <tbody id="records-body">
                <!-- Records will be populated here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch records from backend
        fetch('../backend/تقريرات.php')
            .then(response => response.json())
            .then(data => {
                const recordsBody = document.getElementById('records-body');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-teal-500 p-2">${record.title}</td>
                        <td class="border border-teal-500 p-2">${record.description}</td>
                        <td class="border border-teal-500 p-2">
                            <a href="edit_تقريرات.php?id=${record.id}" class="text-emerald-600">تعديل</a>
                            <button class="text-red-600" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    recordsBody.appendChild(row);
                });
            });

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/تقريرات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted record from the table
                    const recordsBody = document.getElementById('records-body');
                    const rows = recordsBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        const row = rows[i];
                        const cells = row.children;
                        const idCell = cells[2].children[1];
                        if (idCell.onclick.toString().includes(`deleteRecord(${id})`)) {
                            recordsBody.removeChild(row);
                            break;
                        }
                    }
                }
            });
        }

        // Search functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('records-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.children;
                const titleCell = cells[0].textContent.toLowerCase();
                const descriptionCell = cells[1].textContent.toLowerCase();
                if (titleCell.includes(searchValue) || descriptionCell.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>