<?php $docType = $docType ?? 'track-selection'; ?>
<?= $this->include('partials/promotion_stepper'); ?>

<?php
    $currentRole = session()->get('role');
    // Lock applies only to lecturers; HR/Dean may still edit.
    $isWorkflowLocked = !empty($workflow_locked) && $currentRole === 'lecturer';
    $canEditTrack = in_array($currentRole, ['hr', 'dean']);
?>

<div class="card shadow-sm">

    <div class="card-header text-center">
        <h5 class="mb-0">TRACK SELECTION / TRACK CHANGE FORM</h5>
    </div>

    <form action="/document/track-selection/save" method="post">
        <?= csrf_field() ?>
        
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if ($isWorkflowLocked): ?>
                <div class="alert alert-warning small mb-3">
                    Your promotion application has been submitted and is under review. Track selection changes are temporarily locked.
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label fw-bold">1) Please tick (✓) the boxes provided:</label>
                <div class="form-check">
                          <input class="form-check-input" type="radio" name="selection_type" id="radioFirstTime" value="first_time"
                              <?= ($selection['selection_type'] ?? '') == 'first_time' ? 'checked' : '' ?> required <?= $isWorkflowLocked ? 'disabled' : '' ?> >
                    <label class="form-check-label" for="radioFirstTime">
                        First time Track selection
                    </label>
                </div>
                <div class="form-check">
                          <input class="form-check-input" type="radio" name="selection_type" id="radioTrackChange" value="track_change"
                              <?= ($selection['selection_type'] ?? '') == 'track_change' ? 'checked' : '' ?> required <?= $isWorkflowLocked ? 'disabled' : '' ?> >
                    <label class="form-check-label" for="radioTrackChange">
                        Track change (for officers who have made a track selection before)
                    </label>
                </div>
                
                <div id="justificationBox" class="mt-3" style="display: none;">
                    <label for="justification" class="form-label">Please state justification in a separate attachment. State the track that has been selected previously:</label>
                    <textarea class="form-control" id="justification" name="justification" rows="3" <?= $isWorkflowLocked ? 'disabled' : '' ?>><?= esc($selection['justification'] ?? '') ?></textarea>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-bold">2) Track selected:</label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="selected_track" id="radioTeaching" value="teaching"
                                <?= ($selection['selected_track'] ?? '') == 'teaching' ? 'checked' : '' ?> required <?= ($canEditTrack && !$isWorkflowLocked) ? '' : 'disabled' ?>>
                            <label class="form-check-label" for="radioTeaching">Teaching Track</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="selected_track" id="radioLeadership" value="leadership"
                                <?= ($selection['selected_track'] ?? '') == 'leadership' ? 'checked' : '' ?> required <?= ($canEditTrack && !$isWorkflowLocked) ? '' : 'disabled' ?>>
                            <label class="form-check-label" for="radioLeadership">Leadership Track</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="selected_track" id="radioResearch" value="research"
                                <?= ($selection['selected_track'] ?? '') == 'research' ? 'checked' : '' ?> required <?= ($canEditTrack && !$isWorkflowLocked) ? '' : 'disabled' ?>>
                            <label class="form-check-label" for="radioResearch">Research Track</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="selected_track" id="radioGeneral" value="general"
                                <?= ($selection['selected_track'] ?? '') == 'general' ? 'checked' : '' ?> required <?= ($canEditTrack && !$isWorkflowLocked) ? '' : 'disabled' ?>>
                            <label class="form-check-label" for="radioGeneral">General Track</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">3) Confirmation:</label>
                <div class="p-3 border rounded bg-light">
                    <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="applicant_agree" id="checkApplicantAgree" value="1"
                               <?= ($selection['applicant_agree'] == 1) ? 'checked' : '' ?> required <?= $isWorkflowLocked ? 'disabled' : '' ?> >
                        <label class="form-check-label" for="checkApplicantAgree">
                            <strong>Agree by Applicants</strong>
                        </label>
                        <p class="text-muted small">By checking this box, I confirm that the information provided is accurate. This will be dated upon saving.</p>
                    </div>
                </div>
            </div>

            <div class="alert alert-info small">
                <strong>Note:</strong>
                <ol class="mb-0">
                    <li>For <strong>FIRST TIME</strong> track selection, a copy of the completed form is given to the administration managing the promotion for record purposes at the faculty level AND the original copy must be submitted to BSM for record purposes. </li>
                    <li>For <strong>TRACK CHANGES</strong>, approval is at the University Promotion Committee (JKKPU) level. The completed form is submitted to BSM stating the justification for the change for JKKPU consideration.</li>
                </ol>
            </div>

        </div>

        <div class="card-footer text-end d-flex justify-content-between">
            <div></div>
            <button type="submit" class="btn btn-theme-primary" <?= $isWorkflowLocked ? 'disabled' : '' ?> >
                <i class="bi bi-save"></i> Save Selection
            </button>
        </div>
    </form>
</div>

<div class="row mt-4">
    <div class="col-12 d-flex justify-content-end gap-2">
        <a href="/document" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Timeline
        </a>
        
        <?php if ($nextLink): ?>
            <a href="<?= esc($nextLink) ?>" class="btn btn-theme-primary">
                Next: <?= esc($nextTitle) ?> <i class="bi bi-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trackChangeRadio = document.getElementById('radioTrackChange');
        const firstTimeRadio = document.getElementById('radioFirstTime');
        const justificationBox = document.getElementById('justificationBox');

        function toggleJustification() {
            if (trackChangeRadio.checked) {
                justificationBox.style.display = 'block';
            } else {
                justificationBox.style.display = 'none';
            }
        }

        // Run on page load
        toggleJustification();

        // Add event listeners
        trackChangeRadio.addEventListener('change', toggleJustification);
        firstTimeRadio.addEventListener('change', toggleJustification);
    });
</script>