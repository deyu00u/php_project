<?php
$page_title = 'Home';
require_once 'config.php';
require_once 'header.php';

// Get stats
$anime_count = count(getItems('anime'));
$manga_count = count(getItems('manga'));
$total_items = $anime_count + $manga_count;

// Get recent additions (last 3 items)
$recent_anime = array_slice(array_reverse(getItems('anime'), true), 0, 3, true);
$recent_manga = array_slice(array_reverse(getItems('manga'), true), 0, 3, true);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Welcome to Your Collection</h1>
                <p class="lead">Discover, organize, and rate your favorite anime and manga series</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="anime.php" class="btn btn-light btn-lg">
                        <i class="fas fa-play me-2"></i>Browse Anime
                    </a>
                    <a href="manga.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-book me-2"></i>Browse Manga
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card">
                    <h3><?php echo $anime_count; ?></h3>
                    <p>Anime Series</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <h3><?php echo $manga_count; ?></h3>
                    <p>Manga Series</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <h3><?php echo $total_items; ?></h3>
                    <p>Total Items</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Additions -->
<?php if (!empty($recent_anime) || !empty($recent_manga)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Recent Additions</h2>
            <p>Check out the latest anime and manga added to your collection</p>
        </div>
        
        <div class="row">
            <!-- Recent Anime -->
            <?php if (!empty($recent_anime)): ?>
                <div class="col-md-6">
                    <h4 class="mb-4">
                        <i class="fas fa-play me-2 text-primary"></i>Recent Anime
                    </h4>
                    <div class="row">
                        <?php foreach ($recent_anime as $anime): ?>
                            <div class="col-12 mb-3">
                                <div class="card h-100">
                                    <div class="row g-0">
                                        <div class="col-4">
                                            <img src="<?php echo htmlspecialchars($anime['image'] ?? 'https://via.placeholder.com/150x200/6c757d/FFFFFF?text=No+Image'); ?>" 
                                                 class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($anime['title']); ?>" 
                                                 style="height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($anime['title']); ?></h6>
                                                <p class="card-text">
                                                    <small class="text-muted"><?php echo htmlspecialchars($anime['genre']); ?></small>
                                                </p>
                                                <div class="rating-display">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <span class="star <?php echo $i <= $anime['rating'] ? 'filled' : 'empty'; ?>">★</span>
                                                    <?php endfor; ?>
                                                    <span class="rating-text"><?php echo $anime['rating']; ?>/10</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center">
                        <a href="anime.php" class="btn btn-primary">View All Anime</a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Recent Manga -->
            <?php if (!empty($recent_manga)): ?>
                <div class="col-md-6">
                    <h4 class="mb-4">
                        <i class="fas fa-book me-2 text-success"></i>Recent Manga
                    </h4>
                    <div class="row">
                        <?php foreach ($recent_manga as $manga): ?>
                            <div class="col-12 mb-3">
                                <div class="card h-100">
                                    <div class="row g-0">
                                        <div class="col-4">
                                            <img src="<?php echo htmlspecialchars($manga['image'] ?? 'https://via.placeholder.com/150x200/6c757d/FFFFFF?text=No+Image'); ?>" 
                                                 class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($manga['title']); ?>" 
                                                 style="height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($manga['title']); ?></h6>
                                                <p class="card-text">
                                                    <small class="text-muted"><?php echo htmlspecialchars($manga['genre']); ?></small>
                                                </p>
                                                <div class="rating-display">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <span class="star <?php echo $i <= $manga['rating'] ? 'filled' : 'empty'; ?>">★</span>
                                                    <?php endfor; ?>
                                                    <span class="rating-text"><?php echo $manga['rating']; ?>/10</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center">
                        <a href="manga.php" class="btn btn-success">View All Manga</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Features</h2>
            <p>Everything you need to manage your anime and manga collection</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-star fa-3x text-warning"></i>
                    </div>
                    <h5>Rate & Review</h5>
                    <p class="text-muted">Rate your favorite series and keep track of what you've enjoyed the most.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-search fa-3x text-info"></i>
                    </div>
                    <h5>Search & Filter</h5>
                    <p class="text-muted">Easily find series by title, genre, or rating with our powerful search features.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-chart-bar fa-3x text-success"></i>
                    </div>
                    <h5>Track Progress</h5>
                    <p class="text-muted">Monitor your reading and watching progress across all your series.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h3 class="mb-4">Quick Actions</h3>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="anime.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Add New Anime
                    </a>
                    <a href="manga.php" class="btn btn-success btn-lg">
                        <i class="fas fa-plus me-2"></i>Add New Manga
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>