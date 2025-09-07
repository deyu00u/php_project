<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manga Collection</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<body>


<?php
include 'db.php';

// Get manga data by ID
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM manga WHERE id=$id");
$row = $result->fetch_assoc();

// Update manga when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = $_POST['name'];
    $author = $_POST['author'];
    $rating = $_POST['rating'];
    $image  = $_POST['image'];

    $conn->query("UPDATE manga SET name='$name', author='$author', rating='$rating', image='$image' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>

<h1>Edit Manga</h1>
<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>

    <label>Author:</label><br>
    <input type="text" name="author" value="<?= $row['author'] ?>" required><br><br>

    <label>Rating:</label><br>
    <input type="number" name="rating" min="1" max="10" value="<?= $row['rating'] ?>" required><br><br>

    <label>Image URL:</label><br>
    <input type="text" name="image" value="<?= $row['image'] ?>"><br><br>

    <button type="submit">Update</button>
</form>
<a href="index.php">Cancel</a>
