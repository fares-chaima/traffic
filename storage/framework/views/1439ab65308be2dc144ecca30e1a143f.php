

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-key me-2"></i>Historique des Clés API
    </h2>
</div>
<p class="text-muted mb-4">Historique complet de toutes les clés API créées dans le système.</p>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-list me-2"></i>Toutes les Clés API</span>
        <span class="badge bg-white text-dark"><?php echo e($tokens->total()); ?> clés</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Nom de la Clé</th>
                        <th>Token (Hash)</th>
                        <th>Créé le</th>
                        <th>Dernière Utilisation</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tokens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $token): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-secondary text-white me-2">
                                    <?php echo e($token->user ? ($token->user->avatar_initials ?? strtoupper(substr($token->user->name, 0, 2))) : 'N/A'); ?>

                                </div>
                                <div>
                                    <?php if($token->user): ?>
                                        <div class="fw-bold"><?php echo e($token->user->name); ?></div>
                                        <small class="text-muted"><?php echo e($token->user->email); ?></small>
                                    <?php else: ?>
                                        <div class="text-muted">Utilisateur supprimé</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold"><?php echo e($token->name); ?></td>
                        <td>
                            <code class="small"><?php echo e(substr($token->token, 0, 20)); ?>...</code>
                        </td>
                        <td class="text-muted"><?php echo e($token->created_at->format('d/m/Y H:i')); ?></td>
                        <td class="text-muted">
                            <?php if($token->last_used_at): ?>
                                <?php echo e($token->last_used_at->format('d/m/Y H:i')); ?>

                            <?php else: ?>
                                Jamais utilisée
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($token->is_active): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-key fa-2x mb-2 opacity-25"></i>
                            <p class="mb-0">Aucune clé API trouvée</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        <?php echo e($tokens->links()); ?>

    </div>
</div>

<style>
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/api_keys_history.blade.php ENDPATH**/ ?>