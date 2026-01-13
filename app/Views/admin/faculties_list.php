<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Faculties</h5>
            <small class="text-muted">Manage faculties.</small>
        </div>
        <div>
            <a href="/admin/faculties/edit/0" class="btn btn-sm btn-theme-primary">Create Faculty</a>
        </div>
    </div>
    <div class="card-body p-3">
        <?php if (empty($faculties)): ?>
            <div class="p-4 text-center text-muted">No faculties found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Faculty</th>
                            <th>Code</th>
                            <th>Departments</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($faculties as $f): ?>
                            <?php $depts = $departments_by_faculty[$f['id']] ?? []; ?>
                            <tr>
                                <td><?= esc($f['name']) ?></td>
                                <td><?= esc($f['code'] ?? '') ?></td>
                                <td>
                                    <?php if (empty($depts)): ?>
                                        <span class="text-muted small">No departments</span>
                                    <?php else: ?>
                                        <?php foreach ($depts as $d): ?>
                                            <span class="badge bg-light text-dark border d-block mb-1"><?= esc($d['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="/admin/faculties/edit/<?= $f['id'] ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                                    <form method="post" action="/admin/faculties/delete/<?= $f['id'] ?>" class="d-inline" id="del-fac-<?= $f['id'] ?>">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Delete faculty <?= esc($f['name']) ?>?')) document.getElementById('del-fac-<?= $f['id'] ?>').submit();">Delete</button>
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
``` 