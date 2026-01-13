<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">KPI Promotion Criteria</h5>
            <small class="text-muted">Manage KPI promotion thresholds by grade, track, and discipline.</small>
        </div>
        <div>
            <a href="/admin/kpi-criteria/edit/0" class="btn btn-sm btn-success">
                Create Criteria
            </a>
        </div>
    </div>
    <div class="card-body p-3">
        <?php if (empty($criteria)): ?>
            <div class="p-4 text-center text-muted">No KPI promotion criteria found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0 align-middle text-center">
                    <thead class="table-light text-center">
                        <tr>
                            <th>ID</th>
                            <th>Promotion Target</th>
                            <th>Track</th>
                            <th>Discipline</th>
                            <th>Track Name</th>
                            <th>Special Criteria</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($criteria as $row): ?>
                            <tr>
                                <td><?= esc($row['id']) ?></td>
                                <td><?= esc($row['promotion_target']) ?></td>
                                <td><?= esc($row['track']) ?></td>
                                <td><?= esc($row['discipline'] ?? '') ?></td>
                                <td><?= esc($row['track_name'] ?? '') ?></td>
                                <td>
                                    <?php $sc = $row['special_criteria'] ?? ''; ?>
                                    <span class="d-inline-block text-truncate" style="max-width: 380px;">
                                        <?= esc(strlen($sc) > 120 ? substr($sc, 0, 120) . '...' : $sc) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-info me-1" data-bs-toggle="modal" data-bs-target="#kpiModal-<?= $row['id'] ?>">View</button>
                                    <a href="/admin/kpi-criteria/edit/<?= $row['id'] ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                                    <form method="post" action="/admin/kpi-criteria/delete/<?= $row['id'] ?>" class="d-inline" id="del-kpi-<?= $row['id'] ?>">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Delete KPI criteria ID <?= esc($row['id']) ?>?')) document.getElementById('del-kpi-<?= $row['id'] ?>').submit();">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Detail Modal -->
                            <div class="modal fade" id="kpiModal-<?= $row['id'] ?>" tabindex="-1" aria-labelledby="kpiModalLabel-<?= $row['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="kpiModalLabel-<?= $row['id'] ?>">KPI Criteria Details (ID <?= esc($row['id']) ?>)</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <div class="row g-2">
                                                <div class="col-md-6"><strong>Promotion Target:</strong> <?= esc($row['promotion_target']) ?></div>
                                                <div class="col-md-6"><strong>Track:</strong> <?= esc($row['track']) ?></div>
                                                <div class="col-md-6"><strong>Discipline:</strong> <?= esc($row['discipline'] ?? '') ?></div>
                                                <div class="col-md-6"><strong>Track Name:</strong> <?= esc($row['track_name'] ?? '') ?></div>
                                            </div>
                                            <hr class="my-2">
                                            <div class="row g-2">
                                                <div class="col-md-6"><strong>Min Grants:</strong> <?= esc($row['min_grants']) ?></div>
                                                <div class="col-md-6"><strong>Grant Types:</strong> <?= esc($row['grant_types'] ?? '') ?></div>
                                                <div class="col-md-6"><strong>Min Grant Value (RM):</strong> <?= esc($row['min_grant_value']) ?></div>
                                                <div class="col-md-6"><strong>Min Scopus Pubs:</strong> <?= esc($row['min_scopus_pubs']) ?></div>
                                                <div class="col-md-6"><strong>Min Corresponding Author:</strong> <?= esc($row['min_corresponding_author']) ?></div>
                                                <div class="col-md-6"><strong>Min Q1-Q4:</strong> <?= esc($row['min_q1_q4']) ?></div>
                                                <div class="col-md-6"><strong>Min Field Relevance:</strong> <?= esc($row['min_field_relevance']) ?></div>
                                                <div class="col-md-6"><strong>Min Citations:</strong> <?= esc($row['min_citations']) ?></div>
                                                <div class="col-md-6"><strong>Min H-Index:</strong> <?= esc($row['min_h_index']) ?></div>
                                                <div class="col-md-6"><strong>Min Consultations:</strong> <?= esc($row['min_consultations']) ?></div>
                                                <div class="col-md-6"><strong>Consultation Value (RM):</strong> <?= esc($row['consultation_value']) ?></div>
                                                <div class="col-md-6"><strong>Supervision Points:</strong> <?= esc($row['supervision_points']) ?></div>
                                                <div class="col-md-6"><strong>Min PhD Graduated:</strong> <?= esc($row['min_phd_graduated']) ?></div>
                                                <div class="col-md-6"><strong>Teaching Load:</strong> <?= esc($row['teaching_load']) ?></div>
                                                <div class="col-md-6"><strong>Admin Role Required:</strong> <?= esc($row['admin_role_required']) ?></div>
                                                <div class="col-md-6"><strong>CPD Completed:</strong> <?= esc($row['cpd_completed']) ?></div>
                                                <div class="col-md-6"><strong>Years in Grade:</strong> <?= esc($row['years_in_grade']) ?></div>
                                            </div>
                                            <hr class="my-2">
                                            <div class="mb-1">
                                                <strong>Special Criteria:</strong>
                                                <div class="mt-1 border rounded p-2 bg-light small"><?= nl2br(esc($row['special_criteria'] ?? '')) ?></div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0" style="background:#fff4e6;">
            <div class="card-body py-3 px-4">
                <h6 class="mb-2 fw-bold">Notes</h6>
                <p class="mb-1 small">S&amp;T : Science and Technology</p>
                <p class="mb-0 small">SS : Social Science</p>
            </div>
        </div>
    </div>
</div>
