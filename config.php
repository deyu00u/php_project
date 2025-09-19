<?php
// Database configuration
$host = 'localhost';
$dbname = 'anime_manga_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // For development, we'll create a simple array-based storage system
    // In production, this should connect to a real database
    session_start();
    if (!isset($_SESSION['anime_data'])) {
        $_SESSION['anime_data'] = [];
    }
    if (!isset($_SESSION['manga_data'])) {
        $_SESSION['manga_data'] = [];
    }
    $pdo = null; // Indicate no database connection
}

// Helper functions for array-based storage (fallback when no database)
function getNextId($type) {
    $data = $_SESSION[$type . '_data'];
    return empty($data) ? 1 : max(array_keys($data)) + 1;
}

function saveItem($type, $data) {
    if (!isset($data['id'])) {
        $data['id'] = getNextId($type);
    }
    $_SESSION[$type . '_data'][$data['id']] = $data;
    return $data['id'];
}

function getItems($type) {
    return $_SESSION[$type . '_data'] ?? [];
}

function getItem($type, $id) {
    return $_SESSION[$type . '_data'][$id] ?? null;
}

function deleteItem($type, $id) {
    if (isset($_SESSION[$type . '_data'][$id])) {
        unset($_SESSION[$type . '_data'][$id]);
        return true;
    }
    return false;
}

// Initialize with some sample data if empty
if (!isset($_SESSION['initialized'])) {
    $_SESSION['anime_data'] = [
        1 => [
            'id' => 1,
            'title' => 'Attack on Titan',
            'genre' => 'Action, Drama',
            'rating' => 9,
            'status' => 'Completed',
            'description' => 'Humanity fights for survival against giant humanoid Titans.',
            'image' => 'https://via.placeholder.com/300x400/4A90E2/FFFFFF?text=Attack+on+Titan',
            'created_at' => date('Y-m-d H:i:s')
        ],
        2 => [
            'id' => 2,
            'title' => 'One Piece',
            'genre' => 'Adventure, Comedy',
            'rating' => 8,
            'status' => 'Ongoing',
            'description' => 'A young pirate searches for the ultimate treasure.',
            'image' => 'https://via.placeholder.com/300x400/E74C3C/FFFFFF?text=One+Piece',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ];
    
    $_SESSION['manga_data'] = [
        1 => [
            'id' => 1,
            'title' => 'Demon Slayer',
            'genre' => 'Action, Supernatural',
            'rating' => 9,
            'status' => 'Completed',
            'description' => 'A young boy becomes a demon slayer to save his sister.',
            'image' => 'https://via.placeholder.com/300x400/9B59B6/FFFFFF?text=Demon+Slayer',
            'created_at' => date('Y-m-d H:i:s')
        ],
        2 => [
            'id' => 2,
            'title' => 'Naruto',
            'genre' => 'Action, Adventure',
            'rating' => 8,
            'status' => 'Completed',
            'description' => 'A young ninja pursues his dream of becoming Hokage.',
            'image' => 'https://via.placeholder.com/300x400/F39C12/FFFFFF?text=Naruto',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ];
    
    $_SESSION['initialized'] = true;
}
?>