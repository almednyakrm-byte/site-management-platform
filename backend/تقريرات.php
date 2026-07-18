<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Check if user is logged in
    if (!$userRole) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get report ID from URL parameter
    $reportID = $_GET['id'] ?? null;

    // Handle GET request with report ID
    if ($reportID) {
        // Select report by ID
        $stmt = $pdo->prepare('SELECT * FROM تقريرات WHERE id = :id');
        $stmt->bindParam(':id', $reportID);
        $stmt->execute();
        $report = $stmt->fetch();

        // Check if report exists
        if ($report) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($report);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Report not found']);
        }
    } else {
        // Select all reports
        $stmt = $pdo->prepare('SELECT * FROM تقريرات');
        $stmt->execute();
        $reports = $stmt->fetchAll();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($reports);
    }
}

// Handle POST request
elseif ($method === 'POST') {
    // Check if user is logged in
    if (!$userRole) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get report data from request body
    $reportData = json_decode(file_get_contents('php://input'), true);

    // Validate report data
    if (!isset($reportData['title']) || !isset($reportData['content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report data']);
        exit;
    }

    // Sanitize report data
    $reportData['title'] = htmlspecialchars($reportData['title']);
    $reportData['content'] = htmlspecialchars($reportData['content']);

    // Insert report
    $stmt = $pdo->prepare('INSERT INTO تقريرات (title, content) VALUES (:title, :content)');
    $stmt->bindParam(':title', $reportData['title']);
    $stmt->bindParam(':content', $reportData['content']);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Report created successfully']);
}

// Handle PUT request
elseif ($method === 'PUT') {
    // Check if user is logged in and has admin role
    if (!$userRole || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get report ID from URL parameter
    $reportID = $_GET['id'] ?? null;

    // Check if report ID is set
    if (!$reportID) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report ID']);
        exit;
    }

    // Get report data from request body
    $reportData = json_decode(file_get_contents('php://input'), true);

    // Validate report data
    if (!isset($reportData['title']) || !isset($reportData['content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report data']);
        exit;
    }

    // Sanitize report data
    $reportData['title'] = htmlspecialchars($reportData['title']);
    $reportData['content'] = htmlspecialchars($reportData['content']);

    // Update report
    $stmt = $pdo->prepare('UPDATE تقريرات SET title = :title, content = :content WHERE id = :id');
    $stmt->bindParam(':id', $reportID);
    $stmt->bindParam(':title', $reportData['title']);
    $stmt->bindParam(':content', $reportData['content']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Report updated successfully']);
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    // Check if user is logged in and has admin role
    if (!$userRole || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get report ID from URL parameter
    $reportID = $_GET['id'] ?? null;

    // Check if report ID is set
    if (!$reportID) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report ID']);
        exit;
    }

    // Delete report
    $stmt = $pdo->prepare('DELETE FROM تقريرات WHERE id = :id');
    $stmt->bindParam(':id', $reportID);
    $stmt->execute();

    http_response_code(204);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Report deleted successfully']);
}