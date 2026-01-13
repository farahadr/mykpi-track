<style>
    .data-group { margin-bottom: 1.5rem; }
    .data-label { font-weight: 600; color: #6c757d; margin-bottom: 0.25rem; }

    /* Make all displayed value boxes consistent in size and alignment */
    .data-value,
    .data-value-check,
    .data-value-missing,
    .card .p-2,
    .declaration-box p,
    .declaration-box .form-check,
    .declaration-box .form-check-input {
        box-sizing: border-box;
    }

    .data-value {
        display: block;
        width: 100%;
        min-height: 44px; /* ensures single-line fields have same visual height */
        line-height: 1.4;
        font-size: 1.02rem;
        color: #212529;
        padding: 0.625rem 0.875rem;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        overflow-wrap: break-word;
        white-space: pre-wrap; /* preserve newlines for multi-line values */
    }

    .data-value-check { font-size: 1.02rem; color: var(--theme-success); font-weight: 600; }
    .data-value-missing { font-size: 1.02rem; color: #6c757d; font-style: italic; }
    .data-value-no { color: var(--theme-danger); }

    /* Keep the declaration box consistent with other fields */
    .declaration-box {
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 1.25rem;
    }

    /* Ensure HR/Dean remarks display area matches style */
    .card .p-2, .bg-white.border.rounded {
        padding: 0.625rem 0.875rem;
        min-height: 44px;
        box-sizing: border-box;
        border-radius: 0.375rem;
    }

    /* Table cells vertically centered for consistent look */
    .table td, .table th { vertical-align: middle; }

</style>

<?php
    $app = $applicant_promotion;
    $profile = $applicant_profile;
    $user = $applicant;
    $current_role = session()->get('role');
    $application_status = $application_status ?? 'draft';
    // Dean can only make a decision while application is at Dean stage
    $dean_can_edit = ($current_role == 'dean' && $application_status === 'pending_dean' && empty($app['dean_decision_date']));
    // HR can only edit while application is at HR stage
    $hr_can_edit = $hr_can_edit ?? false;
?>

<h5 class="mb-3 text-primary">A. Personal Information</h5>
<div class="row data-group">
    <div class="col-md-6"><div class="data-label">Full Name</div><div class="data-value"><?= esc($user['name']) ?></div></div>
    <div class="col-md-6"><div class="data-label">Staff ID</div><div class="data-value"><?= esc($user['staff_id']) ?></div></div>
</div>

<div class="row data-group">
    <div class="col-md-6"><div class="data-label">IC/Passport No.</div><div class="data-value"><?= esc($app['nation_card_no'] ?: $profile['ic_passport']) ?></div></div>
    <div class="col-md-6"><div class="data-label">Mobile Phone No.</div><div class="data-value"><?= esc($app['mobile_phone_no'] ?: $profile['phone_mobile']) ?></div></div>
</div>

<h5 class="mt-5 mb-3 text-primary">B. Application Information</h5>
<div class="row data-group">
    <div class="col-md-6"><div class="data-label">Position Applied For</div><div class="data-value"><?= esc($app['position_applied_for']) ?></div></div>
    <div class="col-md-6"><div class="data-label">Gred</div><div class="data-value"><?= esc($app['gred']) ?></div></div>
</div>

<div class="row data-group">
    <div class="col-md-6"><div class="data-label">Discipline</div><div class="data-value"><?= esc($app['discipline'] ?? 'Not set') ?></div></div>
</div>

<div class="row data-group">
    <div class="col-md-6"><div class="data-label">Responsibility Centre (PTJ)</div><div class="data-value"><?= esc($app['responsibility_centre']) ?></div></div>
    <div class="col-md-6"><div class="data-label">Current Position & Grade</div><div class="data-value"><?= esc($profile['current_position_grade']) ?></div></div>
</div>

<h5 class="mt-5 mb-3 text-primary">C. Service Information</h5>
<div class="row data-group">
    <div class="col-md-4"><div class="data-label">Date of Appointment (Current Position)</div><div class="data-value"><?= date('d M Y', strtotime($app['date_appointment_current'])) ?></div></div>
    <div class="col-md-4"><div class="data-label">Date of Appointment (Service)</div><div class="data-value"><?= date('d M Y', strtotime($app['date_appointment_service'])) ?></div></div>
    <div class="col-md-4"><div class="data-label">Date of Confirmation</div><div class="data-value"><?= date('d M Y', strtotime($app['date_confirmation'])) ?></div></div>
</div>

<div class="row data-group">
    <div class="col-md-12"><div class="data-label">LNPT Scores (Last 3 Years)</div><div class="data-value"><?= esc($app['lnpt_scores']) ?></div></div>
</div>

<h5 class="mt-5 mb-3 text-primary">D. Declarations</h5>
<?php
    // Normalize YES/NO style flags that may be stored as 1/0 or 'yes'/'no'
    $discRaw = $app['free_from_disciplinary'] ?? null;
    $discYes = ($discRaw === 1 || $discRaw === '1' || $discRaw === 'yes');

    $propRaw = $app['passed_property_declaration'] ?? null;
    $propDisplay = '';
    if ($propRaw === 1 || $propRaw === '1' || $propRaw === 'yes') {
        $propDisplay = 'YES';
    } elseif ($propRaw === 0 || $propRaw === '0' || $propRaw === 'no') {
        $propDisplay = 'NO';
    }

    $maccRaw = $app['passed_macc'] ?? null;
    $maccYes = ($maccRaw === 1 || $maccRaw === '1' || $maccRaw === 'yes');

    $loanRaw = $app['free_from_education_loan'] ?? null;
    $loanYes = ($loanRaw === 1 || $loanRaw === '1' || $loanRaw === 'yes');
?>

<div class="row data-group">
    <div class="col-md-6">
        <div class="data-label">Free from Disciplinary Action</div>
        <div class="data-value<?= $discYes ? '' : ' data-value-no' ?>"><?= $discYes ? 'YES' : 'NO' ?></div>
    </div>
    <div class="col-md-6">
        <div class="data-label">Passed Property Declaration</div>
        <div class="data-value<?= ($propDisplay === 'NO') ? ' data-value-no' : '' ?>"><?= esc($propDisplay) ?></div>
    </div>
</div>

<div class="row data-group">
    <div class="col-md-6">
        <div class="data-label">Passed MACC Declaration</div>
        <div class="data-value<?= $maccYes ? '' : ' data-value-no' ?>"><?= $maccYes ? 'YES' : 'NO' ?></div>
    </div>
    <div class="col-md-6">
        <div class="data-label">Free from Education Loan</div>
        <div class="data-value<?= $loanYes ? '' : ' data-value-no' ?>"><?= $loanYes ? 'YES' : 'NO' ?></div>
    </div>
</div>

<h5 class="mt-5 mb-3 text-primary">E. Applicant Agreement</h5>
<div class="data-group">
    <div class="data-value-check">
        <?php if ($app['applicant_agree_final']): ?>
            <i class="bi bi-check-circle-fill"></i> Applicant confirmed on <?= date('d M Y', strtotime($app['applicant_date'])) ?>
        <?php else: ?>
            <span class="data-value-missing">Applicant did not complete final agreement.</span>
        <?php endif; ?>
    </div>
</div>

<hr class="my-5 text-muted">
<?php if ($dean_can_edit): ?>
    
    <h3 class="mb-4 text-center text-danger">Dean's Verification & Decision</h3>
    
    <form action="/approval/process" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

        <div class="declaration-box mb-4 shadow-sm">
            <h5 class="text-primary mb-3"><i class="bi bi-patch-check-fill"></i> Confirmation</h5>
            
            <div class="d-flex mb-4">
                <span class="me-2 fw-bold">1.</span>
                <p class="mb-0 fw-bold text-dark">
                    It is confirmed that the above information is correct and that this candidate has fulfilled the requirements to be considered for promotion as stated in the advertisement.
                </p>
            </div>

            <div class="mb-2">
                <p class="mb-2 fw-bold text-dark">
                    <span class="me-1">2.</span> This officer's application for promotion is:
                </p>
                <div class="ms-4">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="decision" id="opt_support" value="approve" required>
                        <label class="form-check-label text-success fw-bold" for="opt_support">
                            SUPPORT (Disokong)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="decision" id="opt_notsupport" value="reject" required>
                        <label class="form-check-label text-danger fw-bold" for="opt_notsupport">
                            NOT SUPPORT (Tidak Disokong)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="dean_remarks" class="form-label fs-5 fw-bold">Dean Remarks (Required)</label>
            <textarea class="form-control" id="dean_remarks" name="dean_remarks" rows="4" placeholder="Enter comments here..." required></textarea>
        </div>

        <div>
             <small class="text-muted">This action is final and cannot be undone.</small>
        </div>

        <div class="d-flex justify-content-end align-items-center mt-4 gap-2">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-x-circle-fill"></i> Reject Application
            </button>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle-fill"></i> Approve & Forward to HR
            </button>
        </div>
    </form>

<?php else: ?>

    <?php if (!empty($app['dean_decision_date'])): ?>
        <div class="card border-primary mb-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-check-fill me-2"></i> Verified by Dean</h5>
            </div>
            <div class="card-body bg-light">
                <div class="alert alert-light border mb-3">
                    <small class="text-muted d-block mb-1">Confirmation:</small>
                    <i class="bi bi-check-circle-fill text-success"></i> 
                    Confirmed that information is correct and candidate has fulfilled requirements.
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Dean's Recommendation:</small>
                    <?php if ($app['status'] == 'rejected'): ?>
                         <span class="badge bg-danger fs-6">NOT SUPPORTED (Tidak Disokong)</span>
                    <?php else: ?>
                         <span class="badge bg-success fs-6">SUPPORTED (Disokong)</span>
                    <?php endif; ?>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Dean Remarks (Required):</small>
                    <p class="mb-0 p-2 bg-white border rounded"><?= esc($app['dean_remarks']) ?></p>
                </div>
                <div class="text-end text-muted small mt-2">
                    Date: <?= date('d M Y, h:i A', strtotime($app['dean_decision_date'])) ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php if ($current_role == 'hr' && empty($app['hr_decision_date']) && $hr_can_edit): ?>
    
    <h3 class="mb-4 text-center text-danger">Human Resources Division Verification</h3>
    
    <form action="/approval/process" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light"><h6 class="mb-0 fw-bold">Integrity & Status Check</h6></div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No.</th>
                            <th>Item / Criteria</th>
                            <th style="width: 20%; text-align: center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>
                                Passed Malaysian Anti-Corruption Commission (MACC) Integrity Screening
                                <div class="text-muted small fst-italic">(Lulus Tapisan Keutuhan Suruhanjaya Pencegahan Rasuah Malaysia)</div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="hr_macc_check" id="macc_yes" value="yes" required>
                                    <label class="btn btn-outline-success btn-sm" for="macc_yes">Yes</label>
                                    <input type="radio" class="btn-check" name="hr_macc_check" id="macc_no" value="no">
                                    <label class="btn btn-outline-danger btn-sm" for="macc_no">No</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>
                                Free from Being Listed as a Hard-core Education Borrower
                                <div class="text-muted small fst-italic">(Bebas daripada Senarai Peminjam Tegar Institusi Pinjaman Pendidikan)</div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="hr_loan_check" id="loan_yes" value="yes" required>
                                    <label class="btn btn-outline-success btn-sm" for="loan_yes">Yes</label>
                                    <input type="radio" class="btn-check" name="hr_loan_check" id="loan_no" value="no">
                                    <label class="btn btn-outline-danger btn-sm" for="loan_no">No</label>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fs-5">HR Remarks (Required)</label>
            <textarea class="form-control" name="hr_remarks" rows="4" placeholder="Enter HR verification notes here..." required></textarea>
        </div> 

        <div>
             <small class="text-muted">This action is final and cannot be undone.</small>
        </div>

        <div class="d-flex justify-content-end align-items-center mt-4 gap-2">
            <button type="submit" name="decision" value="reject" class="btn btn-danger">
                <i class="bi bi-x-circle-fill"></i> Reject
            </button>
            <button type="submit" name="decision" value="approve" class="btn btn-success">
                <i class="bi bi-check-circle-fill"></i> Final Approval
            </button>
        </div>
    </form>

<?php elseif ($current_role == 'hr'): ?>

    <h3 class="mb-4 text-center text-danger">Human Resources Division Verification</h3>

    <div class="card mb-4 shadow-sm border-success">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-clipboard-check me-2"></i> Final Result</h6>
            <?php $isApproved = ($app['status'] ?? '') === 'approved'; ?>
            <span class="badge <?= $isApproved ? 'bg-light text-success' : 'bg-light text-danger' ?> fs-6">
                <?= $isApproved ? 'APPROVED' : 'REJECTED' ?>
            </span>
        </div>
        <div class="card-body bg-light">
            <div class="row g-3 mb-2">
                <div class="col-md-6">
                    <div class="data-label">MACC Integrity Screening</div>
                    <?php $macc = strtolower((string)($app['hr_macc_check'] ?? '')); ?>
                    <span class="badge <?= $macc === 'yes' ? 'bg-success' : 'bg-danger' ?>">
                        <?= $macc === 'yes' ? 'Yes' : 'No' ?>
                    </span>
                </div>
                <div class="col-md-6">
                    <div class="data-label">Education Loan (Hard-core Borrower)</div>
                    <?php $loan = strtolower((string)($app['hr_loan_check'] ?? '')); ?>
                    <span class="badge <?= $loan === 'yes' ? 'bg-success' : 'bg-danger' ?>">
                        <?= $loan === 'yes' ? 'Yes' : 'No' ?>
                    </span>
                </div>
            </div>

            <div class="mb-3">
                <div class="data-label">HR Remarks</div>
                <p class="mb-0 p-2 bg-white border rounded"><?= esc($app['hr_remarks'] ?? '-') ?></p>
            </div>

            <div class="text-end text-muted small">
                Date: <?= !empty($app['hr_decision_date']) ? date('d M Y, h:i A', strtotime($app['hr_decision_date'])) : '-' ?>
            </div>
        </div>
    </div>

<?php endif; ?>

