<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Promotion Application Report</title>

<style>
:root {
    --primary: #053aac;
    --primary-soft: #e8eeff;
    --success: #16a34a;
    --danger: #dc2626;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --border-color: #e5e7eb;
    --bg-light: #f8fafc;
    --font-family: 'Segoe UI', Arial, sans-serif;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--font-family);
    background: white;
    color: var(--text-main);
    line-height: 1.65;
    font-size: 13px;
}

@page { margin: 20mm; }

/* ================= PAGE ================= */
.container {
    max-width: 900px;
    margin: 30px auto;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: none;
}

/* ================= COVER ================= */
.cover-page {
    padding: 50px 55px 60px;
    border-bottom: none;
    page-break-after: always;
}

.institution-header {
    text-align: center;
    margin-bottom: 40px;
}

.institution-header img {
    width: 250px;
    height: auto;
    margin-bottom: 10px;
}

.institution-header .subtitle {
    font-size: 11px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.cover-title {
    text-align: center;
    margin-bottom: 45px;
}

.cover-title h1 {
    font-size: 36px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-bottom: 12px;
}

.cover-title p {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 4px;
}

/* ================= INFO STRIP ================= */
.position-table {
    width: 100%;
    margin-top: 35px;
    border-collapse: collapse;
}

.position-table td {
    width: 50%;
    padding: 25px 30px;
    vertical-align: top;
}

.position-card {
    border-left: 6px solid var(--border-color);
    padding-left: 18px;
}

.position-card.applied {
    border-left-color: var(--success);
}

.position-card label {
    font-size: 10px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    font-weight: 700;
    color: var(--text-muted);
}

.position-card .title {
    font-size: 22px;
    font-weight: 800;
    margin: 6px 0 4px;
}

.position-card.applied .title {
    color: var(--success);
}

.position-card .grade {
    font-size: 12px;
    color: var(--text-muted);
}

/* ================= STATUS BOX ================= */
.timeline-section {
    margin-top: 45px;
    background: var(--primary-soft);
    border-radius: 14px;
    padding: 30px 35px;
}

.timeline-section > label {
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    display: block;
    margin-bottom: 22px;
}

.timeline-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 35px;
}

.timeline-item {
    background: white;
    border-radius: 12px;
    padding: 22px;
    text-align: center;
    box-shadow: 0 6px 16px rgba(0,0,0,0.06);
}

.timeline-item label {
    font-size: 10px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.timeline-item .value {
    font-size: 24px;
    font-weight: 800;
    margin-top: 8px;
}

/* ================= SECTIONS ================= */
.section {
    padding: 45px 55px 10px;
}

.content-header {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 26px;
    padding-left: 0;
}

/* ================= EVALUATORS ================= */
.evaluators-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.evaluator-card {
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 24px;
    text-align: center;
}

.evaluator-card .name {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary);
}

.evaluator-card .role {
    font-size: 10px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-top: 6px;
}

/* ================= APPROVAL ================= */
.approval-box {
    border: 1px solid var(--border-color);
    border-left: 6px solid var(--primary);
    border-radius: 14px;
    padding: 26px 28px;
    margin-bottom: 24px;
}

.approval-box h3 {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 10px;
}

.status-pill {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 999px;
    background: var(--primary-soft);
    font-size: 11px;
    font-weight: 800;
}

.remarks-box {
    margin-top: 12px;
    padding: 16px;
    border-radius: 10px;
    background: #f9fafb;
    border: 1px dashed var(--border-color);
    min-height: 80px;
    font-size: 11px;
    color: var(--text-muted);
}

.date-field {
    margin-top: 10px;
    font-size: 10px;
    color: var(--text-muted);
}

/* ================= FOOTER ================= */
.footer {
    padding: 28px;
    text-align: center;
    font-size: 9px;
    color: var(--text-muted);
    border-top: 1px solid var(--border-color);
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .timeline-grid,
    .evaluators-grid {
        grid-template-columns: 1fr;
    }
}

/* ================= PRINT ================= */
@media print {
    body { background: white; }
    .container {
        box-shadow: none;
        border-radius: 0;
        margin: 0;
    }
}
</style>
</head>

<body>

<div class="container">

<!-- ================= COVER PAGE ================= -->
<div class="cover-page">
    <div class="institution-header">
        <?php
            // Convert logo to base64 for Dompdf
            $logoPath = FCPATH . 'assets/img/logo UPSI.png';
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $imageData = base64_encode(file_get_contents($logoPath));
                $logoBase64 = 'data:image/png;base64,' . $imageData;
            }

            $contactMobile = $contactPhone ?? ($application['mobile_phone_no'] ?? ($profile['phone_mobile'] ?? null));
            $contactOffice = $officePhone ?? ($application['office_phone_no'] ?? null);
            $contactEmail  = $user['email'] ?? null;
            $responsibility = $responsibilityCentre ?? ($user['faculty'] ?? 'Not provided');

            $currentPositionText = $profile['current_position_grade'] ?? '';
            $currentPositionTitle = 'Not provided';
            $currentPositionGrade = 'Not provided';
            if ($currentPositionText !== '') {
                $currentPositionTitle = $currentPositionText;
                $currentPositionGrade = $currentPositionText;
                $parts = preg_split('/\s+/', trim($currentPositionText));
                $lastPart = end($parts);
                if ($lastPart && preg_match('/^[A-Za-z]{1,3}\d{2}$/', $lastPart)) {
                    array_pop($parts);
                    $currentPositionTitle = trim(implode(' ', $parts)) ?: $currentPositionText;
                    $currentPositionGrade = strtoupper($lastPart);
                }
            }
        ?>
        <?php if (!empty($logoBase64)): ?>
        <img src="<?= $logoBase64 ?>" alt="UPSI Logo">
        <?php endif; ?>
        <div class="subtitle">Academic Promotion Application Report</div>
    </div>

    <div class="cover-title">
        <h1><?= strtoupper(esc($user['name'] ?? 'PROMOTION APPLICATION')) ?></h1>
        <p><strong>Staff ID:</strong> <?= esc($user['staff_id'] ?? 'N/A') ?> • <?= esc($responsibility) ?></p>
        <p><?= esc($contactEmail ?? 'Not provided') ?><?php if (!empty($contactMobile)): ?> • <?= esc($contactMobile) ?><?php endif; ?><?php if (!empty($contactOffice)): ?> • <?= esc($contactOffice) ?><?php endif; ?></p>
    </div>

    <table class="position-table">
        <tr>
            <td>
                <div class="position-card">
                    <label>Current Position</label>
                    <div class="title"><?= esc($currentPositionTitle) ?></div>
                    <div class="grade">Grade: <?= esc($currentPositionGrade) ?></div>
                </div>
            </td>
            <td>
                <div class="position-card applied">
                    <label>Position Applied For</label>
                    <div class="title"><?= esc($application['position_applied_for'] ?? 'Not provided') ?></div>
                    <div class="grade">Expected Grade: <?= esc($application['gred'] ?? 'Not provided') ?></div>
                    <div class="grade">Discipline: <?= esc($application['discipline'] ?? 'Not provided') ?></div>
                </div>
            </td>
        </tr>
    </table>

    <div class="timeline-section">
        <label>Application Status</label>
        <div class="timeline-grid">
            <div class="timeline-item">
                <label>Submission Date</label>
                <div class="value"><?= esc($submissionDate ?? '—') ?></div>
            </div>
            <div class="timeline-item">
                <label>Current Status</label>
                <div class="value"><?= esc($statusLabel ?? 'Under Review') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- ================= EVALUATORS ================= -->
<div class="section">
    <div class="content-header">External Evaluators</div>
    <div class="evaluators-grid">
        <?php foreach ($evaluators ?? [] as $eval): ?>
        <div class="evaluator-card">
            <div class="name"><?= esc($eval['evaluator_name']) ?></div>
            <div class="role">External Evaluator</div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($evaluators)): ?>
        <div class="evaluator-card">
            <div class="name">Not assigned yet</div>
            <div class="role">External Evaluator</div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= APPROVALS ================= -->
<div class="section">
    <div class="content-header">Final Approvals</div>

    <div class="approval-box">
        <h3>Dean's Verification</h3>
        <span class="status-pill"><?= esc($deanDecision ?? 'Pending') ?></span>
        <div class="remarks-box"><?= esc($application['dean_remarks'] ?? 'Pending') ?></div>
        <div class="date-field">Date: <?= esc($deanDate ?? 'Pending') ?></div>
    </div>

    <div class="approval-box">
        <h3>HR Verification</h3>
        <span class="status-pill"><?= esc($hrDecision ?? 'Pending') ?></span>
        <div class="remarks-box"><?= esc($application['hr_remarks'] ?? 'Pending') ?></div>
        <div class="date-field">Date: <?= esc($hrDate ?? 'Pending') ?></div>
    </div>
</div>

<div class="footer">
    Generated on <?= esc($generated_date ?? date('d M Y \a\t H:i')) ?><br>
    Confidential Document • University Promotion System • <?= date('Y') ?>
</div>

</div>
</body>
</html>
