<?php $docType = 'promotion-application'; ?>
<?= $this->include('partials/promotion_stepper'); ?>
<form action="/document/promotion-application/save" method="post">
    <?= csrf_field() ?>
    
    <div class="card shadow-sm">
        <div class="card-header text-center">
            <h5 class="mb-0">APPLICATION FORM FOR PROMOTION OF ACADEMIC STAFF</h5>
            <h6 class="mb-0 fw-normal">(EDUCATIONAL SERVICE OFFICER)</h6>
            <h6 class="mb-0 fw-normal">SULTAN IDRIS UNIVERSITY OF EDUCATION</h6>
        </div>
        
        <div class="card-body">
            <?php $successMessage = session()->getFlashdata('success'); ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-danger border-2">
                    <div class="d-flex align-items-start">
                        <div class="me-2 mt-1">
                            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold mb-1">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                            <?php $errs = session()->getFlashdata('error_list'); if (!empty($errs) && is_array($errs)): ?>
                                <ul class="mb-0">
                                    <?php foreach ($errs as $err): ?>
                                        <li><?= esc($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php $warns = session()->getFlashdata('warning_list'); if (!empty($warns) && is_array($warns)): ?>
                <div class="alert alert-warning">
                    <div class="fw-bold mb-1">Please verify the following:</div>
                    <ul class="mb-0">
                        <?php foreach ($warns as $w): ?>
                            <li><?= esc($w) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php $selectedDiscipline = strtoupper($application['discipline'] ?? ''); ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="position_applied_for" class="form-label fw-bold">POSITION APPLIED FOR</label>
                    <input type="text" class="form-control" id="position_applied_for" name="position_applied_for" 
                           placeholder="Associate Professor"
                           value="<?= esc($application['position_applied_for'] ?? '') ?>" readonly disabled>
                </div>
                <div class="col-md-6">
                    <label for="gred" class="form-label fw-bold">GRED</label>
                    <input type="text" class="form-control" id="gred" name="gred" 
                           placeholder="DS54"
                           value="<?= esc($application['gred'] ?? '') ?>" readonly disabled>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label for="discipline" class="form-label fw-bold">DISCIPLINE</label>
                    <input type="text" class="form-control" id="discipline" 
                           value="<?= esc($selectedDiscipline ?: 'Not Set') ?>"
                           readonly disabled>
                    <input type="hidden" name="discipline" value="<?= esc($selectedDiscipline) ?>">
                </div>
            </div>
            <hr>
            <p class="text-muted">
                <strong>GUIDELINES FOR APPLICANTS</strong><br>
                1. Only one (1) copy of the application form is required to be submitted.<br>
                2. Applicants are required to submit the Application Form and relevant documents through the Head of Department as follows:
                i. Copies of other certificates (skills/courses); and
                ii. Latest "Curriculum-vitae" (CV).
            </p>
            <hr>

            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    SECTION 1: PERSONAL INFORMATION
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">1. Name</label>
                            <input type="text" class="form-control" value="<?= esc($user['name']) ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="nation_card_no" class="form-label">2. IC</label>
                            <input type="text" class="form-control" id="nation_card_no" name="nation_card_no" 
                                   placeholder="900101-14-1234"
                                   value="<?= esc($application['nation_card_no'] ?? $profile['ic_passport'] ?? '') ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="employee_no" class="form-label">Employee No.</label>
                            <input type="text" class="form-control" id="employee_no" value="<?= esc($user['staff_id']) ?>" readonly disabled>
                        </div>
                         <div class="col-12">
                            <label class="form-label">3. Date of Birth</label>
                            <input type="date" class="form-control" value="<?= esc($profile['date_of_birth'] ?? '') ?>" readonly disabled>
                            <div class="form-text">Data from "My Profile" page.</div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">4. Address</label>
                            <?php
                                $address = [
                                    $profile['address_line1'] ?? '', $profile['address_line2'] ?? '',
                                    $profile['postcode'] ?? '', $profile['city'] ?? '',
                                    $profile['state'] ?? '', $profile['country'] ?? ''
                                ];
                                $fullAddress = implode(', ', array_filter($address));
                            ?>
                            <textarea class="form-control" rows="3" readonly disabled><?= esc($fullAddress) ?></textarea>
                            <div class="form-text">Data from "My Profile" page.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="current_position_grade" class="form-label">5. Current Position and Grade</label>
                            <input type="text" class="form-control" id="current_position_grade" name="current_position_grade" 
                                   value="<?= esc($profile['current_position_grade'] ?? '') ?>" readonly disabled>
                            <div class="form-text">Data from "My Profile" page.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="responsibility_centre" class="form-label">6. Responsibility Centre (RC)</label>
                            <input type="text" class="form-control" id="responsibility_centre" name="responsibility_centre" 
                                   placeholder="Faculty of Computing and Meta-Technology"
                                   value="<?= esc($application['responsibility_centre'] ?? '') ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="office_phone_no" class="form-label">7. Office Telephone No.</label>
                            <input type="text" class="form-control" id="office_phone_no" name="office_phone_no" 
                                   placeholder="05-450xxxx"
                                   value="<?= esc($application['office_phone_no'] ?? '') ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="mobile_phone_no" class="form-label">8. Mobile Telephone No.</label>
                            <input type="text" class="form-control" id="mobile_phone_no" name="mobile_phone_no" 
                                   placeholder="012-3456789"
                                   value="<?= esc($application['mobile_phone_no'] ?? $profile['phone_mobile'] ?? '') ?>" readonly disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    SECTION 2: SERVICE INFORMATION
                </div>
                <div class="card-body">
                    <div class="row g-3">
                           <div class="col-md-6">
                            <label for="date_appointment_current" class="form-label">1. Date of Appointment to Current Position</label>
                            <input type="date" class="form-control" id="date_appointment_current" name="date_appointment_current" 
                                placeholder="YYYY-MM-DD"
                                value="<?= esc($application['date_appointment_current'] ?? '') ?>" readonly disabled>
                           </div>
                        <div class="col-md-6">
                            <label for="date_appointment_service" class="form-label">2. Date of Permanent Appointment at UPSI</label>
                            <input type="date" class="form-control" id="date_appointment_service" name="date_appointment_service" 
                                placeholder="YYYY-MM-DD"
                                value="<?= esc($application['date_appointment_service'] ?? '') ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="date_confirmation" class="form-label">3. Date of Confirmation in Position</label>
                            <input type="date" class="form-control" id="date_confirmation" name="date_confirmation" 
                                placeholder="YYYY-MM-DD"
                                value="<?= esc($application['date_confirmation'] ?? '') ?>" readonly disabled>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">4. Annual Performance Appraisal Report (LNPT)</label>
                            
                            <div class="form-control" style="background-color: #e9ecef; color: #495057; min-height: 80px;">
                                <?= nl2br(esc($application['lnpt_scores'] ?? 'No LNPT data available.')) ?>
                            </div>
                            
                            <input type="hidden" name="lnpt_scores" value="<?= esc($application['lnpt_scores'] ?? '') ?>">
                            
                        </div>
                        <div class="col-12">
                            <label class="form-label">5. Free from Disciplinary Action</label>
                            <div>
                                <input class="form-check-input" type="radio" name="free_from_disciplinary" id="disciplinary_yes" value="1" <?= ($application['free_from_disciplinary'] ?? 1) == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="disciplinary_yes">YES</label>
                                <input class="form-check-input ms-3" type="radio" name="free_from_disciplinary" id="disciplinary_no" value="0" <?= ($application['free_from_disciplinary'] ?? 1) == 0 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="disciplinary_no">NO</label>
                            </div>
                        </div>
                        
                        <div id="disciplinary_details" class="row g-3 mt-0" style="display: <?= ($application['free_from_disciplinary'] ?? 1) == 0 ? 'flex' : 'none' ?>;">
                            <div class="col-md-6">
                                <label for="disciplinary_type" class="form-label">If NO, please state Type of Sentence:</label>
                                <input type="text" class="form-control" id="disciplinary_type" name="disciplinary_type" 
                                       placeholder="Warning Letter / Suspension"
                                       value="<?= esc($application['disciplinary_type'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="disciplinary_date" class="form-label">Date of Sentence:</label>
                                <input type="date" class="form-control" id="disciplinary_date" name="disciplinary_date" 
                                       placeholder="YYYY-MM-DD"
                                       value="<?= esc($application['disciplinary_date'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">6. Passed Property Declaration (latest 5 years)</label>
                            <div>
                                <input class="form-check-input" type="radio" name="passed_property_declaration" id="property_yes" value="1" <?= ($application['passed_property_declaration'] ?? 0) == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="property_yes">YES</label>
                                <input class="form-check-input ms-3" type="radio" name="passed_property_declaration" id="property_no" value="0" <?= ($application['passed_property_declaration'] ?? 0) == 0 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="property_no">NO</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="property_notes" class="form-label">Approval Date Property Declaration:</label>
                            <input type="text" class="form-control" id="property_notes" name="property_notes" 
                                   value="<?= esc($application['property_notes'] ?? '') ?>" placeholder="20 Jan 2024" readonly disabled>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    SECTION 3: USE OF HUMAN RESOURCES DIVISION (BSM)
                </div>
                <div class="card-body bg-light">
                    <fieldset disabled>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">1. Passed Malaysian Anti-Corruption Commission (MACC) Integrity Screening</label>
                                <div>
                                    <input class="form-check-input" type="radio" name="passed_macc" id="macc_yes" value="1" <?= ($application['passed_macc'] ?? 0) == 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="macc_yes">YES</label>
                                    <input class="form-check-input ms-3" type="radio" name="passed_macc" id="macc_no" value="0" <?= ($application['passed_macc'] ?? 0) == 0 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="macc_no">NO</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">2. Free from Being Listed as a Hard-core Debtor of Education Borrower by Education Loan Institutions</label>
                                <div>
                                    <input class="form-check-input" type="radio" name="free_from_education_loan" id="loan_yes" value="1" <?= ($application['free_from_education_loan'] ?? 0) == 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="loan_yes">YES</label>
                                    <input class="form-check-input ms-3" type="radio" name="free_from_education_loan" id="loan_no" value="0" <?= ($application['free_from_education_loan'] ?? 0) == 0 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="loan_no">NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    SECTION 4: APPLICANT'S DECLARATION
                </div>
                <div class="card-body">
                    <p>I am fully aware that this promotion may result in me being transferred to another position. Therefore, I am:</p>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="applicant_agree_transfer" id="transfer_willing" value="1" <?= (isset($application['applicant_agree_transfer']) && $application['applicant_agree_transfer'] == 1) ? 'checked' : '' ?> required>
                            <label class="form-check-label" for="transfer_willing">Willing</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="applicant_agree_transfer" id="transfer_not_willing" value="0" <?= (isset($application['applicant_agree_transfer']) && $application['applicant_agree_transfer'] == 0) ? 'checked' : '' ?> required>
                            <label class="form-check-label" for="transfer_not_willing">Not willing</label>
                        </div>
                    </div>
                    <p class="mt-2">to be transferred / fill any successor position arising from this promotion.</p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="applicant_agree_success" id="agree_success" value="1" <?= (isset($application['applicant_agree_success']) && $application['applicant_agree_success'] == 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="agree_success">I agree that the placement decision is final.</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="applicant_agree_placement" id="agree_placement" value="1" <?= (isset($application['applicant_agree_placement']) && $application['applicant_agree_placement'] == 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="agree_placement">I declare that the information provided is true and correct. I understand that if there is any false information, this application will be immediately cancelled.</label>
                    </div>

                    <hr>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="acknowledgement_agree" id="acknowledgement_agree" value="1" <?= (isset($application['acknowledgement_agree']) && $application['acknowledgement_agree'] == 1) ? 'checked' : '' ?> required>
                        <label class="form-check-label fw-bold" for="acknowledgement_agree">
                            I Agree and Confirm
                        </label>
                        <p class="text-muted small">By checking this box, I confirm all declarations above. This will be dated upon saving.</p>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    SECTION 5: DEAN CERTIFICATE
                </div>
                <div class="card-body bg-light">
                    <fieldset disabled>
                        <p>1. It is confirmed that the above information is correct and that this candidate has fulfilled the requirements to be considered for promotion to the position applied for.</p>
                        <p>2. This officer's application for promotion is:</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="hod_approval" id="hod_supported">
                            <label class="form-check-label" for="hod_supported">Supported</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="hod_approval" id="hod_not_supported">
                            <label class="form-check-label" for="hod_not_supported">Not Supported</label>
                        </div>
                    </fieldset>
                </div>
            </div>

            <div class="alert alert-warning small">
                <strong><i class="bi bi-exclamation-triangle-fill"></i> Important Note:</strong>
                <p class="mb-0">Once you click "Submit Application," your document package will be finalized and sent for review. You will no longer be able to edit the contents of Steps 1–12 unless your submission is returned/rejected by an administrator.</p>
            </div>

        </div> 
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="/document" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Timeline
            </a>
            <button type="submit" class="btn btn-theme-primary">
                <i class="bi bi-save"></i> Submit Application
            </button>
        </div>
    </div>

    <!-- Submit confirmation modal -->
    <div class="modal fade" id="confirmSubmitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg confirm-modal">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body text-center py-4 px-4">
                    <h5 class="fw-bold mb-2">Are you sure?</h5>
                    <p class="text-muted mb-3">Are you sure you want to submit this application form? This action cannot be undone.</p>
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success px-4" id="confirmSaveBtn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submission success modal -->
    <div class="modal fade" id="submissionSuccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg text-center p-4 success-modal">
                <div class="mb-3">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                        <i class="bi bi-check-lg text-success fs-3"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-2">Submission Successful!</h5>
                <p class="text-muted mb-3">Thank you for your submission. Your promotion application has been recorded and will be processed.</p>
                <a href="/dashboard" class="btn btn-success px-4">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const disciplinaryYes = document.getElementById('disciplinary_yes');
        const disciplinaryNo = document.getElementById('disciplinary_no');
        const detailsBox = document.getElementById('disciplinary_details');
        const promotionForm = document.querySelector('form[action="/document/promotion-application/save"]');
        const modalEl = document.getElementById('confirmSubmitModal');
        const confirmBtn = document.getElementById('confirmSaveBtn');

        // Always show confirmation modal before submitting the application form
        if (promotionForm && modalEl && confirmBtn && window.bootstrap) {
            const modal = new bootstrap.Modal(modalEl);
            promotionForm.addEventListener('submit', function (e) {
                e.preventDefault();
                modal.show();
            });

            confirmBtn.addEventListener('click', function () {
                modal.hide();
                promotionForm.submit();
            });
        }

        function toggleDetails() {
            if (disciplinaryNo.checked) {
                detailsBox.style.display = 'flex';
            } else {
                detailsBox.style.display = 'none';
            }
        }
        
        disciplinaryYes.addEventListener('change', toggleDetails);
        disciplinaryNo.addEventListener('change', toggleDetails);
    });
</script>

<?php if (!empty($successMessage)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const successEl = document.getElementById('submissionSuccessModal');
        if (successEl && window.bootstrap) {
            const successModal = new bootstrap.Modal(successEl);
            successModal.show();
        }
    });
</script>
<?php endif; ?>

<style>
    .confirm-modal { border-radius: 18px; }
    .success-modal { border-radius: 18px; }
</style>
