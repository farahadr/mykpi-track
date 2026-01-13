<style>
    .verification-meta-label { font-weight: 600; color: #4b5563; }
    /* Metric widget: solid color and uniform size */
    .metric-card {
        border-left: 6px solid #0b5ed7;
        background: #0d6efd;
        color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(13,110,253,0.08);
        overflow: hidden;
    }
    .metric-card .card-body {
        padding-top: 1rem;
        padding-bottom: 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 96px;
    }
    .metric-card .text-muted.small { color: rgba(255,255,255,0.92); }
    .metric-card .h3 { color: #005ab4ff !important; font-weight: 700; font-size: 1.5rem; }
    .divider-line { height: 1px; background: #005ab4ff; border: none; margin: 1.5rem 0; }
</style>

<?php $docType = $docType ?? 'record-validation'; ?>
<?= $this->include('partials/promotion_stepper'); ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Record Validation</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    Click <strong>Apply</strong> to submit your Record Validation request.
                    It will also appear in your <em>Application History</em> list.
                </p>

                <form id="applyValidationForm" method="post" action="<?= site_url('applications/record-validation/apply') ?>" class="mb-3">
                    <?= csrf_field() ?>
                    <button id="btnApply" type="submit" class="btn btn-theme-primary w-100">
                        Apply for Validation
                    </button>
                </form>

                <div id="verification-meta" class="alert alert-success mb-0 p-2 small d-none">
                    <div class="mb-1"><span class="verification-meta-label">Staff ID:</span> <?= esc($validation_meta['staff_id'] ?? '-') ?></div>
                    <div class="mb-1"><span class="verification-meta-label">Name:</span> <?= esc($validation_meta['name'] ?? '-') ?></div>
                    <div class="mb-1"><span class="verification-meta-label">Position Applied For:</span> <?= esc($validation_meta['position'] ?? '-') ?></div>
                    <div class="mb-1"><span class="verification-meta-label">Track:</span> <?= esc($validation_meta['track'] ?? '-') ?></div>
                    <div><span class="verification-meta-label">Submitted ID:</span> <?= esc($validation_meta['submissionId'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div id="validation-sections" class="d-none">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Publication</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($validation_publications)): ?>
                        <div class="row g-3">
                            <?php foreach ($validation_publications as $pub): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card border-0 bg-light p-2 h-100 metric-card">
                                        <div class="card-body text-center py-3">
                                            <div class="text-muted small mb-1"><?= esc($pub['metric']) ?></div>
                                            <div class="h3 mb-0 text-theme-primary"><?= esc($pub['value']) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No publication found.</p>
                    <?php endif; ?>

                    <hr class="my-3">
                    <h6 class="fw-semibold mb-2"> Publication Files</h6>
                    <?php if (!empty($validation_publication_files)): ?>
                        <ul class="list-group list-group-flush small mb-0">
                            <?php foreach ($validation_publication_files as $index => $file): 
                                $name = $file['filename'] ?? 'Publication File ' . ($index + 1);
                                $href = !empty($file['filepath']) ? $file['filepath'] : (!empty($file['link']) ? $file['link'] : null);
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <strong><?= esc($name) ?></strong>
                                    </div>
                                    <?php if ($href): ?>
                                        <a href="<?= esc($href) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info">
                                            Download
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>No file</button>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">No publication files</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Research</h5>
                    <small class="text-muted"><strong>Geran Luar</strong> and <strong>Geran Dalam</strong>.</small>
                </div>
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Geran Luar &amp; Geran Dalam (Metrics)</h6>

                    <?php if (!empty($validation_research_luar) || !empty($validation_research_dalam)): ?>
                        <div class="row g-3 mb-3">
                            <?php if (!empty($validation_research_luar)): ?>
                                <?php foreach ($validation_research_luar as $g): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card border-0 bg-light p-2 h-100 metric-card">
                                            <div class="card-body text-center py-3">
                                                <div class="text-muted small mb-1"><?= esc($g['metric']) ?></div>
                                                <div class="h3 mb-0 text-theme-primary"><?= esc($g['value']) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (!empty($validation_research_dalam)): ?>
                                <?php foreach ($validation_research_dalam as $g): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card border-0 bg-light p-2 h-100 metric-card">
                                            <div class="card-body text-center py-3">
                                                <div class="text-muted small mb-1"><?= esc($g['metric']) ?></div>
                                                <div class="h3 mb-0 text-theme-primary"><?= esc($g['value']) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-3">No research grant metrics available.</p>
                    <?php endif; ?>

                    <hr class="divider-line">

                    <h6 class="fw-semibold mt-1 mb-2">Geran Luar Files</h6>
                    <?php if (!empty($validation_research_luar_files)): ?>
                        <ul class="list-group list-group-flush mb-3 small">
                            <?php foreach ($validation_research_luar_files as $index => $file):
                                $name = $file['filename'] ?? 'Geran Luar File ' . ($index + 1);
                                $href = !empty($file['filepath']) ? $file['filepath'] : (!empty($file['link']) ? $file['link'] : null);
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <strong><?= esc($name) ?></strong>
                                    </div>
                                    <?php if ($href): ?>
                                        <a href="<?= esc($href) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info">
                                            Download
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>No file</button>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">No Geran Luar</p>
                    <?php endif; ?>

                    <hr class="divider-line">

                    <h6 class="fw-semibold mt-1 mb-2">Geran Dalam Files</h6>
                    <?php
                        $allResearchFiles = array_merge(
                            $validation_research_dalam_files ?? [],
                            $validation_research_legacy_files ?? []
                        );
                    ?>
                    <?php if (!empty($allResearchFiles)): ?>
                        <ul class="list-group list-group-flush small mb-0">
                            <?php foreach ($allResearchFiles as $index => $file):
                                $name = $file['filename'] ?? 'Geran Dalam File ' . ($index + 1);
                                $href = !empty($file['filepath']) ? $file['filepath'] : (!empty($file['link']) ? $file['link'] : null);
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <strong><?= esc($name) ?></strong>
                                    </div>
                                    <?php if ($href): ?>
                                        <a href="<?= esc($href) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info">
                                            Download
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>No file</button>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">No Geran Dalam</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Consultation/Commercialization/Income Generation
                </div>
                <div class="card-body">
                        <?php if (!empty($validation_consultations)): ?>
                            <div class="row g-3">
                                <?php foreach ($validation_consultations as $c): ?>
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="card border-0 bg-light p-2 h-100 metric-card">
                                                <div class="card-body text-center py-3">
                                                    <div class="text-muted small mb-1"><?= esc($c['metric']) ?></div>
                                                    <div class="h3 mb-0 text-theme-primary"><?= esc($c['value']) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No consultation metrics found in the dataset.</p>
                        <?php endif; ?>

                        <hr class="my-3">
                        <h6 class="fw-semibold mb-2">Uploaded Consultation Files</h6>
                        <?php if (!empty($validation_consultation_files)): ?>
                            <ul class="list-group list-group-flush small mb-0">
                                <?php foreach ($validation_consultation_files as $index => $file):
                                    $name = $file['filename'] ?? 'Consultation File ' . ($index + 1);
                                    $href = !empty($file['filepath']) ? $file['filepath'] : (!empty($file['link']) ? $file['link'] : null);
                                ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <div>
                                            <strong><?= esc($name) ?></strong>
                                        </div>
                                        <?php if ($href): ?>
                                            <a href="<?= esc($href) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info">
                                                Download
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>No file</button>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted mb-0">No consultation files have been uploaded.</p>
                        <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12 d-flex justify-content-end gap-2">
        <a href="/document" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Timeline
        </a>
        <?php if (!empty($nextLink)): ?>
            <a href="<?= esc($nextLink) ?>" class="btn btn-theme-primary">
                Next: <?= esc($nextTitle) ?> <i class="bi bi-arrow-right"></i>
            </a>
        <?php else: ?>
            <a href="/dashboard" class="btn btn-theme-primary">
                Finish <i class="bi bi-check-lg"></i>
            </a>
        <?php endif; ?>
    </div>

 </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var btnApply = document.getElementById('btnApply');
        var metaBox = document.getElementById('verification-meta');
        var sections = document.getElementById('validation-sections');

        // CSRF for background apply call
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';

        // Use staff ID to scope the stored flag per lecturer
        var staffId = "<?= esc($validation_meta['staff_id'] ?? '') ?>";
        var storageKey = 'recordValidationVerified_' + (staffId || 'default');

        function showVerified() {
            if (metaBox) metaBox.classList.remove('d-none');
            if (sections) sections.classList.remove('d-none');
        }

        try {
            if (window.localStorage && localStorage.getItem(storageKey) === '1') {
                showVerified();
            }
        } catch (e) {
            // ignore storage errors
        }

        if (btnApply) {
            btnApply.addEventListener('click', function() {
                // Mark as verified locally so that when the user returns
                // the green meta box & sections are shown immediately.
                try {
                    if (window.localStorage) {
                        localStorage.setItem(storageKey, '1');
                    }
                } catch (e) {
                    // ignore storage errors
                }
            });
        }
    });
</script>