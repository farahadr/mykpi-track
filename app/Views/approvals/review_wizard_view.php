<?php
// --- Helper variables for navigation ---
$userId = $applicant['id'];
$steps = [
    'documents'   => [
        'title' => 'Uploaded Documents',
        'icon'  => 'bi-files',
    ],
    'track'       => [
        'title' => 'Track Selection',
        'icon'  => 'bi-signpost-split',
    ],
    'promotion'   => [
        'title' => 'Promotion Form',
        'icon'  => 'bi-file-person',
    ]
];
$current_step = $current_step ?? 'documents'; // Ensure current_step is set
?>

<style>
    .sub-nav-list {
        list-style: none;
        padding-left: 0;
    }
    .sub-nav-item a {
        display: block;
        padding: 0.75rem 1.25rem;
        font-weight: 500;
        color: #495057;
        text-decoration: none;
        border-left: 4px solid transparent;
        transition: all 0.2s ease;
    }
    .sub-nav-item a:hover {
        background-color: #f8f9fa;
        color: #000;
    }
    .sub-nav-item.active a {
        color: var(--theme-primary);
        font-weight: 600;
        border-left-color: var(--theme-primary);
        background-color: #f0f6ff; /* A light blue */
    }
    .sub-nav-item i {
        margin-right: 0.75rem;
        width: 20px;
        text-align: center;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Reviewing: <?= esc($applicant['name']) ?></h4>
                    <span class="text-muted">Staff ID: <?= esc($applicant['staff_id']) ?></span>
                </div>
                <a href="/application/document" class="btn btn-outline-secondary">
                    <i class="bi bi-search"></i> Back to Search
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
    <div class="col-lg-3">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Review Steps</h5>
            </div>
            <div class="card-body p-0">
                <ul class="sub-nav-list">
                    <?php foreach ($steps as $key => $stepInfo): ?>
                        <li class="sub-nav-item <?= ($key == $current_step) ? 'active' : '' ?>">
                            <a href="/application/document?user_id=<?= $userId ?>&step=<?= $key ?>">
                                <i class="bi <?= $stepInfo['icon'] ?>"></i>
                                <?= $stepInfo['title'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><?= $steps[$current_step]['title'] ?></h5>
            </div>
            
            <div class="card-body">
                <?php
                    if ($current_step == 'documents') {
                        // Determine if HR has already finalized the application (submitted with remarks)
                        $hr_finalized = !empty($applicant_promotion['hr_decision_date'] ?? null);

                        // Pass only the data this partial needs
                        echo view('approvals/partials/step_documents', [
                            'applicant_documents' => $applicant_documents,
                            'evaluators' => $evaluators ?? [],
                            'hr_selected_slots' => $hr_selected_slots ?? [],
                            'lecturerUserId' => $lecturerUserId ?? ($applicant['id'] ?? null),
                            'hr_finalized' => $hr_finalized,
                            // Overall application status so partial can lock Dean actions
                            'application_status' => $application_status ?? 'draft',
                        ]);
                    } elseif ($current_step == 'track') {
                        // Pass only the data this partial needs
                        echo view('approvals/partials/step_track', [
                            'applicant_track' => $applicant_track,
                            'hr_can_edit' => $hr_can_edit ?? false,
                            'application_status' => $application_status ?? 'draft',
                        ]);

                        // For deans, no remarks are required; show only navigation to the next step
                        $session = session();
                        if ($session->get('role') === 'dean') {
                            ?>
                            <hr class="my-5" style="border-width: 2px;">
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary" href="/application/document?user_id=<?= $userId ?>&step=promotion">
                                    Next
                                    <i class="bi bi-arrow-right-circle ms-2"></i>
                                </a>
                            </div>
                        <?php
                        }
                    } elseif ($current_step == 'promotion') {
                        // Pass all the data this partial needs
                        echo view('approvals/partials/step_promotion', [
                            'applicant_promotion' => $applicant_promotion,
                            'applicant_profile' => $applicant_profile,
                            'applicant' => $applicant,
                            'hr_can_edit' => $hr_can_edit ?? false,
                            'application_status' => $application_status ?? 'draft',
                        ]);
                    }
                ?>
            </div>
            
            <?php // We removed the "Next/Previous" footer, as it's no longer needed ?>
        </div>
    </div>

</div>