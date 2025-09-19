<footer class="footer bg-dark text-white mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5>Anime & Manga Collection</h5>
                <p>Keep track of your favorite anime and manga series with ratings, reviews, and more.</p>
            </div>
            <div class="col-md-6">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-light">Home</a></li>
                    <li><a href="anime.php" class="text-light">Anime Collection</a></li>
                    <li><a href="manga.php" class="text-light">Manga Collection</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Anime & Manga Collection. Built with Bootstrap 5.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script>
// Rating system functionality
function setRating(rating, formId) {
    const ratingInput = document.querySelector(`#${formId} input[name="rating"]`);
    if (ratingInput) {
        ratingInput.value = rating;
    }
    
    // Update visual stars
    const stars = document.querySelectorAll(`#${formId} .rating-star`);
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

// Initialize rating displays
document.addEventListener('DOMContentLoaded', function() {
    // Handle rating star interactions
    document.querySelectorAll('.rating-star').forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            const formId = this.closest('form') ? this.closest('form').id : 'addForm';
            setRating(rating, formId);
        });
    });
    
    // Form validation
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirmDelete('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
});

// Search functionality
function searchItems() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const items = document.querySelectorAll('.item-card');
    
    items.forEach(item => {
        const title = item.querySelector('.card-title').textContent.toLowerCase();
        const genre = item.querySelector('.card-text').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || genre.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Form validation function
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    for (let field of requiredFields) {
        if (!field.value.trim()) {
            return false;
        }
    }
    return true;
}

// Delete confirmation function
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// Reset form when modal is hidden
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('hidden.bs.modal', function() {
        const form = this.querySelector('form');
        if (form) {
            form.reset();
            // Reset rating stars
            this.querySelectorAll('.rating-star').forEach(star => {
                star.classList.remove('active');
            });
        }
    });
});
</script>

</body>
</html>