<style>
    /* --- CUSTOM BULLET COLORS --- */
    .bg-teal { background-color: #20c997 !important; }
    .bg-purple { background-color: #6f42c1 !important; }
    .bg-orange { background-color: #fd7e14 !important; }
</style>
<?php
// Helper function for KPI bar color
function kpi_bar_color($actual, $target) {
    if ($actual >= $target && $target > 0) {
        return 'bg-success'; // green
    } elseif ($actual > 0 && $actual < $target) {
        return 'bg-warning'; // yellow
    } else {
        return 'bg-danger'; // red
    }
}

$research_bar_color = kpi_bar_color($cat_research_actual, $cat_research_target);
$pub_bar_color = kpi_bar_color($cat_pub_actual, $cat_pub_target);
$cite_bar_color = kpi_bar_color($cat_cite_actual, $cat_cite_target);
$hindex_bar_color = kpi_bar_color($cat_hindex_actual, $cat_hindex_target);
$super_bar_color = kpi_bar_color($cat_super_actual, $cat_super_target);
$teaching_bar_color = kpi_bar_color($cat_teaching_actual, $cat_teaching_target);
$consult_bar_color = kpi_bar_color($cat_consult_actual, $cat_consult_target);
?>
<?php
// Determine progress bar color for Consultation/Commercialization/Income Generation
$consult_bar_color = 'bg-danger'; // red by default
if ($cat_consult_actual >= $cat_consult_target && $cat_consult_target > 0) {
    $consult_bar_color = 'bg-success'; // green
} elseif ($cat_consult_actual > 0 && $cat_consult_actual < $cat_consult_target) {
    $consult_bar_color = 'bg-warning'; // yellow
}

// If the user has not applied for Record Validation, force the record-based
// KPIs (Research, Publication, Consultation) to appear as not-completed
// visually. We still display the raw counts, but the bar width/color will
// not show them as satisfied until `validation_applied` is true.
$validation_applied = $validation_applied ?? false;
$display_cat_research_percent = $validation_applied ? $cat_research_percent : 0;
$display_cat_pub_percent = $validation_applied ? $cat_pub_percent : 0;
$display_cat_consult_percent = $validation_applied ? $cat_consult_percent : 0;

if (! $validation_applied) {
    $research_bar_color = ($cat_research_actual > 0) ? 'bg-warning' : 'bg-danger';
    $pub_bar_color = ($cat_pub_actual > 0) ? 'bg-warning' : 'bg-danger';
    $consult_bar_color = ($cat_consult_actual > 0) ? 'bg-warning' : 'bg-danger';
}
?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<?php
// Sparkline demo data (UI only). Replace from controller if needed.
$spark_pending = $spark_pending ?? [1,1,2,3,2,3];
$spark_evidence = $spark_evidence ?? [60,62,64,70,75,85];

// Performance trends: default to empty arrays if controller did not supply real data
$history_months = $history_months ?? ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$history_current_year = $history_current_year ?? array_fill(0, 12, 0);
$history_prev_year = $history_prev_year ?? array_fill(0, 12, 0);
$history_current_label = $history_current_label ?? date('Y');
$history_prev_label = $history_prev_label ?? (date('Y') - 1);

// --- Safe defaults for KPI variables (in case controller didn't pass them) ---
$overall_progress = $overall_progress ?? 0;

$cat_research_actual = $cat_research_actual ?? 0;
$cat_research_target = $cat_research_target ?? 0;
$cat_research_percent = $cat_research_percent ?? 0;

$cat_pub_actual = $cat_pub_actual ?? 0;
$cat_pub_target = $cat_pub_target ?? 0;
$cat_pub_percent = $cat_pub_percent ?? 0;

$cat_cite_actual = $cat_cite_actual ?? 0;
$cat_cite_target = $cat_cite_target ?? 0;
$cat_cite_percent = $cat_cite_percent ?? 0;

$cat_hindex_actual = $cat_hindex_actual ?? 0;
$cat_hindex_target = $cat_hindex_target ?? 0;
$cat_hindex_percent = $cat_hindex_percent ?? 0;

$cat_super_actual = $cat_super_actual ?? 0;
$cat_super_target = $cat_super_target ?? 0;
$cat_super_percent = $cat_super_percent ?? 0;

$cat_teaching_actual = $cat_teaching_actual ?? 0;
$cat_teaching_target = $cat_teaching_target ?? 0;
$cat_teaching_percent = $cat_teaching_percent ?? 0;
$cat_teaching_target_label = $cat_teaching_target_label ?? $cat_teaching_target;

$cat_consult_actual = $cat_consult_actual ?? 0;
$cat_consult_target = $cat_consult_target ?? 0;
$cat_consult_percent = $cat_consult_percent ?? 0;

?>

<style>
    /* --- CARDS --- */
    .dashboard-card {
        background: #ffffff;
        border-radius: 12px;
        border: none;
        box-shadow: 0 6px 16px rgba(0,0,0,0.04);
        transition: transform 0.3s ease;
    }
    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.07);
    }

    /* --- GRADIENTS --- */
    .card-gradient-purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
    .card-gradient-orange { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white; }
    .card-gradient-blue { background: linear-gradient(135deg, #3b82f6 0%, #0d6efd 100%); color: white; }

    /* --- ELEMENTS --- */
    .legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 8px; }
    .progress-mini { height: 6px; background-color: #f0f2f5; border-radius: 10px; overflow: hidden; margin-top: 5px; }
    .hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-scale:hover { transform: translateY(-2px); box-shadow: 0 10px 18px rgba(0,0,0,0.09) !important; cursor: pointer; }

    /* --- ACTIVITY & ANIMATION --- */
    .activity-item { position: relative; padding-left: 2rem; padding-top: 0.4rem; padding-bottom: 0.4rem; margin-bottom: 0.3rem; border-left: 2px solid #e5e7eb; }
    .activity-item::before { content: ''; position: absolute; left: -6px; top: 12px; width: 10px; height: 10px; border-radius: 50%; background-color: var(--theme-primary); border: 2px solid white; box-shadow: 0 0 0 2px #e5e7eb; }
    .activity-date { font-size: 0.75rem; color: #9ca3af; font-weight: 500; margin-bottom: 0.35rem; }
    .activity-item p { margin: 0.35rem 0 !important; line-height: 1.4; }
    
    .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; transform: translateY(20px); }
    @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

    /* --- CUSTOM BULLET COLORS (placed last for priority) --- */
    .bg-teal { background-color: #00bfae !important; }
    .bg-purple { background-color: #a259e6 !important; }
    .bg-orange { background-color: #ff9800 !important; }

    .compact-dashboard .card-body.p-4 { padding: 1rem !important; }
    .compact-dashboard .rounded-4 { border-radius: 0.75rem !important; }
    .compact-dashboard .fs-4 { font-size: 1.1rem !important; }
    .compact-dashboard h2 { font-size: 1.5rem; }
    .compact-dashboard .display-5 { font-size: 2rem; }
    .compact-dashboard h5 { font-size: 1.05rem; }
    .compact-dashboard .small { font-size: 0.82rem !important; }
    .compact-dashboard #overallGauge { max-height: 210px; }
    .compact-dashboard .legend-dot { width: 8px; height: 8px; margin-right: 6px; }
    .progress-breakdown-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.6rem 0.9rem;
    }
    .progress-breakdown-grid .breakdown-item-wide {
        grid-column: 1 / -1;
    }
    .progress-breakdown-grid .breakdown-item .fw-bold {
        font-size: 1rem !important;
        text-shadow: none !important;
    }
    .trend-header {
        gap: 0.5rem;
    }
    .trend-legend {
        flex-wrap: wrap;
        row-gap: 0.25rem;
    }

    @media (max-width: 1200px) {
        .progress-breakdown-grid {
            grid-template-columns: 1fr;
        }
        .progress-breakdown-grid .breakdown-item-wide {
            grid-column: auto;
        }
    }
</style>

<div class="fade-in-up compact-dashboard">
    
    <div class="d-flex justify-content-end align-items-end mb-4">
        <div class="d-none d-md-block">
            <button class="btn btn-white shadow-sm rounded-pill px-3 py-2 text-muted d-flex align-items-center">
                <i class="bi bi-calendar-event me-2"></i>
                <span class="small"><?= date('l, d M Y') ?></span>
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        
        <div class="col-md-4">
            <div class="card card-gradient-purple border-0 shadow-sm h-100 rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 fw-medium">Submission Days</p>
                            <h2 class="fw-bold mb-0">
                                <?= esc($pending_days ?? 0) ?> <?= (($pending_days ?? 0) == 1) ? 'day' : 'days' ?>
                            </h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-3" id="spark-pending" style="height:40px;"></div>
                    <div class="mt-2 small opacity-75">Waiting for Dean's review</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card card-gradient-orange border-0 shadow-sm h-100 rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 fw-medium">Evidence Uploaded</p>
                            <h2 class="fw-bold mb-0">
                                <?= esc($evidence_uploaded ?? 0) ?> <?= (($evidence_uploaded ?? 0) == 1) ? 'document' : 'documents' ?>
                            </h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2">
                            <i class="bi bi-folder-check fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-3" id="spark-evidence" style="height:40px;"></div>
                    <div class="mt-2 rounded-pill bg-black bg-opacity-10" style="height: 6px;">
                        <div class="bg-white rounded-pill" style="width: <?= esc($evidence_percent ?? 0) ?>%; height: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-gradient-blue border-0 shadow-sm h-100 rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 fw-medium">Generate Report</p>
                            <h2 class="fw-bold mb-0">PDF</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2">
                         <button type="button" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 w-100" data-bs-toggle="modal" data-bs-target="#pdfPreviewModal">
                             <i class="bi bi-eye me-2"></i> Preview Report
                         </button>
                    </div>
                    <div class="mt-3 small opacity-75 text-center">
                        <span>Annual Summary 2024</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-12">
            <div class="card dashboard-card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 d-flex flex-column">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2 trend-header">
                            <div>
                                <h6 class="fw-bold mb-0">Performance Trends</h6>
                                <small class="text-muted">Comparison: <?= esc($history_prev_label) ?> vs <?= esc($history_current_label) ?></small>
                            </div>
                            <div class="d-flex gap-3 trend-legend">
                                <div class="d-flex align-items-center small">
                                    <span class="dot me-2" style="width:10px;height:10px;border-radius:50%;background:#004085"></span> <?= esc($history_current_label) ?>
                                </div>
                                <div class="d-flex align-items-center small">
                                    <span class="dot me-2" style="width:10px;height:10px;border-radius:50%;background:#20c997"></span> <?= esc($history_prev_label) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="historyChart" class="mt-2" style="height: 240px; width: 100%;"></div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2">Overall Progress</h5>
                    
                    <div class="position-relative text-center" style="min-height: 190px;">
                        <div id="overallGauge"></div>
                        <div class="position-absolute top-50 start-50 translate-middle mt-2">
                            <h2 class="display-5 fw-bold mb-0 text-dark"><?= $overall_progress ?>%</h2>
                            <span class="text-muted small text-uppercase ls-1">Completed</span>
                        </div>
                    </div>

                    <div class="mt-2 progress-breakdown-grid">
                        
                        <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-info"></span>Research</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_research_actual ?> / <?= $cat_research_target ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $research_bar_color ?>" style="width: <?= $cat_research_percent ?>%; height: 100%;"></div></div>
                        </div>

                        <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-secondary"></span>Publication</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_pub_actual ?> / <?= $cat_pub_target ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $pub_bar_color ?>" style="width: <?= $cat_pub_percent ?>%; height: 100%;"></div></div>
                        </div>

                        <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-teal"></span>Citation</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_cite_actual ?> / <?= $cat_cite_target ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $cite_bar_color ?>" style="width: <?= $cat_cite_percent ?>%; height: 100%;"></div></div>
                        </div>

                         <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-purple"></span>H-Index</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_hindex_actual ?> / <?= $cat_hindex_target ?> </span>
                            </div>
                            <div class="progress-mini"><div class="<?= $hindex_bar_color ?>" style="width: <?= $cat_hindex_percent ?>%; height: 100%;"></div></div>
                        </div>

                        <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-primary"></span>Supervision</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_super_actual ?> / <?= $cat_super_target ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $super_bar_color ?>" style="width: <?= $cat_super_percent ?>%; height: 100%;"></div></div>
                        </div>

                        <div class="breakdown-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-orange"></span>Teaching</span>
                                <span class="fw-bold text-dark" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_teaching_actual ?> / <?= $cat_teaching_target_label ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $teaching_bar_color ?>" style="width: <?= $cat_teaching_percent ?>%; height: 100%;"></div></div>
                        </div>

                        <div class="breakdown-item breakdown-item-wide">
                            <div class="d-flex align-items-center mb-1" style="flex-wrap:wrap; gap:0.25rem 0.5rem;">
                                <span class="fw-semibold text-muted"><span class="legend-dot bg-dark"></span>Consultation/Commercialization/Income Generation</span>
                                <span class="fw-bold text-dark ms-2" style="font-size: 1.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.08);"><?= $cat_consult_actual ?> / <?= $cat_consult_target ?></span>
                            </div>
                            <div class="progress-mini"><div class="<?= $consult_bar_color ?>" style="width: <?= $cat_consult_percent ?>%; height: 100%;"></div></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Promotion Requirements Checklist -->
    <?php if (isset($promotion_requirements) && !empty($promotion_requirements['items'])): ?>
    <div class="row g-4 mb-4">
        <div class="col-lg-12">
            <?= view('dashboard/promotion_requirements_panel') ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        
        <div class="col-lg-6">

            <!-- Sidebar User Card (Bottom) -->
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                <h6 class="fw-bold mb-0">Lecturer Profile</h6>
                                <i class="bi bi-person-badge text-primary fs-5 ms-3"></i>
                            </div>
                    </div>
                    <div class="py-2 border-bottom d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">Department</div>
                        <div class="fw-bold text-dark"><?= esc($department ?? '-') ?></div>
                    </div>
                    <div class="py-2 border-bottom d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">Field</div>
                        <div class="fw-bold text-dark"><?= esc($lecturer_field ?? '-') ?></div>
                    </div>
                    <div class="py-2 border-bottom d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">Discipline</div>
                        <div class="fw-bold text-success"><?= esc($discipline ?? '-') ?></div>
                    </div>
                    <div class="py-2 border-bottom d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">LNPT <?= esc($lnpt_label_year ?? '') ?></div>
                        <div class="fw-bold text-dark"><?= esc($lnpt_value_percent ?? '-') ?></div>
                    </div>
                    <div class="py-2 border-bottom d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">Status</div>
                        <div class="badge bg-success"><?= esc($status_label ?? 'Active') ?></div>
                    </div>
                    <div class="py-2 d-flex justify-content-between">
                        <div class="text-muted small text-uppercase fw-bold">Property</div>
                        <div class="fw-bold text-primary"><?= esc($property_label ?? '-') ?></div>
                    </div>
                </div>
            </div>

            <!-- DEBUG: show loaded KPI metrics for current user -->
            <?php if (!empty($kpiRow) && is_array($kpiRow)): ?>
            <div class="card mt-3 p-3 small">
                <div class="fw-bold mb-2">Debug: Loaded KPI metrics</div>
                <div>External grants: <strong><?= esc($kpiRow['num_external_grants'] ?? 0) ?></strong></div>
                <div>Internal grants: <strong><?= esc($kpiRow['num_internal_grants'] ?? 0) ?></strong></div>
                <div>PhD graduated: <strong><?= esc($kpiRow['num_phd_graduated'] ?? 0) ?></strong></div>
            </div>
            <?php endif; ?>


        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-card">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">Recent Activity</h6>
                </div>
                <div class="card-body px-4 d-flex flex-column">
                    <div class="activity-list mt-2">
                        <?php if (!empty($recentActivities) && is_array($recentActivities)): ?>
                            <?php foreach ($recentActivities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-date"><?= esc($activity['time_label'] ?? '') ?></div>
                                    <p class="mb-0 fw-medium text-dark small"><?= esc($activity['message'] ?? '') ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No recent activity to display.</p>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-light w-100 rounded-pill btn-sm mt-auto text-muted" id="viewAllHistoryBtn">View All History</button>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Activity History Modal -->
<div id="activityHistoryModal" class="activity-history-modal">
    <div class="modal-overlay" id="modalOverlay"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="mb-0">Activity History</h5>
            <button type="button" class="btn-close" id="closeModalBtn" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="activity-list">
                <?php if (!empty($allActivities) && is_array($allActivities)): ?>
                    <?php foreach ($allActivities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-date"><?= esc($activity['time_label'] ?? '') ?></div>
                            <p class="mb-0 fw-medium text-dark small"><?= esc($activity['message'] ?? '') ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small mb-0 text-center py-4">No activity history available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    /* Activity History Modal Styles */
    .activity-history-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1050;
    }
    .activity-history-modal.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .activity-history-modal .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1;
    }
    .activity-history-modal .modal-content {
        position: relative;
        z-index: 2;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        width: 90%;
        max-width: 600px;
        max-height: 80vh;
        display: flex;
        flex-direction: column;
        animation: slideUp 0.3s ease-out;
    }
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .activity-history-modal .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .activity-history-modal .modal-header h5 {
        font-weight: 700;
        color: #1f2937;
    }
    .activity-history-modal .btn-close {
        padding: 0;
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #6b7280;
        cursor: pointer;
        width: auto;
        height: auto;
    }
    .activity-history-modal .btn-close:hover {
        color: #1f2937;
    }
    .activity-history-modal .modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
    }
    .activity-history-modal .activity-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    .activity-history-modal .activity-item {
        padding: 1.5rem 0;
        border-bottom: 1px solid #f3f4f6;
        padding-left: 2rem;
        position: relative;
    }
    .activity-history-modal .activity-item::before {
        content: '';
        position: absolute;
        left: -6px;
        top: 24px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: var(--theme-primary);
        border: 2px solid white;
        box-shadow: 0 0 0 2px #e5e7eb;
    }
    .activity-history-modal .activity-item:last-child {
        border-bottom: none;
    }
    .activity-history-modal .activity-date {
        font-size: 0.75rem;
        color: #9ca3af;
        font-weight: 500;
        margin-bottom: 0.35rem;
    }
    .activity-history-modal .activity-item p {
        margin: 0.35rem 0 !important;
        line-height: 1.4;
    }
</style>

<script>
// Activity History Modal
const viewAllHistoryBtn = document.getElementById('viewAllHistoryBtn');
const activityHistoryModal = document.getElementById('activityHistoryModal');
const modalOverlay = document.getElementById('modalOverlay');
const closeModalBtn = document.getElementById('closeModalBtn');

if (viewAllHistoryBtn) {
    viewAllHistoryBtn.addEventListener('click', function() {
        activityHistoryModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
}

if (closeModalBtn) {
    closeModalBtn.addEventListener('click', function() {
        activityHistoryModal.classList.remove('show');
        document.body.style.overflow = 'auto';
    });
}

if (modalOverlay) {
    modalOverlay.addEventListener('click', function() {
        activityHistoryModal.classList.remove('show');
        document.body.style.overflow = 'auto';
    });
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && activityHistoryModal && activityHistoryModal.classList.contains('show')) {
        activityHistoryModal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
});

document.addEventListener("DOMContentLoaded", function() {
    
    // 1. GAUGE CHART
    var gaugeOptions = {
        series: [<?= $overall_progress ?>],
        chart: { height: 220, type: 'radialBar', offsetY: -16 },
        plotOptions: {
            radialBar: {
                startAngle: -135, endAngle: 135,
                hollow: { margin: 15, size: '60%' },
                track: { background: '#f0f2f5', strokeWidth: '100%', margin: 0 },
                dataLabels: { show: false }
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'dark', type: 'horizontal', shadeIntensity: 0.5,
                gradientToColors: ['#4CA1AF'], inverseColors: true,
                opacityFrom: 1, opacityTo: 1, stops: [0, 100]
            }
        },
        stroke: { lineCap: 'round' },
        colors: ['#2C3E50'],
    };
    new ApexCharts(document.querySelector("#overallGauge"), gaugeOptions).render();

    // 2. SPARKLINE CHARTS
    var sparkBase = {
        chart: { type: 'area', height: 40, sparkline: { enabled: true } },
        stroke: { curve: 'smooth', width: 2 },
        fill: { opacity: 0.2 },
        tooltip: { fixed: { enabled: false }, x: { show: false }, y: { title: { formatter: () => '' } }, marker: { show: false } }
    };
    
    try {
        var elPending = document.querySelector("#spark-pending");
        if(elPending) new ApexCharts(elPending, { ...sparkBase, series: [{ data: <?= json_encode($spark_pending) ?> }], colors: ['#ffffff'] }).render();
        
        var elEvidence = document.querySelector("#spark-evidence");
        if(elEvidence) new ApexCharts(elEvidence, { ...sparkBase, series: [{ data: <?= json_encode($spark_evidence) ?> }], colors: ['#ffffff'] }).render();
    } catch(e) { console.warn(e); }

    // 3. HISTORY CHART (Year over Year)
    var historyOptions = {
        series: [{
            name: '<?= esc($history_current_label) ?> (Current)',
            data: <?= json_encode($history_current_year) ?>
        }, {
            name: '<?= esc($history_prev_label) ?> (Last Year)',
            data: <?= json_encode($history_prev_year) ?>
        }],
        chart: {
            height: 240,
            type: 'area',
            toolbar: { show: false },
            fontFamily: 'inherit'
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            categories: <?= json_encode($history_months) ?>,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: { show: false },
        grid: {
            borderColor: '#f1f1f1',
            strokeDashArray: 4,
            padding: { top: 0, right: 0, bottom: 0, left: 10 }
        },
        colors: ['#004085', '#20c997'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 100]
            }
        },
        legend: { show: false }
    };
    new ApexCharts(document.querySelector("#historyChart"), historyOptions).render();
});
</script>

<!-- PDF Preview Modal -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="height: 90vh;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="pdfPreviewModalLabel">
                    <i class="bi bi-file-pdf me-2"></i> Promotion Report Preview
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="height: calc(90vh - 120px);">
                <iframe id="pdfPreviewFrame" src="" style="width: 100%; height: 100%; border: none;" loading="lazy"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i> Close
                </button>
                <a href="<?= base_url('dashboard/download-report') ?>" class="btn btn-primary" target="_blank">
                    <i class="bi bi-download me-2"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Blur dashboard when modal is open */
.modal-backdrop.show {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    background-color: rgba(0, 0, 0, 0.6);
}

body.modal-open .dashboard-card,
body.modal-open .card {
    filter: blur(3px);
    -webkit-filter: blur(3px);
    transition: filter 0.3s ease;
}
</style>

<script>
// Load PDF when modal is shown
document.getElementById('pdfPreviewModal').addEventListener('show.bs.modal', function () {
    const iframe = document.getElementById('pdfPreviewFrame');
    iframe.src = '<?= base_url('dashboard/preview-report') ?>';
});

// Clear iframe when modal is hidden to save memory
document.getElementById('pdfPreviewModal').addEventListener('hidden.bs.modal', function () {
    const iframe = document.getElementById('pdfPreviewFrame');
    iframe.src = '';
});
</script>