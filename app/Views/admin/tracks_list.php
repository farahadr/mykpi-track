<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Tracks</h5>
            <small class="text-muted">Manage tracks.</small>
        </div>
        <div>
            <a href="/admin/tracks/edit/0" class="btn btn-sm btn-theme-primary">Create Track</a>
        </div>
    </div>
    <div class="card-body p-3">
        <?php if (empty($tracks)): ?>
            <div class="p-4 text-center text-muted">No tracks found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Track</th>
                            <th>Code</th>
                            <th>Grade</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tracks as $r): ?>
                            <tr>
                                <td><?= esc($r['name']) ?></td>
                                <td><?= esc($r['code'] ?? '') ?></td>
                                <td><?= esc($r['grade'] ?? '') ?></td>
                                <td class="text-end">
                                    <a href="/admin/tracks/edit/<?= $r['id'] ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                                    <form method="post" action="/admin/tracks/delete/<?= $r['id'] ?>" class="d-inline" id="del-t-<?= $r['id'] ?>">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Delete <?= esc($r['name']) ?>?')) document.getElementById('del-t-<?= $r['id'] ?>').submit();">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>