<?php
require 'db.php';
$result = $conn->query("SELECT id, name, author, rating, image FROM manga ORDER BY id DESC");
if (!$result) {
    die("Query failed: " . htmlspecialchars($conn->error));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manga Collection</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My Manga Collection</h1>
    <a class="btn btn-primary" href="add.php">Add New Manga</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>Name</th>
          <th>Author</th>
          <th>Rating</th>
          <th>Image</th>
          <th style="width:140px;">Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['author']) ?></td>
          <td><?= htmlspecialchars($row['rating']) ?></td>
          <td>
            <?php if (!empty($row['image'])): ?>
              <img src="<?= htmlspecialchars($row['image']) ?>" alt="cover" width="90"
                   onerror="this.src='https://via.placeholder.com/90x120?text=No+Image';">
            <?php else: ?>
              <img src="https://via.placeholder.com/90x120?text=No+Image" width="90" alt="no image">
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= (int)$row['id'] ?>"
               onclick="return confirm('Delete this item?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>