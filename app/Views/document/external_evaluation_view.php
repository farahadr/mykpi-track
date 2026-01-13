<?php $docType = $docType ?? 'external-evaluation'; ?>
<?= $this->include('partials/promotion_stepper'); ?>

<div class="card shadow-sm">
    <div class="card-header text-center">
        <h5 class="mb-0">NOMINATION OF EXTERNAL EVALUATORS</h5>
    </div>
    
    <form action="<?= site_url('document/external-evaluation/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="card-body">
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label fw-bold">Please provide details for 10 potential external evaluators.</label>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">No.</th>
                                <th>Evaluator Name</th>
                                <th>Upload CV (PDF/DOC)</th>
                                <th class="text-center" style="width: 120px;">Current Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 10; $i++): 
                                $evaluatorName = $evaluators[$i]['name'] ?? '';
                                $hasFile = !empty($evaluators[$i]['file']);
                            ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $i ?></td>
                                <td>
                                    <input type="text" class="form-control" name="evaluators[<?= $i ?>][name]" 
                                           placeholder="Enter Full Name" value="<?= esc($evaluatorName) ?>">
                                </td>
                                <td>
                                    <input type="file" class="form-control" name="evaluators[<?= $i ?>][cv]">
                                    <?php if($hasFile): ?>
                                        <div class="mt-1 small">
                                            <a href="/document/external-evaluation/download/<?= $i ?>" class="text-decoration-none text-success">
                                                <i class="bi bi-check-circle-fill"></i> File Uploaded
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($evaluatorName || $hasFile): ?>
                                        <span class="badge bg-success">Saved</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Empty</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card-footer text-end d-flex justify-content-between">
            <div></div>
            <button type="submit" class="btn btn-theme-primary">
                <i class="bi bi-save"></i> Save Evaluators List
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
            <?php else: ?>
                <a href="/dashboard" class="btn btn-theme-primary">
                    Finish <i class="bi bi-check-lg"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>