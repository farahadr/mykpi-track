<div class="card shadow-sm">
    <div class="card-header bg-white">
        <?php $f = $faculty ?? null; $isNew = empty($f['id']) || $f['id']==0; ?>
        <h5 class="mb-0"><?= $isNew ? 'Create Faculty' : 'Edit Faculty' ?></h5>
        <small class="text-muted"><?= $isNew ? 'Add a new faculty.' : 'Modify faculty details.' ?></small>
    </div>
    <div class="card-body">
        <form method="post" action="/admin/faculties/save">
            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
            <input type="hidden" name="id" value="<?= esc($f['id'] ?? 0) ?>">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" placeholder="Faculty name" value="<?= esc($f['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Code</label>
                <input name="code" class="form-control" placeholder="Short code (optional)" value="<?= esc($f['code'] ?? '') ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Departments (optional)</label>
                <textarea name="departments" class="form-control" rows="3" placeholder="Enter department names, one per line&#10;e.g. Department of Physics&#10;Department of Chemistry"><?php if (isset($departments_text)) echo esc($departments_text); ?></textarea>
                <small class="text-muted">Each non-empty line will be saved as a department under this faculty.</small>
            </div>

            <div class="d-flex justify-content-end">
                <a href="/admin/faculties" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-theme-primary">Save</button>
            </div>
        </form>
    </div>
</div>