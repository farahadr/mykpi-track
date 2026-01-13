<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">
                <?= ($row['id'] ?? 0) ? 'Edit KPI Promotion Criteria' : 'Create KPI Promotion Criteria' ?>
            </h5>
            <small class="text-muted">Fill in KPI thresholds for this grade, track, and discipline.</small>
        </div>
    </div>
    <div class="card-body">
        <form method="post" action="/admin/kpi-criteria/save">
            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
            <input type="hidden" name="id" value="<?= esc($row['id'] ?? 0) ?>">

            <!-- Basic Information -->
            <h6 class="mb-3 fw-semibold text-muted">Basic Information</h6>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Promotion Target</label>
                    <input type="text" name="promotion_target" class="form-control" value="<?= esc($row['promotion_target'] ?? '') ?>" placeholder="DS54" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Track (Trek 1)</label>
                    <input type="text" name="track" class="form-control" value="<?= esc($row['track'] ?? '') ?>" placeholder="Trek 1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Discipline</label>
                    <select name="discipline" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="S&T" <?= (isset($row['discipline']) && $row['discipline'] === 'S&T') ? 'selected' : '' ?>>S&amp;T</option>
                        <option value="SS" <?= (isset($row['discipline']) && $row['discipline'] === 'SS') ? 'selected' : '' ?>>SS</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Track Name</label>
                    <input type="text" name="track_name" class="form-control" value="<?= esc($row['track_name'] ?? '') ?>" placeholder="Academic Track">
                </div>

            </div>

            <!-- Research & Publication Metrics -->
            <h6 class="mb-3 mt-2 fw-semibold text-muted">Research &amp; Publication Metrics</h6>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Min Grants</label>
                    <input type="number" name="min_grants" class="form-control" value="<?= esc($row['min_grants'] ?? 0) ?>" min="0" placeholder="2">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Grant Types</label>
                    <input type="text" name="grant_types" class="form-control" value="<?= esc($row['grant_types'] ?? '') ?>" placeholder="IL+ID/L">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Grant Value (RM)</label>
                    <input type="number" name="min_grant_value" class="form-control" value="<?= esc($row['min_grant_value'] ?? 0) ?>" min="0" placeholder="75000">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Scopus Pubs</label>
                    <input type="number" name="min_scopus_pubs" class="form-control" value="<?= esc($row['min_scopus_pubs'] ?? 0) ?>" min="0" placeholder="8">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Min Corresponding Author</label>
                    <input type="number" name="min_corresponding_author" class="form-control" value="<?= esc($row['min_corresponding_author'] ?? 0) ?>" min="0" placeholder="e4">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Q1-Q4</label>
                    <input type="number" name="min_q1_q4" class="form-control" value="<?= esc($row['min_q1_q4'] ?? 0) ?>" min="0" placeholder="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Field Relevance</label>
                    <input type="number" step="0.01" name="min_field_relevance" class="form-control" value="<?= esc($row['min_field_relevance'] ?? 0) ?>" min="0" placeholder="0.60">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Citations</label>
                    <input type="number" name="min_citations" class="form-control" value="<?= esc($row['min_citations'] ?? 0) ?>" min="0" placeholder="40">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Min H-Index</label>
                    <input type="number" name="min_h_index" class="form-control" value="<?= esc($row['min_h_index'] ?? 0) ?>" min="0" placeholder="4">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Consultations</label>
                    <input type="number" name="min_consultations" class="form-control" value="<?= esc($row['min_consultations'] ?? 0) ?>" min="0" placeholder="3">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Consultation Value (RM)</label>
                    <input type="number" name="consultation_value" class="form-control" value="<?= esc($row['consultation_value'] ?? 0) ?>" min="0" placeholder="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Supervision Points</label>
                    <input type="number" name="supervision_points" class="form-control" value="<?= esc($row['supervision_points'] ?? 0) ?>" min="0" placeholder="15">
                </div>

            </div>

            <!-- Teaching & Service -->
            <h6 class="mb-3 mt-2 fw-semibold text-muted">Teaching &amp; Service</h6>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Min PhD Graduated</label>
                    <input type="number" name="min_phd_graduated" class="form-control" value="<?= esc($row['min_phd_graduated'] ?? 0) ?>" min="0" placeholder="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Teaching Load</label>
                    <input type="text" name="teaching_load" class="form-control" value="<?= esc($row['teaching_load'] ?? '') ?>" placeholder="6">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Admin Role Required</label>
                    <select name="admin_role_required" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="Yes" <?= (isset($row['admin_role_required']) && $row['admin_role_required'] === 'Yes') ? 'selected' : '' ?>>Yes</option>
                        <option value="No" <?= (isset($row['admin_role_required']) && $row['admin_role_required'] === 'No') ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">CPD Completed</label>
                    <select name="cpd_completed" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="Yes" <?= (isset($row['cpd_completed']) && $row['cpd_completed'] === 'Yes') ? 'selected' : '' ?>>Yes</option>
                        <option value="No" <?= (isset($row['cpd_completed']) && $row['cpd_completed'] === 'No') ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Years in Grade</label>
                    <input type="number" name="years_in_grade" class="form-control" value="<?= esc($row['years_in_grade'] ?? 0) ?>" min="0" placeholder="e.g., 5">
                </div>

            </div>

            <!-- Special Criteria -->
            <h6 class="mb-2 mt-2 fw-semibold text-muted">Special Criteria</h6>
            <div class="row g-3">
                <div class="col-12">
                    <textarea name="special_criteria" class="form-control" rows="4" placeholder="Enter any special criteria or notes here..."><?= esc($row['special_criteria'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="/admin/kpi-criteria" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
