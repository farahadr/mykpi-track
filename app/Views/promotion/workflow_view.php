<?php
    $dean_status = 'inactive';
    $hr_status = 'inactive';
    $sprm_status = 'inactive';

    switch ($status) {
        case 'pending_dean':
            $dean_status = 'pending';
            break;
        
        case 'pending_hr':
            $dean_status = 'complete';
            $hr_status = 'pending';
            break;
            
        case 'pending_committee':
            $dean_status = 'complete';
            $hr_status = 'complete';
            $sprm_status = 'pending';
            break;

        case 'approved':
            $dean_status = 'complete';
            $hr_status = 'complete';
            $sprm_status = 'complete';
            break;

        case 'rejected':
            $dean_status = 'rejected';
            break;
            
        case 'draft':
        default:
            break;
    }
?>

<style>
    .workflow-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .workflow-step {
        display: flex;
        position: relative;
        min-height: 120px;
    }

    .workflow-step-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        font-size: 1.5rem;
        z-index: 2;
        border: 4px solid #fff;
    }

    .workflow-step-line {
        position: absolute;
        top: 60px;
        left: 30px;
        width: 4px;
        height: calc(100% - 60px);
        background-color: #e9ecef;
        z-index: 1;
        transform: translateX(-50%);
    }

    .workflow-step:last-child .workflow-step-line {
        display: none;
    }

    .workflow-step-card {
        margin-left: 2rem;
        margin-bottom: 1rem;
        border: 1px solid #e9ecef;
        border-radius: 0.375rem;
        width: 100%;
        background-color: #fff;
        transition: all 0.3s ease;
    }

    .workflow-step-card-header {
        padding: 0.75rem 1.25rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .workflow-step-card-body {
        padding: 1.25rem;
        color: #6c757d;
    }

    .workflow-step.complete .workflow-step-icon {
        background-color: var(--theme-success);
        color: #fff;
    }
    .workflow-step.complete .workflow-step-line {
        background-color: var(--theme-success);
    }
    .workflow-step.complete .workflow-step-card {
        border-color: var(--theme-success);
    }
    .workflow-step.complete .workflow-step-card-body {
        color: #212529;
    }

    .workflow-step.pending .workflow-step-icon {
        background-color: var(--theme-warning);
        color: #212529;
    }
    .workflow-step.pending .workflow-step-line {
        background-color: var(--theme-warning);
    }
    .workflow-step.pending .workflow-step-card {
        border-color: var(--theme-warning);
        box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.075);
    }
    .workflow-step.pending .workflow-step-card-body {
        color: #212529;
    }
    
    .workflow-step.inactive .workflow-step-card-body {
        color: #adb5bd;
    }
    
    .info-card-list {
        list-style: none;
        padding-left: 0;
    }
    .info-card-list li {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    .info-card-list li:last-child {
        border-bottom: 0;
    }
    .info-card-list .item-label {
        font-weight: 500;
        color: #6c757d;
    }
    .info-card-list .item-value {
        font-weight: 600;
        color: #212529;
    }

</style>

<div class="row">

    <div class="col-lg-8">
        <div class="workflow-container">

            <div class="workflow-step 
                <?= ($status == 'draft') ? 'pending' : 'complete' ?>">
                <div class="workflow-step-icon">
                    <i class="bi bi-play-fill"></i>
                </div>
                <div class="workflow-step-line"></div>
                <div class="workflow-step-card">
                    <div class="workflow-step-card-header">
                        <h5 class="mb-0">Application</h5>
                    </div>
                    <div class="workflow-step-card-body">
                        <?php if ($status == 'draft'): ?>
                            <p class="mb-0 fw-bold">Status: Draft</p>
                            <p class="mb-0 small">You have not submitted your application. Please complete all document steps and submit at the Appication Form.</p>
                        <?php else: ?>
                            <p class="mb-0 fw-bold">Status: Submitted</p>
                            <p class="mb-0 small">Your application has been successfully submitted and is now in the review process.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="workflow-step <?= $dean_status ?>">
                <div class="workflow-step-icon">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="workflow-step-line"></div>
                <div class="workflow-step-card">
                    <div class="workflow-step-card-header">
                        <h5 class="mb-0">Dean</h5>
                    </div>
                    <div class="workflow-step-card-body">
                        <div class="row align-items-start g-3">
                            <div class="col-md-4">
                                <p class="mb-0 small">Approver:</p>
                                <p class="mb-0 fw-bold"><?= esc($dean_name ?? 'Dean') ?> (Dean)</p>
                            </div>
                            <div class="col-md-5">
                                <?php if (!empty($application['dean_remarks']) && $dean_status == 'complete'): ?>
                                    <h6 class="mb-1">Dean's Remarks</h6>
                                    <div class="p-3 bg-light border rounded">
                                        <div class="small text-muted mb-1">On <?= esc(date('d M Y H:i', strtotime($application['dean_decision_date'] ?? ''))) ?></div>
                                        <div><?= nl2br(esc($application['dean_remarks'])) ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <?php if ($dean_status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark fs-6">Waiting for verification</span>
                                <?php elseif ($dean_status == 'complete'): ?>
                                    <span class="badge bg-success fs-6">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary fs-6">Not Yet Processed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="workflow-step <?= $sprm_status ?>">
                <div class="workflow-step-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="workflow-step-line"></div>
                <div class="workflow-step-card">
                    <div class="workflow-step-card-header">
                        <h5 class="mb-0">Malaysian Anti-Corruption Commission (MACC/SPRM)</h5>
                    </div>
                    <div class="workflow-step-card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 small">Approver:</p>
                                <p class="mb-0 fw-bold"><?= esc($hr_name ?? 'HR') ?> (HR)</p> </div>
                            <?php if ($sprm_status == 'pending'): ?>
                                <span class="badge bg-warning text-dark fs-6">Waiting for verification</span>
                            <?php elseif ($sprm_status == 'complete'): ?>
                                <span class="badge bg-success fs-6">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary fs-6">Not Yet Processed</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="workflow-step <?= $hr_status ?>">
                <div class="workflow-step-icon">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div class="workflow-step-line"></div>
                <div class="workflow-step-card">
                    <div class="workflow-step-card-header">
                        <h5 class="mb-0">Human Resources (HR)</h5>
                    </div>
                    <div class="workflow-step-card-body">
                        <div class="row align-items-start g-3">
                            <div class="col-md-4">
                                <p class="mb-0 small">Approver:</p>
                                <p class="mb-0 fw-bold"><?= esc($hr_name ?? 'HR') ?> (HR)</p>
                                <?php if (!empty($approved_evaluators) && $hr_status == 'complete'): ?>
                                    <hr class="my-2" style="border-top: 1px solid #e9ecef;">
                                    <h6 class="mb-2 mt-3">Approved External Evaluators</h6>
                                    <ul class="mb-0 ps-3 small">
                                        <?php foreach ($approved_evaluators as $evName): ?>
                                            <li><?= esc($evName) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-5">
                                <?php if (!empty($application['hr_remarks']) && $hr_status == 'complete'): ?>
                                    <h6 class="mb-1">HR's Remarks</h6>
                                    <div class="p-3 bg-light border rounded mb-2">
                                        <div class="small text-muted mb-1">On <?= esc(date('d M Y H:i', strtotime($application['hr_decision_date'] ?? ''))) ?></div>
                                        <div><?= nl2br(esc($application['hr_remarks'])) ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <?php if ($hr_status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark fs-6">Waiting for verification</span>
                                <?php elseif ($hr_status == 'complete'): ?>
                                    <span class="badge bg-success fs-6">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary fs-6">Not Yet Processed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="workflow-step <?= ($status == 'approved') ? 'complete' : 'inactive' ?>">
                <div class="workflow-step-icon">
                    <i class="bi bi-flag-fill"></i>
                </div>
                <div class="workflow-step-card">
                    <div class="workflow-step-card-header">
                        <h5 class="mb-0">End</h5>
                    </div>
                    <div class="workflow-step-card-body">
                        <?php if ($status == 'approved'): ?>
                            <p class="mb-0 fw-bold">Status: Approved</p>
                            <p class="mb-0 small">Congratulations! Your promotion has been approved by the committee.</p>
                        <?php else: ?>
                            <p class="mb-0 small">The process is not yet complete.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div> </div> <div class="col-lg-4">
        
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-person-fill"></i> Application Summary</h5>
            </div>
            <div class="card-body">
                <ul class="info-card-list">
                    <li>
                        <span class="item-label">Applicant</span>
                        <span class="item-value"><?= esc($name) ?></span>
                    </li>
                    <li>
                        <span class="item-label">Staff ID</span>
                        <span class="item-value"><?= esc($staff_id) ?></span>
                    </li>
                    <li>
                        <span class="item-label">Position Applied</span>
                        <span class="item-value">
                            <?= esc($application['position_applied_for'] ?: 'N/A') ?>
                        </span>
                    </li>
                    <li>
                        <span class="item-label">Gred Applied</span>
                        <span class="item-value">
                            <?= esc($application['gred'] ?: 'N/A') ?>
                        </span>
                    </li>
                    <li>
                        <span class="item-label">Date Submitted</span>
                        <span class="item-value">
                            <?php if ($status == 'draft'): ?>
                                Not Submitted
                            <?php else: ?>
                                <?= esc(date('d M Y', strtotime($application['updated_at']))) ?>
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-question-circle-fill"></i> Help & Support</h5>
            </div>
            <div class="card-body">
                <p>If you have questions about your application status, please contact the HR department.</p>
                <ul class="list-unstyled">
                    <li>
                        <i class="bi bi-telephone-fill me-2"></i> 05-450 6344 /6365/6328/6350/6494/6610
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill me-2"></i> bsm@upsi.edu.my
                    </li>
                    <li>
                        <i class="bi bi-building me-2"></i> Chancellery, Sultan Abdul Jalil Shah Campus
                    </li>
                </ul>
                <a href="mailto:bsm@upsi.edu.my" class="btn btn-outline-secondary btn-sm">
                    Contact Us
                </a>
            </div>
        </div>

    </div> 
</div> 
