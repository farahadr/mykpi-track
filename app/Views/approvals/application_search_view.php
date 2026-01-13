<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Search Applicant</h5>
    </div>
    <div class="card-body">
        <p>Search for a lecturer by their name or staff ID to begin a review.</p>
        
        <form action="/application/document" method="get" class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" name="search" 
                       placeholder="Enter name or staff ID..." 
                       value="<?= esc($search_query ?? '') ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-theme-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </form>
        </div>
</div>

<?php if (isset($search_results)): ?>
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0">Search Results</h5>
        </div>
        <div class="card-body">
            <?php if (empty($search_results)): ?>
                <div class="alert alert-warning">No lecturers found matching your query.</div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($search_results as $result): ?>
                        <a href="/application/document?user_id=<?= $result['id'] ?>" 
                           class="list-group-item list-group-item-action">
                            <strong class="mb-1"><?= esc($result['name']) ?></strong>
                            <small class="d-block text-muted">Staff ID: <?= esc($result['staff_id']) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>