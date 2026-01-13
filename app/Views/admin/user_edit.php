<div class="card shadow-sm">
    <div class="card-header bg-white">
        <?php $u = $userRow ?? null; $isNew = empty($u['id']) || $u['id']==0; ?>
        <h5 class="mb-0"><?= $isNew ? 'Create User' : 'Edit User' ?></h5>
        <small class="text-muted"><?= $isNew ? 'Create a new user account.' : "Modify the user's information or password." ?></small>
    </div>
    <div class="card-body">
        
        <form method="post" action="/admin/users/save">
            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
            <input type="hidden" name="id" value="<?= esc($u['id'] ?? 0) ?>">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" placeholder="Full name" value="<?= esc($u['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Staff ID</label>
                <input name="staff_id" class="form-control" placeholder="A12345" value="<?= esc($u['staff_id'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" placeholder="user@example.edu.my" value="<?= esc($u['email'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><?= $isNew ? 'Password' : 'Reset Password (leave blank to keep current)' ?></label>
                <input name="password" type="password" class="form-control" placeholder="At least 8 characters" minlength="8" <?= $isNew ? 'required' : '' ?>>
                <?php if (!$isNew): ?>
                    <small class="text-muted">Enter a new password here to reset this user's login. If you leave it empty, the existing password will stay unchanged.</small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= esc($r) ?>" <?= (isset($u['role']) && $u['role'] === $r) ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Faculty</label>
                <select id="faculty" name="faculty" class="form-select">
                    <option value="">-- Select faculty --</option>
                    <?php foreach ($faculties as $f): ?>
                        <option value="<?= esc($f) ?>" <?= (isset($u['faculty']) && $u['faculty'] === $f) ? 'selected' : '' ?>><?= esc($f) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3" id="department-row" style="display: <?= !empty($u['faculty']) ? 'block' : 'none' ?>;">
                <label class="form-label">Department</label>
                <select id="department" name="department" class="form-select">
                    <option value="">-- Select department --</option>
                </select>
            </div>

            <div class="d-flex justify-content-end">
                <a href="/admin/users" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-theme-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function(){
        const mapping = <?= json_encode($faculty_departments ?? []) ?>;
        const facultyEl = document.getElementById('faculty');
        const deptRow = document.getElementById('department-row');
        const deptEl = document.getElementById('department');
        const selectedFaculty = facultyEl ? facultyEl.value : '';
        const selectedDept = <?= json_encode($u['department'] ?? '') ?>;

        function populateDepartments(fac) {
            while (deptEl.firstChild) deptEl.removeChild(deptEl.firstChild);
            const empty = document.createElement('option');
            empty.value = '';
            empty.textContent = '-- Select department --';
            deptEl.appendChild(empty);
            if (!fac || !mapping[fac]) return;
            mapping[fac].forEach(function(d){
                const opt = document.createElement('option');
                opt.value = d;
                opt.textContent = d;
                if (d === selectedDept) opt.selected = true;
                deptEl.appendChild(opt);
            });
        }

        if (facultyEl) {
            facultyEl.addEventListener('change', function(){
                const v = this.value;
                if (!v) {
                    deptRow.style.display = 'none';
                    deptEl.value = '';
                } else {
                    populateDepartments(v);
                    deptRow.style.display = 'block';
                }
            });
            
            if (selectedFaculty) {
                populateDepartments(selectedFaculty);
                deptRow.style.display = 'block';
            }
        }
    })();
</script>
