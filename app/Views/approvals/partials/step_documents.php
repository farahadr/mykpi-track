<style>
    .doc-list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.25rem;
        border: 1px solid #dee2e6;
        border-top-width: 0;
    }
    .doc-list-item:first-child {
        border-top-width: 1px;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
    }
    .doc-list-item:last-child {
        border-bottom-left-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }
    .doc-list-title {
        font-weight: 600;
        color: #212529;
    }
    /* Missing document: greyed and read-only (subtle grey left border + light grey background) */
    .doc-missing { background: #f8f9fa; color: #6c757d; pointer-events: none; }
    .doc-missing { border-left: 6px solid #ced4da !important; }
    .doc-missing .doc-list-title { color: #6c757d; }
    .doc-missing .btn { pointer-events: none; opacity: 0.6; }
    /* Status border indicators (left border) */
    .status-border-pending { border-left: 6px solid #ffc107 !important; }
    .status-border-approved { border-left: 6px solid #28a745 !important; }
    .status-border-rejected { border-left: 6px solid #dc3545 !important; }
    .doc-list-item { transition: border-color 200ms ease; }

    /* For External Evaluation, stack content vertically so the
       Evaluators List appears underneath the title instead of
       side-by-side. */
    .doc-list-item[data-doc-type="external-evaluation"] {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }

    /* Button accent colors for dean actions */
    /* Accept (green) and Reject (red) solid buttons */
    .btn-dean-accept {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff !important;
    }
    .btn-dean-accept:hover, .btn-dean-accept:focus {
        background-color: #218838;
        border-color: #1e7e34;
        color: #fff;
    }

    .btn-dean-reject {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff !important;
    }
    .btn-dean-reject:hover, .btn-dean-reject:focus {
        background-color: #c82333;
        border-color: #bd2130;
        color: #fff !important;
    }

    /* Ensure icons inside solid buttons inherit white color */
    .btn-dean-accept .bi, .btn-dean-reject .bi {
        color: inherit !important;
    }
    .btn-dean-reject { border-color: #dc3545; color: #dc3545; }
    .btn-dean-reject:hover { background-color: rgba(220,53,69,0.06); }

    /* Document action primary/outline (pills like Sign In / Sign Up) */
    .btn-doc-primary {
        border-radius: 999px;
        background: #0d6efd; /* Bootstrap primary */
        border: 1px solid #0d6efd;
        color: #fff;
        padding: 0.35rem 0.7rem;
        transition: background .15s ease, transform .08s ease;
    }
    .btn-doc-primary:hover { background: #0b5ed7; transform: translateY(-1px); }

    .btn-doc-outline {
        border-radius: 999px;
        background: transparent;
        border: 1px solid #0d6efd;
        color: #0d6efd;
        padding: 0.35rem 0.7rem;
        transition: background .15s ease, transform .08s ease, color .15s ease;
    }
    .btn-doc-outline:hover { background: rgba(13,110,253,0.06); transform: translateY(-1px); color: #0b5ed7; }

    /* Remark textarea: compact single-line width; Save button stays below (right-aligned) */
    .dean-remark-area { display: block; }
    .dean-remark-text {
        display: inline-block;
        width: 240px;
        min-width: 160px;
        max-width: 60vw;
        resize: vertical;
        margin: 0 0 0.25rem 0;
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
    }
    /* Static remark display (when remark already saved) */
    .doc-remark-display { margin-top: .35rem; color: #495057; }
    .doc-remark-display strong { font-weight: 600; margin-right: .35rem; }
    /* Disabled doc action (for HR before dean approval) */
    .btn-doc-disabled { pointer-events: none; opacity: 0.55; }
    .doc-helper-note { font-size: .85rem; color: #6c757d; margin-top: .25rem; }
    
    /* Grouped file styling - cleaner compact view */
    .file-group-item {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: background 0.15s ease;
    }
    .file-group-item:hover { background: #f8f9fa; }
    .file-group-item:last-child { border-bottom: none; }
    .file-num { 
        min-width: 60px; 
        font-weight: 600; 
        color: #6c757d; 
        font-size: 0.85rem;
    }
    .file-info { flex: 1; min-width: 0; }
    .file-name { 
        font-size: 0.9rem; 
        color: #495057; 
        white-space: nowrap; 
        overflow: hidden; 
        text-overflow: ellipsis;
        display: block;
    }
    .file-actions { 
        display: flex; 
        gap: 0.5rem; 
        align-items: center;
        flex-shrink: 0;
    }
    .action-icon-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        font-size: 0.9rem;
    }
    .action-icon-btn.btn-view {
        background: #fd7e14;
        border-color: #fd7e14;
        color: #fff;
    }
    .action-icon-btn.btn-view:hover {
        background: #e8590c;
        border-color: #dc5208;
        transform: translateY(-1px);
    }
    .action-icon-btn.btn-download {
        background: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }
    .action-icon-btn.btn-download:hover {
        background: #0b5ed7;
        border-color: #0a58ca;
        transform: translateY(-1px);
    }
    .action-icon-btn.disabled {
        opacity: 0.4;
        pointer-events: none;
    }
    .status-badge-compact {
        padding: 0.25rem 0.6rem;
        font-size: 0.75rem;
        border-radius: 12px;
        font-weight: 500;
    }
</style>

<div class="doc-list-container">

    <?php
    // --- 1. Define all steps in order ---
    $all_steps = [
        'cv' => 'CV', 'publication' => 'Publication', 'research' => 'Research',
        'consultation' => 'Consultation',
        'other-valuation' => 'Other Valuation', 'promotion' => 'Promotion Form Data',
        'external-evaluation' => 'External Evaluation', 'personal-referral' => 'Personal Referral',
        'track-selection' => 'Track Selection Data', 'acknowledgement' => 'Acknowledgement'
    ];

    // --- 2. Re-organize the uploaded documents for easy lookup ---
    // Collect ALL documents per type (not just the last one)
    $uploaded_docs = [];
    foreach ($applicant_documents as $doc) {
        $type = $doc['document_type'];

        // Special case: Research has two internal buckets (Geran Luar / Geran Dalam)
        if (in_array($type, ['research', 'research-geran-luar', 'research-geran-dalam'], true)) {
            $key = 'research';
            if ($type === 'research-geran-luar') {
                $doc['research_bucket'] = 'Geran Luar';
            } elseif ($type === 'research-geran-dalam') {
                $doc['research_bucket'] = 'Geran Dalam';
            }
        } else {
            $key = $type;
        }

        if (!isset($uploaded_docs[$key])) {
            $uploaded_docs[$key] = [];
        }
        $uploaded_docs[$key][] = $doc;
    }

    // --- 3. Loop through all steps and display status ---
    foreach ($all_steps as $key => $title):
        
        // Skip these, they are handled in other wizard steps
        if ($key == 'promotion' || $key == 'track-selection' || $key == 'acknowledgement') {
            continue;
        }

        $docs = $uploaded_docs[$key] ?? []; // Get all docs for this type (array)
        
        // Define role variables for use throughout this section
        $current_role = session()->get('role');
        $is_hr_role = ($current_role === 'hr');
        $is_dean_role = ($current_role === 'dean');
        // Determine if Dean is allowed to edit documents for this application
        // Dean may edit only while application is at 'pending_dean' stage
        $app_status = $application_status ?? 'draft';
        $dean_can_edit_global = ($is_dean_role && $app_status === 'pending_dean');
        
        // For external-evaluation, determine border color based on evaluators/HR selection
        if ($key === 'external-evaluation' && !empty($evaluators)) {
            $hasThreeSelections = !empty($hr_selected_slots) && is_array($hr_selected_slots) && count($hr_selected_slots) === 3;
            $base_status_class = (!empty($hr_finalized) && $hasThreeSelections)
                ? 'status-border-approved'
                : 'status-border-pending';
        } else {
            $base_status_class = '';
        }
        
        // If no documents uploaded for this type, show a single "Not Submitted" row
        if (empty($docs)):
            // For external-evaluation with evaluators, don't apply doc-missing (needs to be interactive)
            $missing_class = ($key === 'external-evaluation' && !empty($evaluators)) ? '' : 'doc-missing';
    ?>
    
        <div class="doc-list-item <?= $missing_class ?> <?= $base_status_class ?>" data-doc-id="" data-doc-type="<?= $key ?>">
            <div>
                <span class="doc-list-title"><?= $title ?></span>
            </div>
            
            <div>
                <?php if ($key === 'external-evaluation' && !empty($evaluators)): ?>
                    <!-- Evaluators exist: do not show Not Submitted badge -->
                <?php else: ?>
                    <span class="badge bg-light text-secondary">Not Submitted</span>
                <?php endif; ?>
                
                <!-- External Evaluation: both roles view full list; HR may approve up to 3 -->
                <!-- Show this even when document is not uploaded -->
                <?php if ($key === 'external-evaluation'): ?>
                    <div class="mt-2">
                        <?php if (!empty($evaluators) && is_array($evaluators)): ?>
                            <?php 
                            $current_role = session()->get('role');
                            $is_hr_role = ($current_role === 'hr');
                            $is_dean_role = ($current_role === 'dean');
                            ?>
                            
                            <?php if ($is_hr_role): ?>
                                <?php $hasSavedSelection = !empty($hr_selected_slots) && count($hr_selected_slots) === 3; ?>
                                
                                <?php if ($hasSavedSelection): ?>
                                    <!-- HR: Show the 3 selected evaluators (read-only once saved) -->
                                    <div class="small mb-2 fw-bold text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>Your Approved Evaluators:
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <?php foreach ($hr_selected_slots as $slotIdx): ?>
                                            <?php $ev = $evaluators[$slotIdx] ?? null; if (!$ev) continue; ?>
                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                <div class="fw-semibold">
                                                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                                                    <span><?= ($slotIdx+1) ?>. <?= esc($ev['name'] ?: ('Evaluator '.($slotIdx+1))) ?></span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 small">
                                                        <?php if (!empty($ev['file'])): ?>
                                                            <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                            <?php if (!empty($ev['path'])): ?>
                                                                <a href="/approval/view-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-view" target="_blank" title="View">
                                                                    <i class="bi bi-eye"></i>
                                                                </a>
                                                                <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download">
                                                                    <i class="bi bi-download"></i>
                                                                </a>
                                                        <?php else: ?>
                                                            <small class="text-success">(CV uploaded)</small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <small class="text-muted">(No CV)</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="alert alert-success mt-2 mb-0 py-2 small">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Selection finalized. No further changes allowed.
                                    </div>
                                <?php else: ?>
                                    <!-- HR: No selection yet OR can still edit -->
                                    <?php $canEdit = !empty($hr_can_edit); ?>
                                    <?php if ($canEdit): ?>
                                    <form method="post" action="/approval/external-evaluation/select" class="hr-evaluator-form" data-saved-slots='<?= json_encode($hr_selected_slots ?? []) ?>'>
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <input type="hidden" name="user_id" value="<?= $lecturerUserId ?? '' ?>">
                                        <div class="small mb-2 fw-bold">Approve exactly <strong>3</strong> external evaluators:</div>
                                        <div class="d-flex flex-column gap-1 hr-evaluator-list">
                                            <?php foreach (($evaluators ?? []) as $idx => $ev): ?>
                                                <?php $isChecked = in_array($idx, ($hr_selected_slots ?? [])); ?>
                                                <label class="form-check" style="cursor: pointer;">
                                                    <input class="form-check-input hr-evaluator-checkbox" type="checkbox" name="evaluators[]" value="<?= esc($idx) ?>" <?= $isChecked ? 'checked' : '' ?> style="cursor: pointer;">
                                                    <span class="form-check-label w-100" style="cursor: pointer;">
                                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                            <span><?= esc($ev['name'] ?: 'Evaluator '.($idx+1)) ?></span>
                                                            <div class="d-flex align-items-center gap-2 small">
                                                                <?php if (!empty($ev['file'])): ?>
                                                                    <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                                    <?php if (!empty($ev['path'])): ?>
                                                                        <a href="/approval/view-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-view" target="_blank" title="View" onclick="event.stopPropagation();">
                                                                            <i class="bi bi-eye"></i>
                                                                        </a>
                                                                        <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download" onclick="event.stopPropagation();">
                                                                            <i class="bi bi-download"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        <small class="text-success">(CV uploaded)</small>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <small class="text-muted">(No CV)</small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php $hasSavedSelection = !empty($hr_selected_slots) && count($hr_selected_slots) === 3; ?>
                                        <?php if ($hasSavedSelection): ?>
                                            <div class="mt-2" id="hr-approved-summary">
                                                <div class="small">Currently approved evaluators:</div>
                                                <ul class="small mb-2">
                                                    <?php foreach ($hr_selected_slots as $slotIdx): ?>
                                                        <li><?= esc(($evaluators[$slotIdx]['name'] ?? ('Evaluator '.($slotIdx+1)))) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php else: ?>
                                            <div class="mt-2" id="hr-approved-summary" style="display:none"></div>
                                        <?php endif; ?>
                                        <div class="mt-2 d-flex justify-content-end align-items-center gap-2">
                                            <span class="text-muted small hr-evaluator-hint">Select exactly 3 names<?= $hasSavedSelection ? ' to update' : '' ?>.</span>
                                            <button type="submit" class="btn btn-sm <?= $hasSavedSelection ? 'btn-warning' : 'btn-primary' ?> hr-save-btn"><?= $hasSavedSelection ? 'Edit Selection' : 'Save Selection' ?></button>
                                        </div>
                                    </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php elseif ($is_dean_role): ?>
                                <!-- Dean: Read-only view of evaluators -->
                                <?php $hasSavedSelection = !empty($hr_selected_slots) && count($hr_selected_slots) === 3; ?>
                                <?php if ($hasSavedSelection): ?>
                                    <!-- Show only the 3 selected evaluators -->
                                    <div class="small mb-2 fw-bold text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>HR Approved Evaluators:
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <?php foreach ($hr_selected_slots as $slotIdx): ?>
                                            <?php $ev = $evaluators[$slotIdx] ?? null; if (!$ev) continue; ?>
                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                <div class="fw-semibold">
                                                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                                                    <span><?= ($slotIdx+1) ?>. <?= esc($ev['name'] ?: 'Evaluator '.($slotIdx+1)) ?></span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 small">
                                                    <?php if (!empty($ev['file'])): ?>
                                                        <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                        <?php if (!empty($ev['path'])): ?>
                                                            <a href="/approval/view-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-view" target="_blank" title="View">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <small class="text-success">(CV uploaded)</small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <small class="text-muted">(No CV)</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- Show all evaluators (no selection yet) -->
                                    <div class="small mb-2 fw-bold text-muted">
                                        <i class="bi bi-clock me-1"></i>Evaluators List (Pending HR Selection):
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <?php foreach (($evaluators ?? []) as $idx => $ev): ?>
                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="font-size: 0.9rem;">
                                                <span><?= ($idx+1) ?>. <?= esc($ev['name'] ?: 'Evaluator '.($idx+1)) ?></span>
                                                <div class="d-flex align-items-center gap-2 small">
                                                    <?php if (!empty($ev['file'])): ?>
                                                        <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                        <?php if (!empty($ev['path'])): ?>
                                                            <a href="/approval/view-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-view" target="_blank" title="View">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <small class="text-success">(CV uploaded)</small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <small class="text-muted">(No CV)</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Other roles: Simple list view -->
                                <div class="small mb-2 fw-bold">External Evaluators List:</div>
                                <div class="d-flex flex-column gap-1">
                                    <?php foreach (($evaluators ?? []) as $idx => $ev): ?>
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold"><?= ($idx+1) ?>. <?= esc($ev['name'] ?: 'Evaluator '.($idx+1)) ?></span>
                                            <div class="d-flex align-items-center gap-2 small">
                                                <?php if (!empty($ev['file'])): ?>
                                                    <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                    <?php if (!empty($ev['path'])): ?>
                                                        <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="bi bi-download"></i> Download
                                                        </a>
                                                    <?php else: ?>
                                                        <small class="text-success">(CV uploaded)</small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <small class="text-muted">(No CV)</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="doc-helper-note">No evaluators submitted yet.</div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php
        else:
            // Display grouped documents for this type
            // Determine overall status: approved only if ALL are approved
            $all_approved = true;
            $any_rejected = false;
            foreach ($docs as $d) {
                $s = $d['dean_status'] ?? 'pending';
                if ($s !== 'approved') $all_approved = false;
                if ($s === 'rejected') $any_rejected = true;
            }
            $group_status_class = $any_rejected ? 'status-border-rejected' : ($all_approved ? 'status-border-approved' : 'status-border-pending');
    ?>
    
        <!-- Group header for document type -->
        <div class="doc-list-item <?= $group_status_class ?>" data-doc-type="<?= $key ?>">
            <div class="w-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="doc-list-title"><?= $title ?></span>
                    <span class="badge <?= $any_rejected ? 'bg-danger' : ($all_approved ? 'bg-success' : 'bg-warning text-dark') ?>">
                        <?= count($docs) ?> file<?= count($docs) > 1 ? 's' : '' ?>
                    </span>
                </div>
                
                <!-- List all files for this type - compact table-like view -->
                <div class="border rounded" style="background: #fff;">
                    <?php if ($key === 'research'): ?>
                        <?php
                            // Split research into two categories based on explicit bucket flag
                            $researchGroups = [
                                'Geran Luar' => [],
                                'Geran Dalam' => [],
                            ];
                            foreach ($docs as $doc) {
                                $bucket = $doc['research_bucket'] ?? null;
                                if ($bucket === 'Geran Dalam') {
                                    $researchGroups['Geran Dalam'][] = $doc;
                                } else {
                                    // Default to Geran Luar when unspecified (for legacy data)
                                    $researchGroups['Geran Luar'][] = $doc;
                                }
                            }
                        ?>
                        <?php foreach ($researchGroups as $groupLabel => $groupDocs): ?>
                            <div class="px-3 pt-2 pb-1 fw-semibold text-muted" style="background:#f8f9fa; border-bottom:1px solid #e9ecef;">
                                <?= esc($groupLabel) ?>
                            </div>

                            <?php if (empty($groupDocs)): ?>
                                <div class="file-group-item">
                                    <span class="file-num">-</span>
                                    <span class="status-badge-compact badge bg-light text-secondary">Not Submitted</span>
                                </div>
                            <?php else: ?>
                                <?php foreach ($groupDocs as $idx => $doc):
                                    $doc_status = $doc['dean_status'] ?? 'pending';
                                    // For Publication/Research/Consultation, Dean approval is not required.
                                    // Treat status as "approved" for display/logic unless explicitly rejected.
                                    if (in_array($key, ['publication','research','consultation'], true) && $doc_status !== 'rejected') {
                                        $doc_status = 'approved';
                                    }
                                    $is_hr = (session()->get('role') === 'hr');
                                    $dean_approved = ($doc_status === 'approved');
                                    $is_dean = (session()->get('role') === 'dean');
                                    $is_decision_final = in_array($doc_status, ['approved', 'rejected']);
                                    // Dean can act only when application is still at Dean stage.
                                    // For Publication/Research/Consultation, Dean approval is not required.
                                    $dean_can_edit = ($dean_can_edit_global && $is_dean && !$is_decision_final && !in_array($key, ['publication','research','consultation'], true));
                                ?>
                                    <div class="file-group-item" data-doc-id="<?= $doc['id'] ?>">
                                        <span class="file-num">File <?= $idx + 1 ?></span>
                                        <span class="status-badge-compact doc-status-badge badge <?= $doc_status === 'approved' ? 'bg-success' : ($doc_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>" data-doc-id="<?= $doc['id'] ?>">
                                            <?= ucfirst($doc_status) ?>
                                        </span>
                                        <div class="file-info">
                                            <span class="file-name" title="<?= esc($doc['filename']) ?>"><?= esc($doc['filename']) ?></span>
                                            <?php if (!empty($doc['dean_remark']) && $doc_status === 'rejected'): ?>
                                                <small class="text-danger d-block mt-1"><i class="bi bi-exclamation-circle"></i> <?= esc($doc['dean_remark']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="file-actions">
                                            <?php if ($is_hr && !$dean_approved && !in_array($key, ['publication','research','consultation'], true)): ?>
                                                <a href="#" class="action-icon-btn btn-view disabled" title="Waiting for Dean approval">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="/approval/document/view/<?= $doc['id'] ?>" class="action-icon-btn btn-view" target="_blank" rel="noopener" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($is_hr && !$dean_approved && !in_array($key, ['publication','research','consultation'], true)): ?>
                                                <a href="#" class="action-icon-btn btn-download disabled" title="Waiting for Dean approval">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="/approval/document/download/<?= $doc['id'] ?>?download=1" class="action-icon-btn btn-download" title="Download">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($dean_can_edit && $key !== 'external-evaluation'): ?>
                                                <form method="post" action="/approval/document/verify" class="d-inline-flex gap-1 dean-verify-form" style="margin: 0;">
                                                    <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                                    <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                                                    <input type="hidden" name="status" value="<?= $doc_status ?>">
                                                    <input type="hidden" name="remark" class="doc-remark-input" value="<?= esc($doc['dean_remark'] ?? '') ?>">

                                                    <button type="button" class="action-icon-btn dean-accept-btn" data-doc-id="<?= $doc['id'] ?>" title="Accept" style="background: #28a745; color: #fff; border-color: #28a745;">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                    <button type="button" class="action-icon-btn dean-reject-btn" data-doc-id="<?= $doc['id'] ?>" title="Reject" style="background: #dc3545; color: #fff; border-color: #dc3545;">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if ($dean_can_edit && $key !== 'external-evaluation'): ?>
                                        <div class="dean-remark-area px-4 pb-3" data-doc-id="<?= $doc['id'] ?>" style="display: none; border-bottom: 1px solid #e9ecef;">
                                            <label class="form-label small mb-1">Remarks</label>
                                            <div class="d-flex gap-2">
                                                <textarea class="form-control form-control-sm dean-remark-text" rows="1" style="font-size: 0.85rem;" placeholder="Enter reason for rejection"><?= esc($doc['dean_remark'] ?? '') ?></textarea>
                                                <button type="button" class="btn btn-sm btn-primary dean-save-remark" data-doc-id="<?= $doc['id'] ?>">Save</button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($docs as $idx => $doc):
                            $doc_status = $doc['dean_status'] ?? 'pending';
                            // For Publication/Research/Consultation, Dean approval is not required.
                            // Treat status as "approved" for display/logic unless explicitly rejected.
                            if (in_array($key, ['publication','research','consultation'], true) && $doc_status !== 'rejected') {
                                $doc_status = 'approved';
                            }
                            $is_hr = (session()->get('role') === 'hr');
                            $dean_approved = ($doc_status === 'approved');
                            $is_dean = (session()->get('role') === 'dean');
                            $is_decision_final = in_array($doc_status, ['approved', 'rejected']);
                            // Dean can act only when application is still at Dean stage.
                            // For Publication/Research/Consultation, Dean approval is not required.
                            $dean_can_edit = ($dean_can_edit_global && $is_dean && !$is_decision_final && !in_array($key, ['publication','research','consultation'], true));

                            // For External Evaluation, hide individual file rows for Dean/HR;
                            // lecturers upload these themselves and files are accessible
                            // via the Evaluators List on the right.
                            if ($key === 'external-evaluation' && ($is_hr || $is_dean)) {
                                continue;
                            }
                        ?>
                            <div class="file-group-item" data-doc-id="<?= $doc['id'] ?>">
                                <!-- File number -->
                                <span class="file-num">File <?= $idx + 1 ?></span>
                                
                                <!-- Status badge -->
                                <span class="status-badge-compact doc-status-badge badge <?= $doc_status === 'approved' ? 'bg-success' : ($doc_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>" data-doc-id="<?= $doc['id'] ?>">
                                    <?= ucfirst($doc_status) ?>
                                </span>
                                
                                <!-- File info -->
                                <div class="file-info">
                                    <span class="file-name" title="<?= esc($doc['filename']) ?>"><?= esc($doc['filename']) ?></span>
                                    <?php if (!empty($doc['dean_remark']) && $doc_status === 'rejected'): ?>
                                        <small class="text-danger d-block mt-1"><i class="bi bi-exclamation-circle"></i> <?= esc($doc['dean_remark']) ?></small>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Actions -->
                                <div class="file-actions">
                                    <!-- View button -->
                                    <?php if ($is_hr && !$dean_approved && !in_array($key, ['publication','research','consultation'], true)): ?>
                                        <a href="#" class="action-icon-btn btn-view disabled" title="Waiting for Dean approval">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="/approval/document/view/<?= $doc['id'] ?>" class="action-icon-btn btn-view" target="_blank" rel="noopener" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Download button -->
                                    <?php if ($is_hr && !$dean_approved && !in_array($key, ['publication','research','consultation'], true)): ?>
                                        <a href="#" class="action-icon-btn btn-download disabled" title="Waiting for Dean approval">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="/approval/document/download/<?= $doc['id'] ?>?download=1" class="action-icon-btn btn-download" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Dean actions: Accept/Reject (only while at 'pending_dean' stage and not yet finalized) -->
                                    <?php if ($dean_can_edit && $key !== 'external-evaluation'): ?>
                                        <form method="post" action="/approval/document/verify" class="d-inline-flex gap-1 dean-verify-form" style="margin: 0;">
                                            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                            <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $doc_status ?>">
                                            <input type="hidden" name="remark" class="doc-remark-input" value="<?= esc($doc['dean_remark'] ?? '') ?>">
                                            
                                            <button type="button" class="action-icon-btn dean-accept-btn" data-doc-id="<?= $doc['id'] ?>" title="Accept" style="background: #28a745; color: #fff; border-color: #28a745;">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="action-icon-btn dean-reject-btn" data-doc-id="<?= $doc['id'] ?>" title="Reject" style="background: #dc3545; color: #fff; border-color: #dc3545;">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Remark input area (only shown when rejecting and not yet finalized, while Dean can still edit) -->
                            <?php if ($dean_can_edit && $key !== 'external-evaluation'): ?>
                                <div class="dean-remark-area px-4 pb-3" data-doc-id="<?= $doc['id'] ?>" style="display: none; border-bottom: 1px solid #e9ecef;">
                                    <label class="form-label small mb-1">Remarks</label>
                                    <div class="d-flex gap-2">
                                        <textarea class="form-control form-control-sm dean-remark-text" rows="1" style="font-size: 0.85rem;" placeholder="Enter reason for rejection"><?= esc($doc['dean_remark'] ?? '') ?></textarea>
                                        <button type="button" class="btn btn-sm btn-primary dean-save-remark" data-doc-id="<?= $doc['id'] ?>">Save</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- HR helper note -->
                            <?php if ($is_hr && !$dean_approved && ($idx === count($docs) - 1) && !in_array($key, ['publication','research','consultation'], true)): ?>
                                <div class="px-4 py-2" style="background: #fff3cd; border-bottom: 1px solid #e9ecef; font-size: 0.85rem;">
                                    <i class="bi bi-info-circle text-warning"></i> Waiting for Dean approval before you can view/download
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php 
            // For external-evaluation, show evaluator list AFTER files (for Dean/HR to see selections)
            if ($key === 'external-evaluation' && !empty($evaluators) && ($is_hr_role || $is_dean_role)): 
            ?>
                <div class="px-4 py-3" style="border-top: 1px solid #e9ecef; background: #f8f9fa;">
                    <?php if ($is_dean_role): ?>
                        <!-- Dean: Read-only view of evaluators -->
                        <?php $hasSavedSelection = !empty($hr_selected_slots) && count($hr_selected_slots) === 3; ?>
                        <?php if ($hasSavedSelection): ?>
                            <!-- Show only the 3 selected evaluators -->
                            <div class="small mb-2 fw-bold text-success">
                                <i class="bi bi-check-circle-fill me-1"></i>HR Approved Evaluators:
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <?php foreach ($hr_selected_slots as $slotIdx): ?>
                                    <?php $ev = $evaluators[$slotIdx] ?? null; if (!$ev) continue; ?>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="font-size: 0.9rem;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                                            <span><?= ($slotIdx+1) ?>. <?= esc($ev['name'] ?: 'Evaluator '.($slotIdx+1)) ?></span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 small">
                                                <?php if (!empty($ev['file'])): ?>
                                                    <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                    <?php if (!empty($ev['path'])): ?>
                                                        <a href="/approval/view-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-view" target="_blank" title="View">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download">
                                                            <i class="bi bi-download"></i>
                                                        </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <small class="text-muted">(No CV)</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <!-- Show all evaluators (no selection yet) -->
                            <div class="small mb-2 fw-bold text-muted">
                                <i class="bi bi-clock me-1"></i>Evaluators List (Pending HR Selection):
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <?php foreach (($evaluators ?? []) as $idx => $ev): ?>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="font-size: 0.9rem;">
                                        <span><?= ($idx+1) ?>. <?= esc($ev['name'] ?: 'Evaluator '.($idx+1)) ?></span>
                                        <div class="d-flex align-items-center gap-2 small">
                                            <?php if (!empty($ev['file'])): ?>
                                                <span class="text-muted"><?= esc($ev['file']) ?></span>
                                                <?php if (!empty($ev['path'])): ?>
                                                    <a href="/approval/download-file?path=<?= urlencode($ev['path']) ?>&name=<?= urlencode($ev['file']) ?>" class="action-icon-btn btn-download" target="_blank" title="Download">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                            <small class="text-muted">(No CV)</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- HR: Show selected evaluators count -->
                        <?php $hasSavedSelection = !empty($hr_selected_slots) && count($hr_selected_slots) === 3; ?>
                        <?php if ($hasSavedSelection): ?>
                            <div class="alert alert-success mb-0 py-2 small">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                You have finalized the selection of 3 evaluators
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php
        endif; // end if (empty($docs))
    endforeach; // end foreach ($all_steps as $key => $title)
    ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // CSRF token name & hash from server (ensure AJAX POSTs include token)
    var CI_CSRF_NAME = '<?= csrf_token() ?>';
    var CI_CSRF_HASH = '<?= csrf_hash() ?>';
    // Accept button (immediate UI update, then submit)
    document.querySelectorAll('.dean-accept-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            var form = this.closest('form');
            if (form && form._saving) return; // already saving
            var docId = this.dataset.docId;
            if (!form) return;

            // capture old UI state to revert on failure
            var badge = document.querySelector('.doc-status-badge[data-doc-id="'+docId+'"]');
            var item = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"]');
            var oldState = { badgeText: badge ? badge.textContent : null, badgeClass: badge ? badge.className : '', itemClass: item ? item.className : '' };

            // mark saving state and show spinner on clicked button
            startFormSaving(form, this);

            // optimistic UI change
            if (badge){
                badge.textContent = 'Approved';
                badge.classList.remove('bg-warning','bg-danger','bg-success','text-dark');
                badge.classList.add('bg-success');
            }
            if (item){
                item.classList.remove('status-border-pending','status-border-rejected','status-border-approved');
                item.classList.add('status-border-approved');
            }

            form.querySelector('input[name="status"]').value = 'approved';

            // Wrap AJAX call in try/catch so any synchronous
            // error inside submitDeanForm cannot leave the
            // button stuck in a loading state.
            try {
                var p = submitDeanForm(form, docId, 'approved');
                if (!p || typeof p.then !== 'function') {
                    throw new Error('Unexpected response while saving status.');
                }
                p.then(function(){
                    finishFormSaved(form);
                }).catch(function(err){
                    if (badge){ badge.className = oldState.badgeClass; badge.textContent = oldState.badgeText; }
                    if (item){ item.className = oldState.itemClass; }
                    revertFormSaving(form);
                    var msg = (err && err.message) ? err.message : 'Unable to save status. Try again or reload the page.';
                    alert(msg);
                });
            } catch (err) {
                if (badge){ badge.className = oldState.badgeClass; badge.textContent = oldState.badgeText; }
                if (item){ item.className = oldState.itemClass; }
                revertFormSaving(form);
                var msg = (err && err.message) ? err.message : 'Unable to save status. Try again or reload the page.';
                alert(msg);
            }
        });
    });

    // HR evaluator selection: enforce max 3 checkboxes and validate submit
    document.querySelectorAll('.hr-evaluator-list').forEach(function(list){
        var checkboxes = list.querySelectorAll('.hr-evaluator-checkbox');
        var form = list.closest('form');
        var summary = document.getElementById('hr-approved-summary');
        var saveBtn = form ? form.querySelector('.hr-save-btn') : null;
        var hint = form ? form.querySelector('.hr-evaluator-hint') : null;
        var savedSlots = [];
        try { savedSlots = form ? JSON.parse(form.getAttribute('data-saved-slots')||'[]') : []; } catch(e){ savedSlots = []; }

        function updateHRSelectionUI(){
            var checked = Array.prototype.slice.call(list.querySelectorAll('.hr-evaluator-checkbox:checked'));
            // Update button label
            if (saveBtn){
                var hasSaved = Array.isArray(savedSlots) && savedSlots.length === 3;
                saveBtn.textContent = hasSaved ? 'Edit Selection' : 'Save Selection';
                // Toggle button color: yellow when editing, blue when saving
                saveBtn.classList.remove('btn-warning','btn-primary');
                saveBtn.classList.add(hasSaved ? 'btn-warning' : 'btn-primary');
            }
            // Update hint text
            if (hint){
                var hasSaved = Array.isArray(savedSlots) && savedSlots.length === 3;
                hint.textContent = 'Select exactly 3 names' + (hasSaved ? ' to update' : '.');
            }
            // Build summary: only show when there is a saved selection
            if (summary){
                var hasSaved = Array.isArray(savedSlots) && savedSlots.length === 3;
                if (hasSaved){
                    var items = [];
                    savedSlots.forEach(function(idx){
                        var label = list.querySelector('label .hr-evaluator-checkbox[value="'+idx+'"]');
                        var rowLabel = label ? label.closest('label') : null;
                        var span = rowLabel ? rowLabel.querySelector('.form-check-label') : null;
                        var nameText = span ? (span.childNodes[0] && span.childNodes[0].nodeValue ? span.childNodes[0].nodeValue.trim() : span.textContent.trim()) : ('Evaluator '+(parseInt(idx)+1));
                        items.push(nameText);
                    });
                    var html = '<div class="small">Currently approved evaluators:</div>';
                    html += '<ul class="small mb-2">' + items.map(function(n){ return '<li>'+n+'</li>'; }).join('') + '</ul>';
                    summary.innerHTML = html;
                    summary.style.display = '';
                } else {
                    summary.style.display = 'none';
                    summary.innerHTML = '';
                }
            }
        }

        // Initial render
        updateHRSelectionUI();

        checkboxes.forEach(function(cb){
            cb.addEventListener('change', function(){
                var checked = list.querySelectorAll('.hr-evaluator-checkbox:checked');
                if (checked.length > 3) {
                    // Prevent more than 3 checks
                    this.checked = false;
                    alert('You may select up to 3 evaluators only.');
                }
                updateHRSelectionUI();
            });
        });
    });

    // Intercept HR evaluator form submit to ensure <=3 selected
    document.querySelectorAll('.hr-evaluator-form').forEach(function(frm){
        frm.addEventListener('submit', function(e){
            var selected = frm.querySelectorAll('.hr-evaluator-checkbox:checked');
            if (selected.length === 0) {
                e.preventDefault();
                alert('Please select evaluators. Exactly 3 are required.');
                return false;
            }
            if (selected.length > 3) {
                e.preventDefault();
                alert('Please select no more than 3 evaluators.');
                return false;
            }
            if (selected.length < 3) {
                e.preventDefault();
                alert('Please select exactly 3 evaluators.');
                return false;
            }
            // Allow submit — server should save selection; provide UX feedback (disable submit)
            var btn = frm.querySelector('button[type="submit"]');
            if (btn) { btn.setAttribute('disabled','disabled'); btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving'; }
        });
    });

    // (Pending action removed by design)

    // Reject button: show remark area and optimistic UI update
    document.querySelectorAll('.dean-reject-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            var docId = this.dataset.docId;
            var area = document.querySelector('.dean-remark-area[data-doc-id="'+docId+'"]');
            var badge = document.querySelector('.doc-status-badge[data-doc-id="'+docId+'"]');
            var item = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"]');
            var oldState = { badgeText: badge ? badge.textContent : null, badgeClass: badge ? badge.className : '', itemClass: item ? item.className : '' };

            // show remark area
            if (area) {
                area.style.display = 'block';
                var ta = area.querySelector('.dean-remark-text'); if (ta) ta.focus();
            }

            // optimistic UI change to rejected
            if (badge){
                badge.textContent = 'Rejected';
                badge.classList.remove('bg-warning','bg-danger','bg-success','text-dark');
                badge.classList.add('bg-danger');
            }
            if (item){
                item.classList.remove('status-border-pending','status-border-rejected','status-border-approved');
                item.classList.add('status-border-rejected');
            }

            var form = this.closest('form');
            if (form) form.querySelector('input[name="status"]').value = 'rejected';

            // Store old state on form so Save can revert if submission fails
            if (form) form._oldState = oldState;
        });
    });

    // Save remark button
    document.querySelectorAll('.dean-save-remark').forEach(function(btn){
        btn.addEventListener('click', function(){
            var docId = this.dataset.docId;
            var area = document.querySelector('.dean-remark-area[data-doc-id="'+docId+'"]');
            var text = area ? area.querySelector('.dean-remark-text').value.trim() : '';
            var form = document.querySelector('.dean-verify-form input[name="doc_id"][value="'+docId+'"]') ? document.querySelector('.dean-verify-form input[name="doc_id"][value="'+docId+'"]').closest('form') : null;
            if (!form) return;
            if (!text) { alert('Please enter remarks when rejecting the document.'); return; }
            form.querySelector('input[name="remark"]').value = text;
            form.querySelector('input[name="status"]').value = 'rejected';

            if (form && form._saving) return; // prevent double submit
            // mark saving state and show spinner on Save button
            startFormSaving(form, this);

            // submit, and on failure revert to previous state stored on form
            try {
                var p = submitDeanForm(form, docId, 'rejected');
                if (!p || typeof p.then !== 'function') {
                    throw new Error('Unexpected response while saving rejection.');
                }
                p.then(function(){
                    finishFormSaved(form);
                }).catch(function(err){
                    var old = form._oldState || null;
                    var badge = document.querySelector('.doc-status-badge[data-doc-id="'+docId+'"]');
                    var item = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"]');
                    if (old){
                        if (badge){ badge.className = old.badgeClass; badge.textContent = old.badgeText; }
                        if (item){ item.className = old.itemClass; }
                    }
                    revertFormSaving(form);
                    var msg = (err && err.message) ? err.message : 'Unable to save rejection. Try again or reload the page.';
                    alert(msg);
                });
            } catch (err) {
                var old = form._oldState || null;
                var badge = document.querySelector('.doc-status-badge[data-doc-id="'+docId+'"]');
                var item = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"]');
                if (old){
                    if (badge){ badge.className = old.badgeClass; badge.textContent = old.badgeText; }
                    if (item){ item.className = old.itemClass; }
                }
                revertFormSaving(form);
                var msg = (err && err.message) ? err.message : 'Unable to save rejection. Try again or reload the page.';
                alert(msg);
            }
        });
    });

    // Helpers to manage saving state and show feedback
    function startFormSaving(form, clickedButton){
        try{
            form._saving = true;
            form._saved = false;
            // disable all buttons inside form
            form.querySelectorAll('button, input[type="submit"], a').forEach(function(el){ el.setAttribute('disabled','disabled'); });
            if (clickedButton){
                // store original html to restore on failure
                clickedButton._origHTML = clickedButton.innerHTML;
                clickedButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            }
        }catch(e){/* ignore */}
    }

    function revertFormSaving(form){
        try{
            form._saving = false;
            // re-enable buttons if not permanently saved
            if (!form._saved){
                form.querySelectorAll('button, input[type="submit"], a').forEach(function(el){ el.removeAttribute('disabled'); });
                // restore any clicked button html
                form.querySelectorAll('button').forEach(function(b){ if (b._origHTML) b.innerHTML = b._origHTML; });
            }
        }catch(e){/* ignore */}
    }

    function finishFormSaved(form){
        try{
            form._saving = false;
            form._saved = true;
            
            // Hide the accept/reject controls for this document after successful save.
            // Some templates render multiple forms/buttons for the same doc id; remove all.
            var docId = form && form.querySelector('input[name="doc_id"]') ? form.querySelector('input[name="doc_id"]').value : null;
            if (docId) {
                // Hide any dean verify forms for this doc
                document.querySelectorAll('.dean-verify-form input[name="doc_id"][value="'+docId+'"]').forEach(function(inp){
                    var f = inp.closest('form'); if (f) f.style.display = 'none';
                });

                // Hide any accept/reject buttons for this doc id (covers icon buttons outside forms)
                document.querySelectorAll('.dean-accept-btn[data-doc-id="'+docId+'"], .dean-reject-btn[data-doc-id="'+docId+'"]')
                    .forEach(function(b){ b.style.display = 'none'; });

                // Hide the remark area input if it was open
                var area = document.querySelector('.dean-remark-area[data-doc-id="'+docId+'"]');
                if (area) area.style.display = 'none';
            } else {
                // Fallback: hide the passed form
                if (form) form.style.display = 'none';
            }
        }catch(e){/* ignore */}
    }

    function submitDeanForm(form, docId, newStatus){
        var action = form.getAttribute('action') || window.location.pathname;
        var formData = new FormData(form);
        // Ensure CSRF token is present in the payload (some setups rotate token)
        try {
            if (CI_CSRF_NAME) {
                // Overwrite or set the token value in FormData
                formData.set(CI_CSRF_NAME, CI_CSRF_HASH);
            }
        } catch (e) {
            // ignore
        }

        return fetch(action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                // Explicitly send CSRF token header to satisfy CodeIgniter's CSRF filter
                'X-CSRF-TOKEN': CI_CSRF_HASH
            }
        }).then(function(res){
            // Always attempt to parse JSON body for helpful error messages
            return res.text().then(function(text){
                var json = {};
                try { json = text ? JSON.parse(text) : {}; } catch(e){ json = { raw: text }; }
                if (!res.ok) {
                    var msg = json && json.message ? json.message : (res.statusText || 'Server error');
                    var err = new Error(msg);
                    err.response = res;
                    err.body = json;
                    throw err;
                }
                return json;
            });
        }).then(function(json){
            // If server returned updated CSRF tokens, refresh our local copy and hidden inputs
            if (json && json.csrf_name && json.csrf_hash) {
                CI_CSRF_NAME = json.csrf_name;
                CI_CSRF_HASH = json.csrf_hash;
                // update any csrf hidden inputs in forms
                document.querySelectorAll('form input[type="hidden"]').forEach(function(inp){
                    if (inp.name === CI_CSRF_NAME) inp.value = CI_CSRF_HASH;
                });
            }
            // Update badge color and text (badge is next to the title)
            var badge = document.querySelector('.doc-status-badge[data-doc-id="'+docId+'"]');
            if (badge){
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                // remove any previous bg/text classes and apply new ones
                badge.classList.remove('bg-success','bg-warning','bg-danger','text-success','text-warning','text-danger','text-dark');
                if (newStatus === 'approved') badge.classList.add('bg-success');
                else if (newStatus === 'rejected') badge.classList.add('bg-danger');
                else badge.classList.add('bg-warning','text-dark');
            }
            // hide remark area if approved/pending
            if (newStatus !== 'rejected'){
                var area = document.querySelector('.dean-remark-area[data-doc-id="'+docId+'"]');
                if (area) area.style.display = 'none';
            }
            // Update left-border status class on the item container
            var item = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"]');
            if (item){
                item.classList.remove('status-border-pending','status-border-approved','status-border-rejected');
                item.classList.add('status-border-' + newStatus);
            }
            // If rejected and a remark was provided, update static remark display under filename
            try {
                var remarkVal = '';
                // prefer hidden input remark, otherwise textarea inside remark area
                var hiddenRemark = form.querySelector('input[name="remark"]');
                if (hiddenRemark) remarkVal = hiddenRemark.value.trim();
                else {
                    var ta = document.querySelector('.dean-remark-area[data-doc-id="'+docId+'"] .dean-remark-text');
                    if (ta) remarkVal = ta.value.trim();
                }
                if (newStatus === 'rejected' && remarkVal) {
                    var existing = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"] .doc-remark-display');
                    if (existing) {
                        existing.innerHTML = '<strong>Remarks:</strong> ' + remarkVal;
                    } else {
                        var el = document.createElement('div');
                        el.className = 'doc-remark-display';
                        el.innerHTML = '<strong>Remarks:</strong> ' + remarkVal;
                        var filenameSmall = document.querySelector('.doc-list-item[data-doc-id="'+docId+'"] small.d-block.text-muted');
                        if (filenameSmall && filenameSmall.parentNode) filenameSmall.parentNode.insertBefore(el, filenameSmall.nextSibling);
                    }
                }
            } catch(e) { /* ignore DOM update errors */ }
            return json;
        }).catch(function(err){
            // rethrow so caller can handle revert
            throw err;
        }).finally(function(){
            // Defensive: ensure the form saving state is cleared even if
            // response parsing or DOM updates throw. This prevents the
            // accept/reject buttons from staying in a loading state.
            try {
                if (form && !form._saved) {
                    revertFormSaving(form);
                }
            } catch (e) { /* ignore */ }
        });
    }
});
</script>