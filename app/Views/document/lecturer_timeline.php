<div class="row">
    <div class="col-12">

        <?php if (!empty($workflow_locked)): ?>
            <div class="alert alert-warning mb-3">
                <strong>Application submitted.</strong> Your promotion documents are locked while HR reviews your application. You can still view existing information, but changes are temporarily disabled.
            </div>
        <?php endif; ?>

        <div class="timeline-container">
        <ul class="timeline">
            <?php
            $stepCount = 1;
            $stepDescriptions = [
                'record-validation'  => 'View validated records for Publications, Research and Consultation/Commercialization/Income Generation.',
                'cv'                 => 'Update and upload your latest Curriculum Vitae.',
                'other-valuation'    => 'Include any other basic valuation metrics.',
                'promotion'          => 'Documents related to your promotion application.',
                'external-evaluation'=> 'List 10 external evaluations with their CV files.',
                'personal-referral'  => 'Submit your personal referrals.',
                'track-selection'    => 'Select your career or promotion track.',
                'other'              => 'Other required documents and declarations.',
                'promotion-application' => 'Fill and submit your promotion application form.',
            ];
            
            foreach ($steps as $docType => $stepName):
                $status = $step_statuses[$docType] ?? 'pending';
                if ($status === 'done') {
                    $icon = '<i class="bi bi-check-lg"></i>';
                    $actionText = 'View/Edit';
                    $actionLink = '/document/' . $docType;
                } else {
                    $icon = '<i class="bi bi-pencil-fill"></i>';
                    $actionText = 'Start Now';
                    $actionLink = '/document/' . $docType;
                }
            ?>
                <li class="timeline-item status-<?= $status ?>"> 
                    <div class="timeline-icon">
                        <?= $icon ?>
                    </div>
                    <div class="timeline-card">
                        <div class="timeline-card-title"><?= $stepCount ?>. <?= esc($stepName) ?></div>
                        <div class="timeline-card-body">
                            <p class="mb-2"><?= esc($stepDescriptions[$docType] ?? '') ?></p>
                            <a href="<?= esc($actionLink) ?>" class="timeline-card-link"><?= esc($actionText) ?> <i class="bi bi-arrow-right-circle"></i></a>
                        </div>
                    </div>
                </li>
            <?php 
                $stepCount++;
    
            endforeach; 
            ?>
            </ul>
        </div>
    </div>
</div>
