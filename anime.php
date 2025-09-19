<?php
$page_title = 'Anime Collection';
require_once 'config.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $data = [
            'title' => $_POST['title'] ?? '',
            'genre' => $_POST['genre'] ?? '',
            'rating' => (int)($_POST['rating'] ?? 0),
            'status' => $_POST['status'] ?? '',
            'description' => $_POST['description'] ?? '',
            'image' => $_POST['image'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        saveItem('anime', $data);
        header('Location: anime.php?success=added');
        exit;
    }
    
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $existing = getItem('anime', $id);
        if ($existing) {
            $data = [
                'id' => $id,
                'title' => $_POST['title'] ?? $existing['title'],
                'genre' => $_POST['genre'] ?? $existing['genre'],
                'rating' => (int)($_POST['rating'] ?? $existing['rating']),
                'status' => $_POST['status'] ?? $existing['status'],
                'description' => $_POST['description'] ?? $existing['description'],
                'image' => $_POST['image'] ?? $existing['image'],
                'created_at' => $existing['created_at']
            ];
            saveItem('anime', $data);
            header('Location: anime.php?success=updated');
            exit;
        }
    }
    
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (deleteItem('anime', $id)) {
            header('Location: anime.php?success=deleted');
            exit;
        }
    }
}

// Get all anime
$anime_list = getItems('anime');
$search = $_GET['search'] ?? '';
if ($search) {
    $anime_list = array_filter($anime_list, function($anime) use ($search) {
        return stripos($anime['title'], $search) !== false || 
               stripos($anime['genre'], $search) !== false;
    });
}

require_once 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1><i class="fas fa-play me-3"></i>Anime Collection</h1>
                <p>Manage and discover your favorite anime series</p>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if (isset($_GET['success'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            switch ($_GET['success']) {
                case 'added': echo 'Anime added successfully!'; break;
                case 'updated': echo 'Anime updated successfully!'; break;
                case 'deleted': echo 'Anime deleted successfully!'; break;
            }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<div class="container mt-4">
    <!-- Search and Add Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <input type="text" class="form-control" id="searchInput" placeholder="Search anime by title or genre..." 
                       value="<?php echo htmlspecialchars($search); ?>" onkeyup="searchItems()">
                <button class="btn btn-outline-secondary" type="button" onclick="searchItems()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Add New Anime
            </button>
        </div>
    </div>

    <!-- Anime Grid -->
    <?php if (empty($anime_list)): ?>
        <div class="empty-state">
            <i class="fas fa-play"></i>
            <h3>No Anime Found</h3>
            <p>Start building your collection by adding your first anime series!</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Add Your First Anime
            </button>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($anime_list as $anime): ?>
                <div class="col-lg-4 col-md-6 mb-4 item-card">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($anime['image'] ?? 'https://via.placeholder.com/300x400/6c757d/FFFFFF?text=No+Image'); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($anime['title']); ?>"
                             onerror="this.src='https://via.placeholder.com/300x400/6c757d/FFFFFF?text=No+Image'">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($anime['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($anime['genre']); ?></p>
                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($anime['description'], 0, 100)) . (strlen($anime['description']) > 100 ? '...' : ''); ?></p>
                            
                            <!-- Rating -->
                            <div class="rating-display mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= ($anime['rating'] / 2) ? 'filled' : 'empty'; ?>">★</span>
                                <?php endfor; ?>
                                <span class="rating-text"><?php echo $anime['rating']; ?>/10</span>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="mb-3">
                                <span class="badge <?php echo $anime['status'] === 'Completed' ? 'bg-success' : ($anime['status'] === 'Ongoing' ? 'bg-primary' : 'bg-warning'); ?>">
                                    <?php echo htmlspecialchars($anime['status']); ?>
                                </span>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="item-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="editAnime(<?php echo htmlspecialchars(json_encode($anime)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $anime['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="addForm">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Anime</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="add_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_genre" class="form-label">Genre</label>
                        <input type="text" class="form-control" id="add_genre" name="genre" placeholder="e.g., Action, Adventure, Comedy">
                    </div>
                    <div class="mb-3">
                        <label for="add_status" class="form-label">Status</label>
                        <select class="form-control" id="add_status" name="status">
                            <option value="Completed">Completed</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Planned">Planned</option>
                            <option value="Dropped">Dropped</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="add_image" class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="add_image" name="image" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rating (1-10)</label>
                        <div class="rating-container">
                            <div class="rating-stars">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <span class="rating-star" data-rating="<?php echo $i; ?>" onclick="setRating(<?php echo $i; ?>, 'addForm')">★</span>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="add_description" class="form-label">Description</label>
                        <textarea class="form-control" id="add_description" name="description" rows="3" placeholder="Brief description of the anime..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Anime</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Anime</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_genre" class="form-label">Genre</label>
                        <input type="text" class="form-control" id="edit_genre" name="genre" placeholder="e.g., Action, Adventure, Comedy">
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-control" id="edit_status" name="status">
                            <option value="Completed">Completed</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Planned">Planned</option>
                            <option value="Dropped">Dropped</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="edit_image" name="image" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rating (1-10)</label>
                        <div class="rating-container">
                            <div class="rating-stars">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <span class="rating-star" data-rating="<?php echo $i; ?>" onclick="setRating(<?php echo $i; ?>, 'editForm')">★</span>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3" placeholder="Brief description of the anime..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Anime</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editAnime(anime) {
    document.getElementById('edit_id').value = anime.id;
    document.getElementById('edit_title').value = anime.title;
    document.getElementById('edit_genre').value = anime.genre;
    document.getElementById('edit_status').value = anime.status;
    document.getElementById('edit_image').value = anime.image || '';
    document.getElementById('edit_description').value = anime.description || '';
    
    // Set rating
    setRating(anime.rating, 'editForm');
    
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>

<?php require_once 'footer.php'; ?>