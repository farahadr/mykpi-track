<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Disciplines</h5>
            <small class="text-muted">Manage disciplines.</small>
        </div>
        <div>
            <a href="/admin/disciplines/edit/0" class="btn btn-sm btn-theme-primary">Create Discipline</a>
        </div>
    </div>
    <div class="card-body p-3">
        <?php if (empty($disciplines)): ?>
            <div class="p-4 text-center text-muted">No disciplines found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Discipline</th>
                            <th>Code</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($disciplines as $r): ?>
                            <tr>
                                <td><?= esc($r['name']) ?></td>
                                <td><?= esc($r['code'] ?? '') ?></td>
                                <td class="text-end">
                                    <a href="/admin/disciplines/edit/<?= $r['id'] ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                                    <form method="post" action="/admin/disciplines/delete/<?= $r['id'] ?>" class="d-inline" id="del-d-<?= $r['id'] ?>">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Delete <?= esc($r['name']) ?>?')) document.getElementById('del-d-<?= $r['id'] ?>').submit();">Delete</button>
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