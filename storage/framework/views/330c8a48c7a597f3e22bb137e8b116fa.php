<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">API Keys</h2>
    <div class="small">
        <a href="<?php echo e(route('traffic_hub.docs')); ?>" class="text-decoration-none me-3" style="color: #0d6efd;">API Documentation</a>
        <span class="text-muted">|</span>
        <a href="#" class="text-decoration-none ms-3" style="color: #6c757d;">Security Settings</a>
    </div>
</div>
<p class="text-muted mb-4">Manage your API keys.</p>

<button class="btn btn-primary btn-generate mb-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
    <i class="fa-solid fa-plus me-2"></i> Generate New Key
</button>

<?php if(session('new_token')): ?>
<div class="alert alert-success border-0 shadow-sm mb-4 d-flex justify-content-between align-items-center">
    <div>
        <strong>Key Generated!</strong> Copy it now, it won't be shown again: 
        <code class="ms-2 p-1 bg-white rounded"><?php echo e(session('new_token')); ?></code>
    </div>
    <button class="btn btn-sm btn-outline-success border-0" onclick="navigator.clipboard.writeText('<?php echo e(session('new_token')); ?>'); alert('Copied!')">
        <i class="fa-solid fa-copy"></i>
    </button>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Name</th>
                    <th>API Key</th>
                    <th>Created</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tokens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $token): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="ps-4 fw-bold"><?php echo e($token->name); ?></td>
                    <td>
                        <div class="api-key-box">
                            <span>sk-<?php echo e(substr($token->token, 0, 8)); ?>...<?php echo e(substr($token->token, -4)); ?></span>
                            <button class="btn btn-sm p-0 text-muted" title="Copy" onclick="alert('Full key is hidden for security')">
                                <i class="fa-solid fa-copy small"></i> <span style="font-size: 0.75rem;">Copy</span>
                            </button>
                        </div>
                    </td>
                    <td class="text-muted"><?php echo e($token->created_at->format('Y-m-d')); ?></td>
                    <td>
                        <div class="status-badge">
                            <span class="dot <?php echo e($token->is_active ? 'dot-active' : 'dot-inactive'); ?>"></span>
                            <span><?php echo e($token->is_active ? 'Active' : 'Inactive'); ?></span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn-action"><i class="fa-solid fa-pencil small"></i></button>
                            <form action="<?php echo e(route('traffic_hub.revoke', $token->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-action text-danger" onclick="return confirm('Revoke this key?')">
                                    <i class="fa-solid fa-trash-can small"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">No API keys found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="generateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Generate New API Key</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('traffic_hub.generate')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Application Name</label>
                        <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="e.g. Mobile App Key" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-toggle="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/dashboard.blade.php ENDPATH**/ ?>