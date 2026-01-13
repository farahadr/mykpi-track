<?php $docType = $docType ?? 'cv'; ?>
<?= $this->include('partials/promotion_stepper'); ?>

<style>
    /* Keep long filenames from breaking the layout */
    .uploaded-file-name {
        max-width: 260px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }
</style>

<div class="row">

<div class="col-lg-6 mb-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Upload New <?= esc($page_subtitle) ?></h5>
        </div>

        <form action="/document/<?= esc($docType) ?>/upload" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="card-body pb-2">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <p class="text-muted">Only PDF, DOC, or DOCX files are allowed (Max 5MB).</p>

                <div class="mb-2">
                    <label class="form-label">Select file</label>
                    <input class="form-control" type="file" name="document_file" required>
                </div>
                <!-- Demo open button removed as requested -->
                <?php if (($docType ?? '') === 'cv'): ?>
                <div class="mb-2">
                    <label class="form-label">Or fetch from UPSI expert link</label>
                    <div class="d-flex gap-2">
                        <input type="url" name="fetch_url" id="fetchUrlInput" class="form-control" placeholder="https://directory.upsi.edu.my/experts/cv/..." />
                        <button type="button" id="fetchFromUpsiBtn" class="btn btn-outline-secondary">Fetch</button>
                    </div>
                    <div class="form-text">Paste the UPSI expert CV link and click Fetch to download and attach the file.</div>
                </div>
                <?php endif; ?>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-theme-primary">
                    <i class="bi bi-upload"></i> Upload File
                </button>
            </div>
        </form>
    </div>
</div>

<div class="col-lg-6 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-header">
            <h5 class="mb-0">Uploaded Files (<?= count($documents ?? []) ?>)</h5>
        </div>

        <div class="card-body">
        <?php
            // For demo purposes, show the UPSI Tarik CV as a demo item on the CV page.
            $showDemo = ($docType === 'cv');
        ?>
        <?php if (!empty($documents) || $showDemo): ?>
            <div class="list-group">
            <?php if ($showDemo): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center demo-doc-item" data-demo="1">
                    <div class="me-3 flex-grow-1">
                        <strong class="uploaded-file-name" title="CV UPSI EXPERT">CV UPSI EXPERT</strong>
                        <div class="text-muted small">Source: directory.upsi.edu.my</div>
                    </div>
                    <div>
                        <a href="https://directory.upsi.edu.my/experts/cv/0B16D65ADA8106FC" target="_blank" rel="noopener" class="btn btn-sm btn-info">
                            View
                        </a>
                        <button type="button" class="btn btn-sm btn-danger demo-delete-btn">Delete</button>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($documents)): ?>
                <?php foreach ($documents as $doc): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="me-3 flex-grow-1">
                            <strong class="uploaded-file-name" title="<?= esc($doc['filename']) ?>"><?= esc($doc['filename']) ?></strong>
                            <div class="text-muted small">Uploaded: <?= date('d M Y') ?></div>
                        </div>
                        <div>
                            <?php if (! empty($doc['filepath'])): ?>
                                <a href="/document/<?= esc($docType) ?>/view/<?= $doc['id'] ?>" class="btn btn-sm btn-info" target="_blank" rel="noopener">View</a>
                            <?php elseif (! empty($doc['link'])): ?>
                                <a href="<?= esc($doc['link']) ?>" class="btn btn-sm btn-info" target="_blank" rel="noopener">View</a>
                            <?php else: ?>
                                <a href="/document/<?= esc($docType) ?>/download/<?= $doc['id'] ?>" class="btn btn-sm btn-info">Download</a>
                            <?php endif; ?>

                            <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-delete-url="/document/<?= esc($docType) ?>/delete/<?= $doc['id'] ?>">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-4">
                No files have been uploaded yet.
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

</div>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this file?
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="modalDeleteButton" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('deleteConfirmModal')
    .addEventListener('show.bs.modal', function (event) {
        document.getElementById('modalDeleteButton')
            .href = event.relatedTarget.getAttribute('data-delete-url');
    });
</script>

<script>
// Fetch from UPSI button behaviour: set form hidden input and submit
document.addEventListener('DOMContentLoaded', function(){
    var fetchBtn = document.getElementById('fetchFromUpsiBtn');
    if (!fetchBtn) return;
    fetchBtn.addEventListener('click', function(){
        var url = document.getElementById('fetchUrlInput').value.trim();
        if (!url) { alert('Please paste the UPSI CV URL first.'); return; }
        // Validate basic UPSI host
        try{
            var u = new URL(url);
            if (!/upsi\.edu\.my$/i.test(u.hostname) && !/directory\.upsi\.edu\.my$/i.test(u.hostname)){
                if (!confirm('The URL host does not appear to be UPSI. Continue?')) return;
            }
        }catch(e){ alert('Invalid URL'); return; }

        // Add a hidden input to signal fetch on server-side and submit the form
        var form = document.querySelector('form[action^="/document/"]');
        if (!form) { alert('Upload form not found'); return; }
        var existing = form.querySelector('input[name="fetch_url"]');
        if (!existing){
            var inp = document.createElement('input'); inp.type = 'hidden'; inp.name = 'fetch_url'; inp.value = url;
            form.appendChild(inp);
        } else { existing.value = url; }
        // Also set upload_type to fetch so server can distinguish
        var t = form.querySelector('input[name="upload_type"]');
        if (!t){ var t2 = document.createElement('input'); t2.type='hidden'; t2.name='upload_type'; t2.value='fetch'; form.appendChild(t2); }
        else t.value = 'fetch';

        // Submit
        form.submit();
    });
});
</script>

<script>
// Demo delete: remove the demo UPSI item from the list (client-side only)
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.demo-delete-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            var item = this.closest('.demo-doc-item');
            if (!item) return;
            if (!confirm('Remove demo item from the list? This will not affect any real uploads.')) return;
            item.remove();
        });
    });
});
</script>

<div class="row mt-4">
    <div class="col-12 d-flex justify-content-end gap-2">
        <a href="/document" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Timeline
        </a>

        <?php if (!empty($nextLink)): ?>
            <a href="<?= esc($nextLink) ?>" class="btn btn-theme-primary">
                Next: <?= esc($nextTitle) ?> <i class="bi bi-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>
</div>
