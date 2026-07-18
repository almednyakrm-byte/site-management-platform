<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (!$inputData) {
    $inputData = $_POST;
}

// Validate and sanitize input data
if (!isset($inputData['id']) && !isset($inputData['title']) && !isset($inputData['content'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Prepare database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all notes
if (isset($_GET['action']) && $_GET['action'] == 'getall') {
    try {
        $stmt = $db->prepare('SELECT * FROM ملاحظات');
        $stmt->execute();
        $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($notes);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// GET single note
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    try {
        $stmt = $db->prepare('SELECT * FROM ملاحظات WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        $note = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($note) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($note);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Note not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// POST create new note
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        if ($userRole != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Only admins can create new notes']);
            exit;
        }
        $stmt = $db->prepare('INSERT INTO ملاحظات (title, content, user_id) VALUES (:title, :content, :user_id)');
        $stmt->bindParam(':title', $inputData['title']);
        $stmt->bindParam(':content', $inputData['content']);
        $stmt->bindParam(':user_id', $userID);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Note created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// PUT update existing note
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        if ($userRole != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Only admins can update existing notes']);
            exit;
        }
        $stmt = $db->prepare('UPDATE ملاحظات SET title = :title, content = :content WHERE id = :id');
        $stmt->bindParam(':title', $inputData['title']);
        $stmt->bindParam(':content', $inputData['content']);
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Note updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// DELETE existing note
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        if ($userRole != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Only admins can delete existing notes']);
            exit;
        }
        $stmt = $db->prepare('DELETE FROM ملاحظات WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Note deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Close database connection
$db = null;