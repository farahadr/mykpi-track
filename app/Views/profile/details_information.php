<style>
    .form-group-read-only {
        position: relative;
    }
    .form-group-read-only .form-control[readonly] {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
    .form-group-read-only .lock-icon {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        color: #6c757d;
    }
</style>

<div class="row">

    <div class="col-lg-12">
    <form action="/profile/details/save" method="post">
            <?= csrf_field() ?>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Details Information</h5>
                </div>
                <div class="card-body">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="staff_id" class="form-label">Staff ID</label>
                            <input type="text" class="form-control" id="staff_id" value="<?= esc($user['staff_id']) ?>" readonly disabled>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" value="<?= esc($user['name']) ?>" readonly disabled>
                        </div>

                        <div class="col-md-6">
                            <label for="current_position_grade" class="form-label">Current Position & Grade</label>
                            <input type="text" class="form-control" id="current_position_grade" name="current_position_grade" 
                                   value="<?= esc($profile['current_position_grade'] ?? '') ?>" placeholder="Senior Lecturer DS54">
                        </div>

                        <div class="col-md-6">
                            <label for="date_appointment_current" class="form-label">Date of Appointment to Current Position</label>
                            <div class="form-group-read-only">
                                <input type="date" class="form-control" id="date_appointment_current" name="date_appointment_current"
                                       value="<?= esc($application['date_appointment_current'] ?? '') ?>" readonly>
                                <i class="bi bi-lock-fill lock-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="lecturer_field" class="form-label">Field of Lecturer</label>
                            <input type="text" class="form-control" id="lecturer_field" name="lecturer_field" 
                                   value="<?= esc($profile['lecturer_field'] ?? '') ?>" placeholder="Software Engineering">
                        </div>

                        <div class="col-md-6">
                            <label for="years_of_service" class="form-label">Years of Service (at UPSI)</label>
                            <input type="number" class="form-control" id="years_of_service" name="years_of_service" 
                                   value="<?= esc($profile['years_of_service'] ?? '') ?>" placeholder="5">
                        </div>

                        <div class="col-md-6">
                            <label for="selected_track" class="form-label">Selected Track</label>
                            <select class="form-select" id="selected_track" name="selected_track" disabled>
                                <option value="" <?= ($selection['selected_track'] ?? '') == '' ? 'selected' : '' ?>>-- Please Select --</option>
                                <option value="teaching" <?= ($selection['selected_track'] ?? '') == 'teaching' ? 'selected' : '' ?>>Teaching Track</option>
                                <option value="leadership" <?= ($selection['selected_track'] ?? '') == 'leadership' ? 'selected' : '' ?>>Leadership Track</option>
                                <option value="research" <?= ($selection['selected_track'] ?? '') == 'research' ? 'selected' : '' ?>>Research Track</option>
                                <option value="general" <?= ($selection['selected_track'] ?? '') == 'general' ? 'selected' : '' ?>>General Track</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Passed Property Declaration</label>
                            <div class="form-group-read-only">
                                <?php
                                    $passedRaw = $application['passed_property_declaration'] ?? null;
                                    $passedDisplay = '';
                                    if ($passedRaw === 1 || $passedRaw === '1') {
                                        $passedDisplay = 'Yes';
                                    } elseif ($passedRaw === 0 || $passedRaw === '0') {
                                        $passedDisplay = 'No';
                                    }
                                ?>
                                <input type="text" class="form-control" value="<?= esc($passedDisplay) ?>" readonly>
                                <i class="bi bi-lock-fill lock-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="administrative_position" class="form-label">Administrative Position (if any)</label>
                            <div class="form-group-read-only">
                                <input type="text" class="form-control" id="administrative_position" name="administrative_position"
                                       value="<?= esc($profile['administrative_position'] ?? '') ?>" placeholder="Executive Assistant" readonly>
                                <i class="bi bi-lock-fill lock-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="year_of_admin_position" class="form-label">Year of Administrative Position</label>
                            <div class="form-group-read-only">
                                <input type="text" class="form-control" id="year_of_admin_position" name="year_of_admin_position"
                                       value="<?= esc($profile['year_of_admin_position'] ?? '') ?>" placeholder="1" readonly>
                                <i class="bi bi-lock-fill lock-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="cpd_value" class="form-label">Individually CPD Value</label>
                            <div class="form-group-read-only">
                                <?php 
                                    $cpdDisplay = $profile['cpd_value'] ?? ($application['cpd_value'] ?? '');
                                    if (is_numeric($cpdDisplay)) {
                                        $cpdDisplay = rtrim(rtrim(number_format((float)$cpdDisplay, 2, '.', ''), '0'), '.');
                                    }
                                ?>
                                <input type="text" class="form-control" id="cpd_value" name="cpd_value"
                                       value="<?= esc($cpdDisplay) ?>" placeholder="80%" readonly>
                                <i class="bi bi-lock-fill lock-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-theme-primary">
                        <i class="bi bi-save"></i> Save Details
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>