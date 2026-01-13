<div class="card shadow-sm border-0" style="border-top: 4px solid #6366f1 !important;">
    <div class="card-header border-0" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-clipboard-check-fill"></i> Administrative Requirements
            </h5>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Requirements Grid (custom order; hide External Evaluators from display only) -->
        <?php
            $items = $promotion_requirements['items'] ?? [];

            // Remove External Evaluators from the displayed list only
            $items = array_values(array_filter($items, function ($r) {
                return $r['name'] !== 'External Evaluators';
            }));

            // Desired display order
            $orderMap = [
                'Grants (External + Internal)' => 0,
                'Publication (Scopus)'        => 1,
                'Consultation'               => 2,
                'Track Selection'            => 3,
                'CPD Completion (%)'         => 4,
                'Years in Grade'             => 5,
                'Field Relevance Ratio'      => 6,
                'Administrative Position'    => 7,
                'PhD Graduated'              => 8,
                'Supervision (Mod)'          => 9,
            ];

            usort($items, function ($a, $b) use ($orderMap) {
                $aKey = $orderMap[$a['name']] ?? 999;
                $bKey = $orderMap[$b['name']] ?? 999;
                return $aKey <=> $bKey;
            });
        ?>

        <div class="row g-3">
            <?php foreach ($items as $req): ?>
            <div class="col-md-6">
                <div class="requirement-item p-3 border rounded <?= $req['met'] ? 'border-success bg-success-light' : 'border-warning bg-warning-light' ?>">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="bi <?= $req['icon'] ?> fs-5 <?= $req['met'] ? 'text-success' : 'text-warning' ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark"><?= $req['name'] ?></strong>
                                <?php if ($req['met']): ?>
                                    <span class="badge bg-success">✓ Done</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">⚠ Pending</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted d-block">
                                Required: <?= $req['target'] ?> 
                                <?php if ($req['name'] === 'Field Relevance Ratio' && is_numeric($req['actual'])): ?>
                                    | Current: <?= number_format($req['actual'], 2) ?>
                                <?php elseif (is_numeric($req['actual'])): ?>
                                    | Current: <?= number_format($req['actual'], is_float($req['actual']) ? 2 : 0) ?>
                                <?php else: ?>
                                    | Current: <?= $req['actual'] ?>
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="alert alert-info mt-4 mb-0 small">
            <i class="bi bi-info-circle-fill"></i>
            <strong>Administrative Requirements:</strong> Complete all items above before submission. 
            KPI metrics are shown separately in the Overall Progress section.
        </div>
    </div>
</div>

<style>
    .bg-success-light {
        background-color: #d4edda;
    }
    .bg-warning-light {
        background-color: #fff1b3ff; /* moderately darker yellow for pending */
    }
    /* Scoped warning accents for this panel */
    .requirement-item.border-warning {
        border-color: #ce9a00ff !important; /* Bootstrap warning base */
    }
    .requirement-item .text-warning {
        color: #a66a00 !important; /* medium amber for icons/text */
    }
    .requirement-item {
        transition: all 0.2s ease;
    }
    .requirement-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
</style>
