<style>
    .stat-card {
        border-radius: 1rem;
        min-height: 100px;
        display: flex;
        align-items: center;
        padding: 1.6rem 1.6rem;
        color: #222;
        box-shadow: 0 6px 18px rgba(13,110,253,0.06);
    }
    .stat-card .icon { font-size: 3.6rem; opacity: 0.98; }
    .stat-card .count { font-size: 3.8rem; font-weight: 900; margin: 0; letter-spacing: -0.02em; text-shadow: 0 2px 6px rgba(0,0,0,0.04); }
    .stat-card .label { font-size: 1.05rem; color: rgba(0,0,0,0.55); font-weight:700; text-transform:uppercase; letter-spacing:0.06em; }
    .stat-card.lecturers { background: linear-gradient(135deg,#e8f0ff,#d7e7ff); color: #0d6efd; }
    .stat-card.deans { background: linear-gradient(135deg,#eafdf0,#dff9e3); color: #198754; }
    .stat-card.hr { background: linear-gradient(135deg,#fff7ea,#fff0d6); color: #fd7e14; }
    .stat-card.admin { background: linear-gradient(135deg,#e8fbff,#d7f3ff); color: #0dcaf0; }

    /* Color the main number and icon to match role theme */
    .stat-card.lecturers .count, .stat-card.lecturers .icon { color: #0d6efd; }
    .stat-card.deans .count, .stat-card.deans .icon { color: #198754; }
    .stat-card.hr .count, .stat-card.hr .icon { color: #fd7e14; }
    .stat-card.admin .count, .stat-card.admin .icon { color: #0dcaf0; }
    .clickable-card { transition: transform .18s ease, box-shadow .18s ease; }
    .clickable-card:hover { transform: translateY(-8px); box-shadow: 0 10px 30px rgba(0,0,0,0.12); }
    @media (max-width: 992px) { .stat-card { min-height: 160px; padding: 1rem 1rem; } .stat-card .count { font-size: 2.4rem; } }
    @media (max-width: 576px) { .stat-card { min-height: 120px; padding: .75rem; } .stat-card .count { font-size: 1.8rem; } }
</style>

<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm h-100 clickable-card" data-href="/admin/users?role=lecturer" role="button">
            <div class="card-body stat-card lecturers w-100 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">Lecturers</div>
                    <h4 class="count"><?= (int)($admin_user_counts['lecturer'] ?? 0) ?></h4>
                </div>
                <div class="text-end">
                    <i class="bi bi-people icon"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm h-100 clickable-card" data-href="/admin/users?role=dean" role="button">
            <div class="card-body stat-card deans w-100 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">Deans</div>
                    <h4 class="count"><?= (int)($admin_user_counts['dean'] ?? 0) ?></h4>
                </div>
                <div class="text-end">
                    <i class="bi bi-mortarboard icon"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm h-100 clickable-card" data-href="/admin/users?role=hr" role="button">
            <div class="card-body stat-card hr w-100 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">HR Users</div>
                    <h4 class="count"><?= (int)($admin_user_counts['hr'] ?? 0) ?></h4>
                </div>
                <div class="text-end">
                    <i class="bi bi-person-badge icon"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm h-100 clickable-card" data-href="/admin/users?role=admin" role="button">
            <div class="card-body stat-card admin w-100 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">Admins</div>
                    <h4 class="count"><?= (int)($admin_user_counts['admin'] ?? 0) ?></h4>
                </div>
                <div class="text-end">
                    <i class="bi bi-shield-lock icon"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Applications by Status</h5>
                <small class="text-muted">Overview of all promotion applications.</small>
            </div>
            <div class="card-body">
                <?php if (empty($admin_application_counts)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inboxes fs-1 d-block mb-2"></i>
                        <p class="mb-0">No applications found.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <canvas id="applicationsStatusChart" style="max-height:220px;"></canvas>
                        </div>
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="applications-status-table" class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Status</th>
                                            <th class="text-end">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($admin_application_counts as $status => $count): ?>
                                            <tr data-status="<?= esc($status) ?>" class="status-row" style="cursor:pointer;">
                                                <td><?= esc(ucwords(str_replace('_',' ', $status))) ?></td>
                                                <td class="text-end"><?= (int)$count ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
    (function(){
        // Clickable cards
        document.querySelectorAll('.clickable-card').forEach(function(card){
            card.style.cursor = 'pointer';
            card.addEventListener('click', function(){
                var href = this.getAttribute('data-href');
                if (href) window.location = href;
            });
        });

        // Build chart from table data
        var table = document.getElementById('applications-status-table');
        if (table && typeof Chart !== 'undefined') {
            var labels = [];
            var data = [];
            table.querySelectorAll('tbody tr').forEach(function(row){
                var label = row.querySelector('td:first-child').textContent.trim();
                var value = parseInt(row.querySelector('td:last-child').textContent.trim(), 10) || 0;
                labels.push(label);
                data.push(value);
            });
            var ctx = document.getElementById('applicationsStatusChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: ['#28a745','#0d6efd','#6c757d','#dc3545','#ffc107'],
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

        }
    })();
</script>
