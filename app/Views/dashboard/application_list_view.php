<div class="container-fluid py-4">
    <div class="d-flex justify-content-end align-items-center mb-4">
        <a href="<?= site_url('document/record-validation') ?>" class="btn btn-success">
            <i class="bi bi-check2-circle me-1"></i>
            Apply for Record Validation
        </a>
    </div>

    <div class="row g-4">
        <!-- Record Validation History -->
        <div class="col-12">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Record Validation History</h5>
                        <small class="text-muted">All requests you have submitted</small>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($validationHistory)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 25%">Apply Date</th>
                                        <th style="width: 20%">Status</th>
                                        <th style="width: 25%">Endorsed / Rejected</th>
                                        <th style="width: 30%">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($validationHistory as $row): ?>
                                        <tr>
                                            <td><?= esc($row['applied_at'] ?? $row['created_at']) ?></td>
                                            <td>
                                                <?php
                                                    $status = $row['status'] ?? 'applied';
                                                    $badgeClass = 'secondary';
                                                    if ($status === 'applied') {
                                                        $badgeClass = 'primary';
                                                    } elseif ($status === 'endorsed') {
                                                        $badgeClass = 'success';
                                                    } elseif ($status === 'rejected') {
                                                        $badgeClass = 'danger';
                                                    }
                                                ?>
                                                <span class="badge bg-<?= $badgeClass ?> text-uppercase small">
                                                    <?= esc($status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($row['endorsed_at'])): ?>
                                                    <span class="text-success small">Endorsed: <?= esc($row['endorsed_at']) ?></span>
                                                <?php elseif (!empty($row['rejected_at'])): ?>
                                                    <span class="text-danger small">Rejected: <?= esc($row['rejected_at']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="small text-muted">
                                                <?= esc($row['remarks'] ?? '-') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No apply for record validation yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Promotion Success History -->
        <div class="col-12">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Promotion Success History</h5>
                        <small class="text-muted">Past successful promotion applications</small>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($promotionHistory)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 25%">Submission Date</th>
                                        <th style="width: 20%">Status</th>
                                        <th style="width: 25%">Dean Approved</th>
                                        <th style="width: 25%">HR Approved</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($promotionHistory as $row): ?>
                                        <tr>
                                            <td><?= esc($row['created_at'] ?? '-') ?></td>
                                            <td>
                                                <span class="badge bg-success text-uppercase small">Success</span>
                                            </td>
                                            <td>
                                                <?php if (!empty($row['dean_decision_date'])): ?>
                                                    <span class="text-success small"><?= esc($row['dean_decision_date']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($row['hr_decision_date'])): ?>
                                                    <span class="text-success small"><?= esc($row['hr_decision_date']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No successful promotion applications yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
