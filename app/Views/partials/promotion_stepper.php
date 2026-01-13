<?php
if (!function_exists('promotion_stepper_steps')) {
    function promotion_stepper_steps(): array
    {
        return [
            'record-validation'     => 'Record Validation',
            'cv'                    => 'CV',
            'other-valuation'       => 'Other Valuation',
            'promotion'             => 'Promotion',
            'external-evaluation'   => 'External Evaluation',
            'personal-referral'     => 'Personal Referral',
            'track-selection'       => 'Track Selection',
            'other'                 => 'Others',
            'promotion-application' => 'Promotion Application Form',
        ];
    }
}

if (!function_exists('promotion_step_state')) {
    function promotion_step_state(
        string $key,
        int $userId,
        ?\App\Models\UserDocumentModel $docModel,
        ?\App\Models\ExternalEvaluatorModel $evalModel,
        ?\App\Models\TrackSelectionModel $trackModel,
        ?\App\Models\PromotionApplicationModel $promotionModel
    ): string {
        // External evaluation
        if ($key === 'external-evaluation' && $evalModel) {
            $rows  = $evalModel->where('user_id', $userId)->findAll();
            $count = is_array($rows) ? count($rows) : 0;
            if ($count >= 10) return 'complete';
            if ($count > 0) return 'incomplete';
            return 'empty';
        }

        // Track selection
        if ($key === 'track-selection' && $trackModel) {
            $sel = $trackModel->getSelection($userId);
            if ($sel && !empty($sel['selected_track'])) return 'complete';
            if ($sel) return 'incomplete';
            return 'empty';
        }

        // Record validation is considered complete once the lecturer has applied
        if ($key === 'record-validation') {
            try {
                $validationModel = new \App\Models\RecordValidationApplicationModel();
                $row = $validationModel->where('user_id', $userId)->first();
                if ($row) {
                    return 'complete';
                }
            } catch (\Throwable $e) {
                // If anything goes wrong, fall back to empty state
            }
            return 'empty';
        }

        // "Others" step (special criteria / syarat khusus) is complete
        // once at least one special criteria code has been saved to the
        // promotion application record OR when there are no special
        // criteria configured for the user's current grade/track.
        if ($key === 'other' && $promotionModel) {
            try {
                $app = $promotionModel->getApplication($userId);
                $codesJson = $app['special_criteria_codes'] ?? '';
                if ($codesJson !== '') {
                    $codes = json_decode($codesJson, true);
                    if (is_array($codes) && count($codes) > 0) {
                        return 'complete';
                    }
                    // JSON present but empty/invalid – treat as incomplete
                    return 'incomplete';
                }

                // No codes saved – check whether any special criteria are
                // actually required for this profile. If none, treat as
                // complete so the step appears done in the wizard.
                if ($trackModel) {
                    $selectionModel = $trackModel;
                    $selection = $selectionModel->getSelection($userId) ?? [];

                    $promotionTarget = $app['gred'] ?? ($selection['promotion_target'] ?? null);
                    $track = $selection['selected_track'] ?? ($app['track'] ?? null);

                    $normGrade = strtolower(trim((string) ($promotionTarget ?? '')));
                    $trackKey = strtolower(trim((string) ($track ?? '')));

                    // Derive a simple type key like ds54_t1, ds54_t4, vk7_t2, etc.
                    $trackNumber = '1';
                    if (strpos($trackKey, 'lead') !== false || strpos($trackKey, 't4') !== false || strpos($trackKey, '4') !== false) {
                        $trackNumber = '4';
                    } elseif (strpos($trackKey, 'teach') !== false || strpos($trackKey, 't2') !== false) {
                        $trackNumber = '2';
                    } elseif (strpos($trackKey, 'research') !== false || strpos($trackKey, 't3') !== false) {
                        $trackNumber = '3';
                    } else {
                        $trackNumber = '1';
                    }

                    $type = 'none';
                    if (! empty($normGrade) && in_array($normGrade, ['ds54', 'vk7'], true)) {
                        $type = $normGrade . '_t' . $trackNumber;
                    }

                    // DS54 Tracks 1–3 and generic "none" have no special
                    // criteria; mark step as complete.
                    if (strpos($type, 'ds54_') === 0) {
                        $parts = explode('_', $type);
                        $trackPart = $parts[1] ?? '';
                        if (in_array($trackPart, ['t1', 't2', 't3'], true)) {
                            return 'complete';
                        }
                    }

                    if ($type === 'none') {
                        return 'complete';
                    }
                }
            } catch (\Throwable $e) {
                // fall through to empty
            }
            return 'empty';
        }

        // Promotion application step is complete once the application
        // has been submitted (status moved out of draft).
        if ($key === 'promotion-application' && $promotionModel) {
            try {
                $app = $promotionModel->getApplication($userId);
                $status = $app['status'] ?? 'draft';
                if ($status !== null && $status !== '' && $status !== 'draft') {
                    return 'complete';
                }
            } catch (\Throwable $e) {
                // fall through to empty
            }
            return 'empty';
        }

        // Default: uploaded / linked document
        if ($docModel) {
            $doc = $docModel->getDocument($userId, $key);
            if ($doc && (!empty($doc['filepath']) || !empty($doc['link']))) {
                return 'complete';
            }
        }

        return 'empty';
    }
}
?>

<style>
    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
        width: 100%;
        padding-top: 10px;
        padding-bottom: 10px;
        overflow-x: auto;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .stepper-wrapper::-webkit-scrollbar { display: none; }

    .stepper-item {
        flex: 1;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .stepper-wrapper {
        position: relative;
        padding: 20px 0;
    }

    .stepper-item a {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        position: relative;
        z-index: 2;
    }

    .stepper-counter {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: #000000;
        border: 2px solid #000000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-bottom: 6px;
        position: relative;
        z-index: 2;
    }

    .stepper-title {
        font-size: 0.75rem;
        color: #adb5bd;
        font-weight: 500;
        padding: 0 5px;
        line-height: 1.2;
    }

    .stepper-item.active .stepper-counter {
        background-color: var(--theme-primary);
        border-color: var(--theme-primary);
        color: #212529;
        box-shadow: 0 0 0 1px #212529;
    }
    .stepper-item.active .stepper-title {
        color: var(--theme-primary);
        font-weight: 700;
    }

    .step-complete .stepper-counter { background-color: #198754; border-color: #198754; color: #000000; }
    .step-complete::before { background-color: #000000 !important; }
    .step-incomplete .stepper-counter { background-color: #ffc107; border-color: #ffc107; color: #000000; }
    .step-incomplete::before { background-color: #000000 !important; }
    .step-empty .stepper-counter { background-color: #ff0019ff; border-color: #ff0019ff; color: #000000; }
    .step-empty::before { background-color: #000000 !important; }

    .step-complete .stepper-title { color: #198754; font-weight: 700; }
    .step-incomplete .stepper-title { color: #856404; font-weight: 700; }
    .step-empty .stepper-title { color: #ff0019ff; font-weight: 700; }

    .stepper-item:not(.active):hover .stepper-counter {
        border-color: var(--theme-primary);
        color: var(--theme-primary);
    }

    .stepper-item::before { background-color: #000000 !important; }
    .stepper-item.step-complete::before { background-color: #000000 !important; }
    .stepper-item.active::before { background-color: #000000 !important; }
</style>

<?php if (!empty($workflow_locked)): ?>
    <div class="alert alert-warning mb-3">
        <strong>Application under review.</strong> Your promotion application has been submitted and is currently being reviewed. All promotion workflow forms are in read-only mode until HR completes the review.
    </div>
<?php endif; ?>

<div class="stepper-wrapper">
    <?php
    $steps      = promotion_stepper_steps();
    $counter    = 1;
    $currentKey = $docType ?? 'record-validation';

    $session   = session();
    $userId    = (int) $session->get('userId');
    $docModel  = new \App\Models\UserDocumentModel();
    $evalModel = new \App\Models\ExternalEvaluatorModel();
    $trackModel = new \App\Models\TrackSelectionModel();
    $promotionModel = new \App\Models\PromotionApplicationModel();

    foreach ($steps as $key => $title):
        $isActive = ($key === $currentKey);
        $url      = '/document/' . $key;
        $state    = promotion_step_state($key, $userId, $docModel, $evalModel, $trackModel, $promotionModel);

        $statusClass = $isActive ? 'active' : '';
        if (!$isActive) {
            if ($state === 'complete') {
                $statusClass .= ' step-complete';
            } elseif ($state === 'incomplete') {
                $statusClass .= ' step-incomplete';
            } else {
                $statusClass .= ' step-empty';
            }
        }

        $displayNum = $counter++;
    ?>
    <div class="stepper-item <?= $statusClass ?>">
        <a href="<?= $url ?>">
            <div class="stepper-counter"><span class="stepper-num"><?= $displayNum ?></span></div>
            <div class="stepper-title"><?= esc($title) ?></div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<?php if (!empty($workflow_locked)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Put all forms on promotion workflow steps into read-only mode
        document.querySelectorAll('form').forEach(function (form) {
            form.querySelectorAll('input, select, textarea, button').forEach(function (el) {
                if (el.type === 'hidden') return; // keep hidden fields intact
                if (el.dataset && el.dataset.allowWhenLocked === '1') return;
                el.disabled = true;
            });
        });
    });
</script>
<?php endif; ?>
