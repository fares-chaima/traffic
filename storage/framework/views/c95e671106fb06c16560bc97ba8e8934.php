<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">Signalements</h2>
    <div class="small">
        <span class="text-muted">Historique des incidents reçus en temps réel</span>
    </div>
</div>
<p class="text-muted mb-4">Consultez les alertes envoyées par les plateformes de Fleet Management.</p>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Type</th>
                    <th>Localisation (Rue)</th>
                    <th>Coordonnées</th>
                    <th>Date & Heure</th>
                    <th class="text-end pe-4">Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $signals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $signal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php 
                    $data = is_array($signal->data) ? $signal->data : json_decode($signal->data, true) ?? []; 
                ?>
                <tr>
                    <td class="ps-4">
                        <span class="badge <?php echo e(($data['incident_type'] ?? '') == 'Accident' ? 'bg-danger' : 'bg-warning text-dark'); ?> px-3 py-2 rounded-pill">
                            <i class="fa-solid <?php echo e(($data['incident_type'] ?? '') == 'Accident' ? 'fa-car-burst' : 'fa-triangle-exclamation'); ?> me-1"></i>
                            <?php echo e($data['incident_type'] ?? 'Incident'); ?>

                        </span>
                    </td>
                    <td class="fw-medium text-dark"><?php echo e($data['street_name'] ?? 'Non précisée'); ?></td>
                    <td class="text-muted small">
                        <i class="fa-solid fa-location-dot me-1 text-primary"></i>
                        <?php echo e(round($data['latitude'] ?? 0, 5)); ?>, <?php echo e(round($data['longitude'] ?? 0, 5)); ?>

                    </td>
                    <td class="text-muted"><?php echo e($signal->created_at->format('d/m/Y H:i:s')); ?></td>
                    <td class="text-end pe-4">
                        <div class="status-badge justify-content-end">
                            <span class="dot dot-active"></span>
                            <span class="small fw-bold">Reçu</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-bell-slash fa-3x mb-3 opacity-25"></i>
                        <p>Aucun signalement reçu pour le moment.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <?php echo e($signals->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/signals.blade.php ENDPATH**/ ?>