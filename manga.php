<?php
$page_title = 'Manga Collection';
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
        saveItem('manga', $data);
        header('Location: manga.php?success=added');
        exit;
    }
    
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $existing = getItem('manga', $id);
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
            saveItem('manga', $data);
            header('Location: manga.php?success=updated');
            exit;
        }
    }
    
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (deleteItem('manga', $id)) {
            header('Location: manga.php?success=deleted');
            exit;
        }
    }
}

// Get all manga
$manga_list = getItems('manga');
$search = $_GET['search'] ?? '';
if ($search) {
    $manga_list = array_filter($manga_list, function($manga) use ($search) {
        return stripos($manga['title'], $search) !== false || 
               stripos($manga['genre'], $search) !== false;
    });
}

require_once 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1><i class="fas fa-book me-3"></i>Manga Collection</h1>
                <p>Organize and rate your favorite manga series</p>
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
                case 'added': echo 'Manga added successfully!'; break;
                case 'updated': echo 'Manga updated successfully!'; break;
                case 'deleted': echo 'Manga deleted successfully!'; break;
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
                <input type="text" class="form-control" id="searchInput" placeholder="Search manga by title or genre..." 
                       value="<?php echo htmlspecialchars($search); ?>" onkeyup="searchItems()">
                <button class="btn btn-outline-secondary" type="button" onclick="searchItems()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Add New Manga
            </button>
        </div>
    </div>

    <!-- Manga Grid -->
    <?php if (empty($manga_list)): ?>
        <div class="empty-state">
            <i class="fas fa-book"></i>
            <h3>No Manga Found</h3>
            <p>Start building your collection by adding your first manga series!</p>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Add Your First Manga
            </button>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($manga_list as $manga): ?>
                <div class="col-lg-4 col-md-6 mb-4 item-card">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($manga['image'] ?? 'https://via.placeholder.com/300x400/6c757d/FFFFFF?text=No+Image'); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($manga['title']); ?>"
                             onerror="this.src='https://via.placeholder.com/300x400/6c757d/FFFFFF?text=No+Image'">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($manga['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($manga['genre']); ?></p>
                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($manga['description'], 0, 100)) . (strlen($manga['description']) > 100 ? '...' : ''); ?></p>
                            
                            <!-- Rating -->
                            <div class="rating-display mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= ($manga['rating'] / 2) ? 'filled' : 'empty'; ?>">★</span>
                                <?php endfor; ?>
                                <span class="rating-text"><?php echo $manga['rating']; ?>/10</span>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="mb-3">
                                <span class="badge <?php echo $manga['status'] === 'Completed' ? 'bg-success' : ($manga['status'] === 'Ongoing' ? 'bg-primary' : 'bg-warning'); ?>">
                                    <?php echo htmlspecialchars($manga['status']); ?>
                                </span>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="item-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="editManga(<?php echo htmlspecialchars(json_encode($manga)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $manga['id']; ?>">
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
                    <h5 class="modal-title">Add New Manga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="add_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_genre" class="form-label">Genre</label>
                        <input type="text" class="form-control" id="add_genre" name="genre" placeholder="e.g., Action, Romance, Comedy">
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
                        <textarea class="form-control" id="add_description" name="description" rows="3" placeholder="Brief description of the manga..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Manga</button>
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
                    <h5 class="modal-title">Edit Manga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_genre" class="form-label">Genre</label>
                        <input type="text" class="form-control" id="edit_genre" name="genre" placeholder="e.g., Action, Romance, Comedy">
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
                        <textarea class="form-control" id="edit_description" name="description" rows="3" placeholder="Brief description of the manga..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Update Manga</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editManga(manga) {
    document.getElementById('edit_id').value = manga.id;
    document.getElementById('edit_title').value = manga.title;
    document.getElementById('edit_genre').value = manga.genre;
    document.getElementById('edit_status').value = manga.status;
    document.getElementById('edit_image').value = manga.image || '';
    document.getElementById('edit_description').value = manga.description || '';
    
    // Set rating
    setRating(manga.rating, 'editForm');
    
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>

<?php require_once 'footer.php'; ?>