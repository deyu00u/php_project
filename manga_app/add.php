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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $author = $_POST['author'];
    $rating = $_POST['rating'];
    $image = $_POST['image'];

    $sql = "INSERT INTO manga (name, author, rating, image) VALUES ('$name', '$author', '$rating', '$image')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h1>Add Manga</h1>
<form method="post">
    Name: <input type="text" name="name"><br>
    Author: <input type="text" name="author"><br>
    Rating: <input type="number" step="0.1" name="rating"><br>
    Image URL: <input type="text" name="image"><br>
    <button type="submit">Save</button>
</form>
