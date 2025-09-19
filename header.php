<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Anime & Manga Collection</title>
    
    <!-- Bootstrap CSS -->
    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/styles.css" rel="stylesheet">
    <link href="assets/css/rating.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" onerror="this.remove()">
    
    <style>
        /* Fallback icons if Font Awesome fails to load */
        .fa-star::before { content: "★"; }
        .fa-star-o::before, .fa-star.empty::before { content: "☆"; }
        .fa-plus::before { content: "+"; }
        .fa-edit::before { content: "✎"; }
        .fa-trash::before { content: "🗑"; }
        .fa-book::before { content: "📖"; }
        .fa-play::before { content: "▶"; }
        .fa-home::before { content: "🏠"; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-book me-2"></i>Anime & Manga Collection
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'anime.php' ? 'active' : ''; ?>" href="anime.php">
                        <i class="fas fa-play me-1"></i>Anime
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manga.php' ? 'active' : ''; ?>" href="manga.php">
                        <i class="fas fa-book me-1"></i>Manga
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>