<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">User Information</h5>
            <small class="text-muted">Manage system users and their information.</small>
        </div>
        <div>
            <a href="/admin/users/edit/0" class="btn btn-sm btn-theme-primary">Create User</a>
        </div>
    </div>
    <div class="card-body p-3">
        
        <form method="get" action="/admin/users" class="mb-3">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="input-group">
                        <input name="q" class="form-control" placeholder="Search name, email or staff ID" value="<?= esc($q ?? '') ?>">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All roles</option>
                        <?php foreach ($roles ?? [] as $r): ?>
                            <option value="<?= esc($r) ?>" <?= (isset($roleFilter) && $roleFilter === $r) ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="faculty" class="form-select">
                        <option value="">All faculties</option>
                        <?php foreach ($faculties ?? [] as $f): if (empty($f)) continue; ?>
                            <option value="<?= esc($f) ?>" <?= (isset($facultyFilter) && $facultyFilter === $f) ? 'selected' : '' ?>><?= esc($f) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>

        <?php if (empty($users)): ?>
            <div class="p-4 text-center text-muted">No users found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Staff ID</th>
                            <th>Faculty</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= esc($u['name']) ?></td>
                                <td><?= esc($u['staff_id'] ?? '') ?></td>
                                <td><?= esc($u['faculty'] ?? '') ?></td>
                                <td><?= !empty($u['password']) ? 'Set' : 'Not set' ?></td>
                                <td><?= esc($u['role'] ?? '') ?></td>
                                <td class="text-end">
                                    <a href="/admin/users/edit/<?= $u['id'] ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                                    <form method="post" action="/admin/users/delete/<?= $u['id'] ?>" id="delete-form-<?= $u['id'] ?>" class="d-inline">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-user-name="<?= esc($u['name']) ?>" data-form-id="delete-form-<?= $u['id'] ?>">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (isset($pager) && $pager): ?>
            <style>
                .pg-circle {
                    width: 36px;
                    height: 36px;
                    padding: 0;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                }
                .pg-circle i { font-size: 1rem; }
            </style>
            <div class="mt-3 d-flex justify-content-end">
                <?php $pg = $pager->getDetails('users'); $prev = $pg['previous'] ?? null; $next = $pg['next'] ?? null; ?>
                <nav aria-label="Users pages">
                    <ul class="pagination mb-0">
                        <?php if ($prev): ?>
                            <li class="page-item">
                                <a class="page-link pg-circle" href="<?= esc($prev) ?>" aria-label="Previous">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <span class="page-link pg-circle"><i class="bi bi-chevron-left"></i></span>
                            </li>
                        <?php endif; ?>

                        <?php if ($next): ?>
                            <li class="page-item ms-2">
                                <a class="page-link pg-circle" href="<?= esc($next) ?>" aria-label="Next">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item ms-2 disabled">
                                <span class="page-link pg-circle"><i class="bi bi-chevron-right"></i></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
        
        <!-- Delete confirmation modal -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="confirm-delete-message">Are you sure you want to delete this user?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirm-delete-button" class="btn btn-danger">Yes, delete</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function(){
                var confirmModal = document.getElementById('confirmDeleteModal');
                var confirmMsg = document.getElementById('confirm-delete-message');
                var confirmBtn = document.getElementById('confirm-delete-button');
                var formToSubmit = null;

                if (confirmModal) {
                    confirmModal.addEventListener('show.bs.modal', function (event) {
                        var button = event.relatedTarget;
                        var userName = button.getAttribute('data-user-name') || 'this user';
                        var formId = button.getAttribute('data-form-id');
                        formToSubmit = document.getElementById(formId);
                        confirmMsg.textContent = 'Are you sure you want to delete ' + userName + '?';
                    });

                    confirmBtn.addEventListener('click', function () {
                        if (formToSubmit) {
                            formToSubmit.submit();
                        }
                    });
                }
            })();
        </script>
    </div>
</div>
