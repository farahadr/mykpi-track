<div class="card shadow-sm">
    <div class="card-header bg-white">
        <?php $r = $track ?? null; $isNew = empty($r['id']) || $r['id']==0; ?>
        <h5 class="mb-0"><?= $isNew ? 'Create Track' : 'Edit Track' ?></h5>
        <small class="text-muted"><?= $isNew ? 'Add a new track.' : 'Modify track details.' ?></small>
    </div>
    <div class="card-body">
        <form method="post" action="/admin/tracks/save">
            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
            <input type="hidden" name="id" value="<?= esc($r['id'] ?? 0) ?>">

            <div class="mb-3">
                <label class="form-label">Track</label>
                <input name="name" class="form-control" placeholder="Name" value="<?= esc($r['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Code</label>
                <input name="code" class="form-control" placeholder="Code (optional)" value="<?= esc($r['code'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Grade</label>
                <input name="grade" class="form-control" placeholder="e.g. DS54, DS52" value="<?= esc($r['grade'] ?? '') ?>">
            </div>

            <div class="d-flex justify-content-end">
                <a href="/admin/tracks" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-theme-primary">Save</button>
            </div>
        </form>
    </div>
</div>