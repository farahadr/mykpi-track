<style>
    .data-group { margin-bottom: 1.5rem; }
    .data-label { font-weight: 600; color: #6c757d; margin-bottom: 0.25rem; }
    .data-value { font-size: 1.1rem; color: #212529; padding: 0.75rem 1rem; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.375rem; }
    .data-value-long { white-space: pre-wrap; line-height: 1.6; }
    .data-value-check { font-size: 1.1rem; color: var(--theme-success); font-weight: 600; }
    .data-value-missing { font-size: 1.1rem; color: #6c757d; font-style: italic; }
    
    /* Fix for the black lines */
    hr.section-divider {
        border: 0;
        border-top: 1px solid #dee2e6;
        margin: 2rem 0;
        opacity: 1;
    }
</style>

<?php
$selection = $applicant_track;
$current_role = session()->get('role');
// HR can only edit JKKPU/remarks while application is at HR stage
$hr_can_edit = $hr_can_edit ?? false;
?>

<div class="row">
    <div class="col-lg-12">
        
        <h5 class="mb-3 text-primary">Track Selection Details</h5>
        
        <div class="data-group">
            <div class="data-label">Selection Type</div>
            <div class="data-value">
                <?php if ($selection['selection_type'] == 'first_time'): ?>
                    First Time Selection
                <?php elseif ($selection['selection_type'] == 'track_change'): ?>
                    Track Change
                <?php else: ?>
                    <span class="data-value-missing">Not selected</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="data-group">
            <div class="data-label">Selected Track</div>
            <div class="data-value text-uppercase fw-bold">
                <?php if ($selection['selected_track'] == 'teaching'): ?>
                    Teaching Track
                <?php elseif ($selection['selected_track'] == 'leadership'): ?>
                    Leadership Track
                <?php elseif ($selection['selected_track'] == 'research'): ?>
                    Research Track
                <?php elseif ($selection['selected_track'] == 'general'): ?>
                    General Track
                <?php else: ?>
                    <span class="data-value-missing">Not selected</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($selection['selection_type'] == 'change'): ?>
            <div class="data-group">
                <div class="data-label">Justification for Change</div>
                <div class="data-value data-value-long">
                    <?php if (!empty($selection['justification'])): ?>
                        <?= esc($selection['justification']) ?>
                    <?php else: ?>
                        <span class="data-value-missing">No justification provided.</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="data-group">
            <div class="data-label">Applicant Agreement (Track Selection)</div>
            <?php if ($selection['applicant_agree']): ?>
                <div class="data-value-check">
                    <i class="bi bi-check-circle-fill"></i>
                    Agreed on <?= date('d M Y', strtotime($selection['applicant_date'])) ?>
                </div>
            <?php else: ?>
                <div class="data-value-missing">
                    Not agreed.
                </div>
            <?php endif; ?>
        </div>

        <hr class="section-divider">
        <?php if ($current_role == 'hr' && empty($selection['jkkpu_meeting_no']) && $hr_can_edit): ?>
            
            <h4 class="mb-4 text-danger text-center">HR Verification & JKKPU Details</h4>
            
            <form action="/approval/save_track" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="user_id" value="<?= $selection['user_id'] ?>">

                <div class="card mb-4 shadow-sm border-primary">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i> JKKPU Meeting Information</h6>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">JKKPU Meeting No.</label>
                                <input type="text" class="form-control" name="jkkpu_meeting_no" 
                                       value="<?= esc($selection['jkkpu_meeting_no'] ?? '') ?>" 
                                       placeholder="e.g. 3/2024" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Meeting Date</label>
                                <input type="date" class="form-control" name="jkkpu_date" 
                                       value="<?= esc($selection['jkkpu_date'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Year</label>
                                <input type="number" class="form-control" name="jkkpu_year" 
                                       value="<?= esc($selection['jkkpu_year'] ?? date('Y')) ?>" 
                                       placeholder="e.g. 2024" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="hr_verify_remarks" class="form-label fs-5 fw-bold">HR Remarks (Required)</label>
                    <textarea class="form-control" id="hr_verify_remarks" name="hr_verify_remarks" rows="4" 
                              placeholder="Enter verification notes here..." required><?= esc($selection['hr_verify_remarks'] ?? '') ?></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">This action is final and cannot be undone.</small>
                    <div>
                        <button type="submit" name="decision" value="reject" class="btn btn-danger">
                            <i class="bi bi-x-circle-fill"></i> Reject
                        </button>
                        <button type="submit" name="decision" value="approve" class="btn btn-success ms-2">
                            Save Verification & Next <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>

        <?php else: ?>
            
            <?php if(!empty($selection['jkkpu_meeting_no'])): ?>
                <h5 class="mb-3 text-primary">JKKPU Verification</h5>
                <div class="alert alert-info">
                    <strong><i class="bi bi-check-circle-fill"></i> Verified by HR:</strong> <br>
                    Meeting No. <?= esc($selection['jkkpu_meeting_no']) ?> 
                    on <?= date('d M Y', strtotime($selection['jkkpu_date'])) ?> 
                    (Year: <?= esc($selection['jkkpu_year']) ?>)
                    
                    <?php if(!empty($selection['hr_verify_remarks'])): ?>
                        <hr>
                        <strong>Remarks:</strong> <?= esc($selection['hr_verify_remarks']) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>