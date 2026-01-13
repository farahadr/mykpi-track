<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Application Overview by Faculty</h5>
            </div>
            <div class="card-body">
                <canvas id="facultyChart" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mt-3 mt-lg-0">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Application Overview by Grade</h5>
            </div>
            <div class="card-body">
                <canvas id="gradeChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Filter by Faculty</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="/dashboard" class="list-group-item list-group-item-action <?= empty($selected_faculty) ? 'active' : '' ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>All Faculties</span>
                        <span class="badge bg-secondary rounded-pill"><?= $total_applicants ?></span>
                    </div>
                </a>
                
                <?php foreach ($faculty_mapping as $fullName => $shortName): ?>
                    <?php $count = (int)($faculty_stats[$fullName] ?? 0); ?>
                    <?php if ($count <= 0) continue; ?>
                    <a href="/dashboard?faculty=<?= urlencode($fullName) ?>" 
                       class="list-group-item list-group-item-action <?= ($selected_faculty == $fullName) ? 'active' : '' ?>"
                       title="<?= esc($fullName) ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= esc($shortName) ?></strong>
                            </div>
                            <span class="badge bg-light text-dark rounded-pill"><?= $count ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Applicant List</h5>
                <small class="text-muted">
                    <?php 
                        if ($selected_faculty) {
                            // Display the Short Name if a faculty is selected
                            echo 'Filtering by: ' . esc($faculty_mapping[$selected_faculty] ?? $selected_faculty);
                        } else {
                            echo 'Showing all applicants';
                        }
                    ?>
                </small>
            </div>
            <div class="card-body p-0">
                <?php if (empty($hr_applicants)): ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-people fs-1 d-block mb-3"></i>
                        <p>No applicants found for this selection.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Name / Staff ID</th>
                                    <th>Faculty</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hr_applicants as $app): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold"><?= esc($app['name']) ?></div>
                                            <small class="text-muted"><?= esc($app['staff_id']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-secondary border">
                                                <?= esc($faculty_mapping[$app['faculty']] ?? 'Unknown') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                                $status = $app['status'];
                                                $badge = 'bg-secondary';
                                                if($status == 'pending_hr') $badge = 'bg-warning text-dark';
                                                if($status == 'approved' || $status == 'pending_committee') $badge = 'bg-success';
                                                if($status == 'rejected') $badge = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $badge ?>"><?= ucfirst(str_replace('_', ' ', $status)) ?></span>
                                        </td>
                                        <td>
                                            <a href="/application/document?user_id=<?= $app['user_id'] ?>" class="btn btn-sm btn-outline-primary">
                                                View <i class="bi bi-arrow-right"></i>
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
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('facultyChart').getContext('2d');

        <?php
            // Build chart labels & data only for faculties that have at least
            // one applicant, so the bars are not squeezed among many zeroes.
            $chartLabels = [];
            $chartData   = [];
            $tooltipMap  = [];

            // Force standard short codes regardless of DB content so
            // the chart always shows FKMT, FTV, etc.
            $shortCodeOverrides = [
                'Faculty of Languages and Communications UPSI'               => 'FBK',
                'Faculty of Computing and Meta-Technology UPSI'             => 'FKMT',
                'Faculty of Human Development UPSI'                         => 'FPM',
                'Faculty of Sciences and Mathematics UPSI'                  => 'FSM',
                'Faculty of Management and Economics UPSI'                  => 'FPE',
                'Faculty of Human Sciences UPSI'                            => 'FSK',
                'Faculty of Art, Sustainability and Creative Industry UPSI' => 'FSKIK',
                'Faculty of Music and Performing Arts UPSI'                 => 'FMSP',
                'Faculty of Sports Sciences and Coaching UPSI'              => 'FSSK',
                'Faculty of Technical and Vocational UPSI'                  => 'FTV',
            ];
            // Aggregate by short code to avoid duplicate bars when the
            // same short code is produced by multiple slightly different
            // full faculty names (e.g., with/without trailing "UPSI").
            $shortAggregate = [];
            foreach ($faculty_stats as $fullName => $count) {
                if ((int)$count <= 0) {
                    continue;
                }

                $baseName = preg_replace('/\s*UPSI$/', '', (string)$fullName);
                if (isset($shortCodeOverrides[$fullName])) {
                    $short = $shortCodeOverrides[$fullName];
                } elseif (isset($faculty_mapping[$fullName])) {
                    $short = $faculty_mapping[$fullName];
                } elseif (isset($faculty_mapping[$baseName])) {
                    $short = $faculty_mapping[$baseName];
                } else {
                    $short = $fullName; // fallback
                }

                if (!isset($shortAggregate[$short])) {
                    $shortAggregate[$short] = ['count' => 0, 'fullNames' => []];
                }
                $shortAggregate[$short]['count'] += (int)$count;
                if (!in_array($fullName, $shortAggregate[$short]['fullNames'], true)) {
                    $shortAggregate[$short]['fullNames'][] = $fullName;
                }
            }

            foreach ($shortAggregate as $short => $info) {
                $chartLabels[] = $short;
                $chartData[]   = (int)$info['count'];
                // If multiple full names map to the same short, join them
                // for the tooltip so users can see both sources.
                $tooltipMap[$short] = implode(' / ', $info['fullNames']);
            }

            // Fallback: if somehow all are zero, keep the original mapping so
            // the chart still renders (all zeroes).
            if (empty($chartLabels)) {
                foreach ($faculty_mapping as $fullName => $shortFromMap) {
                    if (isset($shortCodeOverrides[$fullName])) {
                        $short = $shortCodeOverrides[$fullName];
                    } else {
                        $short = $shortFromMap;
                    }

                    $chartLabels[] = $short;
                    $chartData[]   = (int)($faculty_stats[$fullName] ?? 0);
                    $tooltipMap[$short] = $fullName;
                }
            }
        ?>

        const labels = <?= json_encode($chartLabels) ?>;
        const dataPoints = <?= json_encode($chartData) ?>;
        const tooltipMap = <?= json_encode($tooltipMap) ?>;

        // Simple color generator
        const backgroundColors = [
            'rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)', 
            'rgba(75, 192, 192, 0.6)', 'rgba(153, 102, 255, 0.6)', 'rgba(255, 159, 64, 0.6)',
            'rgba(199, 199, 199, 0.6)', 'rgba(83, 102, 255, 0.6)', 'rgba(40, 159, 64, 0.6)',
            'rgba(255, 99, 71, 0.6)'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Applicants',
                    data: dataPoints,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(c => c.replace('0.6', '1')),
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { left: 0, right: 0, top: 10, bottom: 0 }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1 },
                        grid: { display: true, drawBorder: false }
                    },
                    x: { 
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 0,
                            minRotation: 0
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            // Show full faculty name on hover
                            title: function(context) {
                                if (!context || !context.length) return '';
                                const label = context[0].label || '';
                                return tooltipMap[label] || label;
                            }
                        }
                    }
                }
            }
        });

        // Grade chart (bar) — DS54, VK7
        const gctx = document.getElementById('gradeChart').getContext('2d');
        const hrGrade = <?= json_encode($hr_gradeData ?? ['DS54'=>0,'VK7'=>0]) ?>;
        const gradeLabels = ['DS54','VK7'];
        const gradeValues = [
            parseInt(hrGrade.DS54 || 0, 10),
            parseInt(hrGrade.VK7 || 0, 10),
        ];
        const gradeColors = [
            'rgba(246, 173, 85, 0.75)', // DS54 amber
            'rgba(52, 211, 153, 0.75)'  // VK7 emerald
        ];
        new Chart(gctx, {
            type: 'bar',
            data: {
                labels: gradeLabels,
                datasets: [{
                    label: 'Applicants',
                    data: gradeValues,
                    backgroundColor: gradeColors,
                    borderColor: gradeColors.map(c => c.replace('0.6', '1')),
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { display: true, drawBorder: false } },
                    x: { grid: { display: false, drawBorder: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>