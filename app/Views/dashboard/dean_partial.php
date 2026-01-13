<div class="row">

    <div class="col-lg-8">
        
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-2">
                <h5 class="mb-0 text-primary"><i class="bi bi-hourglass-split me-2"></i>Pending Applications</h5>
                <small class="text-muted">Applicants waiting for your review.</small>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pending_applications)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>
                        <p class="mb-0">No pending applications. You're all caught up!</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($pending_applications as $app): ?>
                            <a href="/application/document?user_id=<?= $app['user_id'] ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <strong class="text-dark"><?= esc($app['name']) ?></strong>
                                    <div class="small text-muted">Staff ID: <?= esc($app['staff_id']) ?></div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark mb-1">Pending Review</span>
                                    <div class="small text-muted"><?= date('d M Y', strtotime($app['submitted_at'])) ?></div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-2">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Approval History</h5>
                <small class="text-muted">Applications you have already processed.</small>
                <!-- DEBUG -->
                <div class="small text-muted mt-2" style="font-size: 10px;">
                    Faculty Filter: <?= session()->get('faculty') ?? 'NOT SET' ?> | Records: <?= count($history_applications ?? []) ?>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($history_applications)): ?>
                    <div class="p-4 text-center text-muted">
                        <p class="mb-0">No history found.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Name</th>
                                    <th>Decision Date</th>
                                    <th>Current Status</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history_applications as $hist): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold"><?= esc($hist['name']) ?></div>
                                            <small class="text-muted"><?= esc($hist['staff_id']) ?></small>
                                        </td>
                                        <td>
                                            <?php if($hist['dean_decision_date']): ?>
                                                <?= date('d M Y', strtotime($hist['dean_decision_date'])) ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $status = $hist['status'];
                                            $badgeClass = 'bg-secondary';
                                            $statusText = 'Unknown';

                                            if ($status == 'rejected') {
                                                $badgeClass = 'bg-danger';
                                                $statusText = 'Rejected';
                                            } elseif (in_array($status, ['pending_hr', 'pending_committee', 'approved'])) {
                                                $badgeClass = 'bg-success';
                                                $statusText = 'Approved (Sent to HR)';
                                            }
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td>
                                            <a href="/application/document?user_id=<?= $hist['user_id'] ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Submitted Applications by Department and Grade</h5>
                <small class="text-muted">Breakdown by department and grade</small>
            </div>
            <div class="card-body">
                <canvas id="deptGradeBarChart" style="max-height: 360px;"></canvas>
                <?php $hasDeptData = !empty($deptGradeLabels ?? []); ?>
                <?php if (!$hasDeptData): ?>
                    <div class="text-center text-muted mt-3">No department data available for your faculty.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptLabels = <?= json_encode($deptGradeLabels ?? []) ?>;
        const deptSeries = <?= json_encode($deptGradeSeries ?? ['DS54'=>[], 'VK7'=>[]]) ?>;
        // Stacked horizontal bar chart: applicants by department & grade
        const deptCanvas = document.getElementById('deptGradeBarChart');
        if (deptCanvas && Array.isArray(deptLabels) && deptLabels.length > 0) {
            // Dynamically scale canvas height based on number of
            // departments so each row has generous spacing.
            const baseHeight = 260;
            const perDept = 32; // px per department row
            const targetHeight = Math.max(baseHeight, perDept * deptLabels.length);
            deptCanvas.style.height = targetHeight + 'px';

            const deptCtx = deptCanvas.getContext('2d');
            const deptDatasets = [];

            const gradeColors = {
                DS54: '#f6ad55', // same amber as donut
                VK7:  '#34d399', // same emerald as donut
            };

            ['DS54', 'VK7'].forEach((gradeKey) => {
                const values = deptSeries[gradeKey] || [];
                const hasAny = values.some(v => v > 0);
                if (!hasAny) return;

                deptDatasets.push({
                    label: gradeKey,
                    data: values,
                    backgroundColor: gradeColors[gradeKey] || '#6c757d',
                    borderWidth: 1,
                    borderColor: '#ffffff',
                });
            });

            if (deptDatasets.length > 0) {
                new Chart(deptCtx, {
                    type: 'bar',
                    data: {
                        labels: deptLabels,
                        datasets: deptDatasets,
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        // Horizontal bars with thick rows for better readability
                        indexAxis: 'y',
                        scales: {
                            x: {
                                stacked: true,
                                beginAtZero: true,
                                ticks: { precision: 0 },
                            },
                            y: {
                                stacked: true,
                                ticks: {
                                    autoSkip: false,
                                    callback: function(value, index, ticks) {
                                        const label = this.getLabelForValue(value) || '';
                                        const parts = label.split('Department of ');
                                        if (parts.length > 1) {
                                            // Put "Department of" on first line, rest on second
                                            return ['Department of', parts[1]];
                                        }
                                        return label;
                                    },
                                },
                            },
                        },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.dataset.label || '';
                                        const value = (context.parsed && typeof context.parsed.x !== 'undefined')
                                            ? context.parsed.x
                                            : (context.parsed && typeof context.parsed.y !== 'undefined'
                                                ? context.parsed.y
                                                : 0);
                                        return `${label}: ${value} application(s)`;
                                    },
                                },
                            },
                        },
                    },
                });
            }
        }
    });
</script>