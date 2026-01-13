<?php $docType = $docType ?? 'other'; ?>
<?= $this->include('partials/promotion_stepper'); ?>

<div class="card shadow-sm">
    <div class="card-header text-center">
        <h5 class="mb-0">SPECIAL CRITERIA (KRITERIA KHUSUS)</h5>
    </div>
    
    <form action="/document/other/save" method="post">
        <?= csrf_field() ?>
        
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <div class="fw-bold mb-1"><?= session()->getFlashdata('error') ?></div>
                    <?php $errs = session()->getFlashdata('error_list'); if (!empty($errs) && is_array($errs)): ?>
                        <ul class="mb-0">
                            <?php foreach ($errs as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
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

            <?php
                $config          = $special_config ?? ['type' => 'none', 'label' => '', 'options' => [], 'compulsory_codes' => []];
                $selectedCodes   = $special_selected ?? [];
                $gradeLabel      = $application['gred'] ?? '';
                $trackLabelMap   = ['general' => 'Track 1 – General', 'teaching' => 'Track 2 – Teaching', 'research' => 'Track 3 – Research', 'leadership' => 'Track 4 – Leadership'];
                $trackKey        = $selection['selected_track'] ?? '';
                $trackLabel      = $trackLabelMap[$trackKey] ?? ucfirst($trackKey);
            ?>

            <div class="mb-4">
                <label class="form-label fw-bold">Special Criteria Profile</label>
                <div class="p-3 border rounded bg-light small">
                    <div><strong>Grade:</strong> <?= esc($gradeLabel ?: 'Not set') ?></div>
                    <div><strong>Selected Track:</strong> <?= esc($trackLabel ?: 'Not selected') ?></div>
                    <?php if (!empty($config['label'])): ?>
                        <div class="mt-1"><strong>Configuration:</strong> <?= esc($config['label']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
                // Normalize type
                $type = strtolower($config['type'] ?? 'none');

                // DS54 rules: Tracks 1-3 => "TIDAK BERKENAAN" (no special criteria)
                if (strpos($type, 'ds54_') === 0) {
                    $parts = explode('_', $type);
                    $trackPart = $parts[1] ?? '';
                    if (in_array($trackPart, ['t1','t2','t3'])) {
                        ?>
                        <div class="alert alert-info">
                            <strong>TIDAK BERKENAAN</strong><br>
                            Tiada syarat khusus untuk Gred DS54 pada Trek ini.
                        </div>
                        <?php
                        $showForm = false;
                    } else {
                        $showForm = true;
                    }
                } elseif (strpos($type, 'vk7_') === 0) {
                    $showForm = true;
                } elseif ($type === 'none') {
                    ?>
                    <div class="alert alert-info">
                        <strong>No special criteria configured for your current grade and track.</strong><br>
                        There is nothing to complete in this step for your profile. You may proceed directly to the Promotion Application Form.
                    </div>
                    <?php
                    $showForm = false;
                } else {
                    $showForm = true;
                }

                // Prepare default option sets when missing, based on rules provided
                if ($showForm) {
                    // DS54 / VK7 Track 4: 19-item leadership list
                    $leadershipList = [
                        'New infrastructure/facilities/policies that have a significant impact on the university.',
                        'Income generation of RM2 million based on PSU Pillar 4.',
                        'Number of Scopus articles per academic staff/postgraduate student in the faculty, as set by the university.',
                        'Number of citations per academic staff in the faculty, as set by the university.',
                        'Amount of international research networking reflected in Scopus articles.',
                        'SETARA rating of 5★.',
                        'MyRA performance moving towards 5★.',
                        'Total research grants by faculty/PTj of RM2 million.',
                        'At least one new academic programme or programme review.',
                        'International accreditation.',
                        'Audit rating of at least 80%.',
                        'Graduate-on-time (GOT) rate of 95% for undergraduates, according to the UPSI strategic plan OD.',
                        'Graduate employability (GE) rate of 90% for undergraduates.',
                        'Delivery of 10 consultancy projects in the field of expertise, OR total consultancy fees earned of at least RM100K.',
                        'Three active international MoU/MoA collaborations with institutions ranked in the Top 1000 of QS‑WUR.',
                        'Outstanding student development (student mobility, entrepreneurship, innovation, exhibitions, competitions, leadership, teaching practicum abroad, or external recognitions awarded to students).',
                        '100% of CPD credits for the PTj are achieved.',
                        'Membership in a national/international committee in the field of expertise – as Chair/Deputy Chair/Member.',
                        'Visibility through print and electronic media / webinars / awards at University, National, or International level.'
                    ];

                    // VK7 specific sets
                    $vk7_t1_rules = 'Either: at least 2 recognitions/awards; OR: leads a new programme / programme review / guideline / policy / MOOC / similar initiative that improves the quality of the faculty’s academic programmes.';
                    $vk7_t2_compulsory = [
                        'Teaching & Learning reference expert (6 internal, 3 external – 6DN/3LN).',
                        'At least 2 recognitions in teaching & learning (PdP).',
                        'Application of 4 innovation/research outputs (e.g. prototype/copyright) in teaching & learning, aligned with current pedagogy/technology inside and outside the university.'
                    ];
                    $vk7_t2_optional = [
                        'Leads new programme or programme review (at national/international level as chair).',
                        'Visibility – at least 5 appearances in print and electronic media.',
                        'External examiner/assessor (journal, manuscript, or promotion).',
                        'MOOC.'
                    ];
                    $vk7_t3_options = [
                        'At least 2 recognitions/awards in research.',
                        'Granted Intellectual Property (IP).',
                        'Visibility – at least 5 appearances in print and electronic media.'
                    ];

                    // If no options exist and we are in a leadership track, populate leadership options
                    if (in_array($type, ['ds54_t4','vk7_t4']) && empty($config['options'])) {
                        $opts = [];
                        foreach ($leadershipList as $i => $txt) {
                            $opts[] = ['code' => 'lead_' . ($i+1), 'label' => $txt];
                        }
                        $config['options'] = $opts;
                    }

                    // VK7 Track2: ensure compulsory and optional options exist
                    if ($type === 'vk7_t2' && empty($config['options'])) {
                        $opts = [];
                        $i = 1;
                        foreach ($vk7_t2_compulsory as $txt) {
                            $opts[] = ['code' => 'vk7_t2_comp_' . $i, 'label' => $txt];
                            $i++;
                        }
                        foreach ($vk7_t2_optional as $txt) {
                            $opts[] = ['code' => 'vk7_t2_opt_' . $i, 'label' => $txt];
                            $i++;
                        }
                        $config['options'] = $opts;
                        $config['compulsory_codes'] = array_column(array_slice($opts, 0, 3), 'code');
                    }

                    // VK7 Track3: ensure options exist
                    if ($type === 'vk7_t3' && empty($config['options'])) {
                        $opts = [];
                        foreach ($vk7_t3_options as $i => $txt) {
                            $opts[] = ['code' => 'vk7_t3_' . ($i+1), 'label' => $txt];
                        }
                        $config['options'] = $opts;
                    }

                    // Render form area
                    ?>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Special Criteria (Syarat Khusus)</label>
                        <p class="small mb-2">
                            <?php if (in_array($type, ['ds54_t4','vk7_t4'])): ?>
                                Please choose <strong>exactly 5</strong> criteria from the list below.
                            <?php elseif ($type === 'vk7_t1'): ?>
                                <?= esc($vk7_t1_rules) ?>
                            <?php elseif ($type === 'vk7_t2'): ?>
                                Please choose <strong>5 criteria in total</strong> – all three criteria marked with an asterisk (*) are <strong>compulsory</strong>, plus any two of the remaining options.
                            <?php elseif ($type === 'vk7_t3'): ?>
                                Please choose <strong>at least 1</strong> research special criterion from the list below.
                            <?php endif; ?>
                        </p>

                        <?php if (!empty($config['options'])): ?>
                            <select name="special_criteria[]" id="specialCriteriaSelect" class="form-select" multiple size="8">
                                <?php foreach ($config['options'] as $opt): 
                                    $code   = $opt['code'];
                                    $label  = $opt['label'];
                                    $isComp = in_array($code, $config['compulsory_codes'] ?? [], true);
                                    $sel    = in_array($code, old('special_criteria', $selectedCodes) ?? [], true) ? 'selected' : '';
                                ?>
                                    <option value="<?= esc($code) ?>" <?= $sel ?> data-compulsory="<?= $isComp ? '1' : '0' ?>">
                                        <?= $isComp ? '* ' : '' ?><?= esc($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Hold Ctrl (Windows) or Command (Mac) to select multiple items.</div>
                        <?php else: ?>
                            <div class="alert alert-secondary small mb-0">No criteria are defined for this profile.</div>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            ?>

        </div>

        <?php if ($config['type'] !== 'none'): ?>
            <div class="card-footer text-end d-flex justify-content-between">
                <div></div>
                <button type="submit" class="btn btn-theme-primary">
                    <i class="bi bi-check-circle-fill"></i> Save
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>

<div class="row mt-4">
    <div class="col-12 d-flex justify-content-end gap-2">
        <a href="/document" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Timeline
        </a>
        
        <a href="/document/promotion-application" class="btn btn-theme-primary">
            Application Form <i class="bi bi-file-text ms-1"></i>
        </a>
    </div>
</div>
