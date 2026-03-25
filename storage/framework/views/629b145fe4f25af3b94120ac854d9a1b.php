

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-users me-2"></i>Gestion des Utilisateurs
    </h2>
</div>
<p class="text-muted mb-4">Gérez les comptes utilisateurs, leurs approbations et statuts.</p>

<?php if(session('success')): ?>
<div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-list me-2"></i>Liste des Utilisateurs</span>
        <span class="badge bg-white text-primary"><?php echo e($users->total()); ?> utilisateurs</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Rôle</th>
                        <th>Clés API</th>
                        <th>Statut</th>
                        <th>Dernière Connexion</th>
                        <th>Créé le</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-2">
                                    <?php echo e($user->avatar_initials ?? strtoupper(substr($user->name, 0, 2))); ?>

                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo e($user->name); ?></div>
                                    <small class="text-muted"><?php echo e($user->email); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?php echo e($user->role === 'admin' ? 'bg-danger' : 'bg-secondary'); ?>">
                                <?php echo e($user->role); ?>

                            </span>
                        </td>
                        <td>
                            <span class="text-muted"><?php echo e($user->tokens_count ?? 0); ?></span>
                        </td>
                        <td>
                            <?php if($user->is_active): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactif</span>
                            <?php endif; ?>
                            <?php if($user->is_approved): ?>
                                <span class="badge bg-primary">Approuvé</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">En attente</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted">
                            <?php echo e($user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais'); ?>

                        </td>
                        <td class="text-muted">
                            <?php echo e($user->created_at->format('d/m/Y')); ?>

                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?php echo e(route('traffic_hub.admin.users.details', $user->id)); ?>" class="btn btn-sm btn-action" title="Voir détails">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                
                                <?php if(!$user->is_approved): ?>
                                <form action="<?php echo e(route('traffic_hub.admin.users.approve', $user->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-action text-success" title="Approuver">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                
                                <form action="<?php echo e(route('traffic_hub.admin.users.toggle', $user->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-action <?php echo e($user->is_active ? 'text-warning' : 'text-success'); ?>" title="<?php echo e($user->is_active ? 'Désactiver' : 'Activer'); ?>">
                                        <i class="fa-solid fa-<?php echo e($user->is_active ? 'ban' : 'play'); ?>"></i>
                                    </button>
                                </form>
                                
                                <?php if($user->id !== Auth::id()): ?>
                                <form action="<?php echo e(route('traffic_hub.admin.users.delete', $user->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-action text-danger" title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-users fa-2x mb-2 opacity-25"></i>
                            <p class="mb-0">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        <?php echo e($users->links()); ?>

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

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/users.blade.php ENDPATH**/ ?>