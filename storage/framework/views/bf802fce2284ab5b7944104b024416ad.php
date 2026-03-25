

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-gears me-2"></i>Admin Panel
    </h2>
    <div class="small">
        <span class="text-muted">Gestion avancée (workers, logs, configuration)</span>
        <span class="badge bg-primary ms-2"><?php echo e($signalsCount); ?> signalements</span>
    </div>
</div>
<p class="text-muted mb-4">Outils réservés à l'administrateur.</p>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="<?php echo e(route('traffic_hub.admin.users')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2"><i class="fa-solid fa-users fa-2x"></i></div>
                    <h3 class="mb-0"><?php echo e($totalUsers); ?></h3>
                    <small class="text-muted">Total Utilisateurs</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?php echo e(route('traffic_hub.admin.users')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2"><i class="fa-solid fa-user-check fa-2x"></i></div>
                    <h3 class="mb-0"><?php echo e($activeUsers); ?></h3>
                    <small class="text-muted">Utilisateurs Actifs</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?php echo e(route('traffic_hub.admin.users')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2"><i class="fa-solid fa-user-clock fa-2x"></i></div>
                    <h3 class="mb-0"><?php echo e($pendingUsers); ?></h3>
                    <small class="text-muted">En Attente</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?php echo e(route('traffic_hub.admin.api_keys')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="fa-solid fa-key fa-2x"></i></div>
                    <h3 class="mb-0"><?php echo e($totalApiKeys); ?> <small class="text-muted">(<?php echo e($activeApiKeys); ?>)</small></h3>
                    <small class="text-muted">Clés API (actives)</small>
                </div>
            </div>
        </a>
    </div>
</div>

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

<div class="row g-4">
    <!-- Left Column -->
    <div class="col-lg-6">
        <!-- Worker Status Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-robot me-2"></i>Worker (chaima.py)</span>
                <span id="worker-badge" class="badge <?php echo e($workerStatus['is_running'] ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e($workerStatus['is_running'] ? 'En marche' : 'Arrêté'); ?>

                </span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <span class="fw-bold">État du worker :</span>
                    <span id="worker-status-text" class="ms-2 <?php echo e($workerStatus['is_running'] ? 'text-success' : 'text-muted'); ?>">
                        <i class="fa-solid fa-<?php echo e($workerStatus['is_running'] ? 'play' : 'stop'); ?> me-1"></i>
                        <?php echo e($workerStatus['is_running'] ? 'En marche' : 'Arrêté'); ?>

                    </span>
                    <span class="ms-auto text-muted small">Dernière vérification: <?php echo e($workerStatus['last_check']); ?></span>
                </div>
                
                <div id="worker-controls" class="btn-group mb-3" role="group">
                    <button type="button" id="btn-start" class="btn btn-success <?php echo e($workerStatus['is_running'] ? 'd-none' : ''); ?>" onclick="controlWorker('start')">
                        <i class="fa-solid fa-play me-1"></i> Lancer
                    </button>
                    <button type="button" id="btn-stop" class="btn btn-danger <?php echo e(!$workerStatus['is_running'] ? 'd-none' : ''); ?>" onclick="controlWorker('stop')">
                        <i class="fa-solid fa-stop me-1"></i> Arrêter
                    </button>
                    <button type="button" id="btn-restart" class="btn btn-warning <?php echo e(!$workerStatus['is_running'] ? 'd-none' : ''); ?>" onclick="controlWorker('restart')">
                        <i class="fa-solid fa-rotate me-1"></i> Redémarrer
                    </button>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm" onclick="refreshLogs()">
                        <i class="fa-solid fa-rotate me-1"></i> Actualiser les logs
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="clearLogs()">
                        <i class="fa-solid fa-trash me-1"></i> Vider le terminal
                    </button>
                </div>
            </div>
        </div>

        <!-- Configuration Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <i class="fa-solid fa-gear me-2"></i>Configuration
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('traffic_hub.config.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="interval" class="form-label">
                            <i class="fa-solid fa-clock me-1"></i> Intervalle récupération données (secondes)
                        </label>
                        <input type="number" class="form-control" id="interval" name="interval" 
                               value="<?php echo e($config['interval'] ?? 120); ?>" min="10" max="3600">
                        <div class="form-text">Valeur actuelle: <?php echo e($config['interval'] ?? 120); ?> secondes</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="wilayas" class="form-label">
                            <i class="fa-solid fa-city me-1"></i> Wilayas (séparées par virgule)
                        </label>
                        <input type="text" class="form-control" id="wilayas" name="wilayas" 
                               value="<?php echo e(implode(',', $config['wilayas'] ?? [])); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save me-1"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-6">
        <!-- Signal Management Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-bullhorn me-2"></i>Signalements</span>
                <span class="badge bg-white text-danger"><?php echo e($signalsCount); ?></span>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2 mb-3">
                    <form action="<?php echo e(route('traffic_hub.signals.clear')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer TOUS les signalements? Cette action est irréversible.')">
                            <i class="fa-solid fa-trash me-1"></i> Vider tous les signalements
                        </button>
                    </form>
                    
                    <form action="<?php echo e(route('traffic_hub.data.clear')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer TOUS les données de suivi?')">
                            <i class="fa-solid fa-database me-1"></i> Vider les données de suivi
                        </button>
                    </form>
                </div>
                <div class="alert alert-warning small mb-0">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Attention : ces actions sont irréversibles.
                </div>
            </div>
        </div>

        <!-- Recent Signals Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-list me-2"></i>Signalements récents</span>
                <a href="<?php echo e(route('traffic_hub.signals')); ?>" class="btn btn-sm btn-outline-light">Voir tout</a>
            </div>
            <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">
                <?php if($recentSignals->count() > 0): ?>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Type</th>
                                <th>Localisation</th>
                                <th>Statut</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $recentSignals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $signal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php 
                                $data = is_array($signal->data) ? $signal->data : json_decode($signal->data, true) ?? []; 
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <span class="badge <?php echo e(($data['incident_type'] ?? '') == 'Accident' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                                        <?php echo e($data['incident_type'] ?? 'Incident'); ?>

                                    </span>
                                </td>
                                <td class="small"><?php echo e($data['street_name'] ?? 'Non précisée'); ?></td>
                                <td>
                                    <?php if($signal->is_resolved): ?>
                                        <span class="badge bg-success">Résolu</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Actif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <?php if(!$signal->is_resolved): ?>
                                        <form action="<?php echo e(route('traffic_hub.signals.resolve', $signal->id)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Marquer comme résolu">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('traffic_hub.signals.delete', $signal->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer ce signalement?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-bell-slash fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0">Aucun signalement</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Worker Logs Card (Terminal) -->
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
                <span class="small fw-bold"><i class="fa-solid fa-terminal me-2 text-success"></i>TERMINAL - LOGS EN DIRECT</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="spinner-grow spinner-grow-sm text-success d-none" id="log-spinner" role="status" style="width: 8px; height: 8px;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span class="badge bg-dark border border-secondary text-muted small px-2 py-1" style="font-size: 10px;">AUTO-SCROLL ON</span>
                </div>
            </div>
            <div class="card-body p-0" style="background: #0c0c0c; border: 1px solid #333; border-top: none;">
                <div id="terminal-container" style="height: 450px; overflow-y: auto; padding: 15px; font-family: 'Consolas', 'Courier New', monospace; scrollbar-width: thin; scrollbar-color: #333 #0c0c0c;">
                    <div id="worker-logs" class="mb-0" style="white-space: pre-wrap; color: #00ff41; font-size: 13px; text-shadow: 0 0 5px rgba(0, 255, 65, 0.2);"><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<span class="text-secondary opacity-50">[<?php echo e(now()->format('H:i:s')); ?>]</span> <?php echo e($log); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<span class="text-secondary">SYSTEM: Terminal prêt. Cliquez sur "Lancer" pour démarrer le worker...</span><?php endif; ?></div>
                </div>
            </div>
            <div class="card-footer bg-dark border-0 py-1 px-3 d-flex justify-content-between align-items-center">
                <span class="text-muted" style="font-size: 10px;"><?php echo e(base_path('chaima.py')); ?></span>
                <span class="text-success small" style="font-size: 10px; font-family: monospace;">$ python chaima.py _</span>
            </div>
        </div>
    </div>
</div>

<script>
    let isRunning = <?php echo e($workerStatus['is_running'] ? 'true' : 'false'); ?>;
    let logInterval;

    // Function to control worker via AJAX
    function controlWorker(action) {
        const btnStart = document.getElementById('btn-start');
        const btnStop = document.getElementById('btn-stop');
        const btnRestart = document.getElementById('btn-restart');
        
        let url = '';
        if (action === 'start') url = '<?php echo e(route("traffic_hub.worker.start")); ?>';
        else if (action === 'stop') url = '<?php echo e(route("traffic_hub.worker.stop")); ?>';
        else if (action === 'restart') url = '<?php echo e(route("traffic_hub.worker.restart")); ?>';

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(() => {
            // Update UI status immediately
            updateWorkerStatusUI(action !== 'stop');
            // Refresh logs immediately and start frequent polling
            refreshLogs();
            if (action !== 'stop') {
                startLogPolling(2000); // 2 seconds if running
            } else {
                startLogPolling(10000); // 10 seconds if stopped
            }
        })
        .catch(error => console.error('Worker control failed:', error));
    }

    function updateWorkerStatusUI(running) {
        isRunning = running;
        const badge = document.getElementById('worker-badge');
        const statusText = document.getElementById('worker-status-text');
        const btnStart = document.getElementById('btn-start');
        const btnStop = document.getElementById('btn-stop');
        const btnRestart = document.getElementById('btn-restart');
        const spinner = document.getElementById('log-spinner');

        if (running) {
            badge.className = 'badge bg-success';
            badge.textContent = 'En marche';
            statusText.className = 'ms-2 text-success';
            statusText.innerHTML = '<i class="fa-solid fa-play me-1"></i> En marche';
            btnStart.classList.add('d-none');
            btnStop.classList.remove('d-none');
            btnRestart.classList.remove('d-none');
            spinner.classList.remove('d-none');
        } else {
            badge.className = 'badge bg-secondary';
            badge.textContent = 'Arrêté';
            statusText.className = 'ms-2 text-muted';
            statusText.innerHTML = '<i class="fa-solid fa-stop me-1"></i> Arrêté';
            btnStart.classList.remove('d-none');
            btnStop.classList.add('d-none');
            btnRestart.classList.add('d-none');
            spinner.classList.add('d-none');
        }
    }

    // Function to refresh logs
    function refreshLogs() {
        fetch('<?php echo e(route("traffic_hub.worker.logs")); ?>')
            .then(response => response.json())
            .then(data => {
                const logsContainer = document.getElementById('worker-logs');
                const terminal = document.getElementById('terminal-container');
                
                if (data.logs && data.logs.length > 0) {
                    let formattedLogs = '';
                    const now = new Date().toLocaleTimeString();
                    data.logs.forEach(log => {
                        if (log.trim()) {
                            const escapedLog = log.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
                            formattedLogs += `<span class="text-secondary opacity-50 small">[${now}]</span> ${escapedLog}\n`;
                        }
                    });
                    logsContainer.innerHTML = formattedLogs;
                    // Auto scroll to bottom
                    terminal.scrollTop = terminal.scrollHeight;
                } else if (isRunning) {
                    logsContainer.innerHTML = '<span class="text-secondary">SYSTEM: Attente du flux de données...</span>';
                } else {
                    logsContainer.innerHTML = '<span class="text-secondary">SYSTEM: Aucun log disponible.</span>';
                }
            })
            .catch(error => console.error('Logs refresh failed:', error));
    }

    // Function to clear logs
    function clearLogs() {
        if (!confirm('Voulez-vous vider le terminal ?')) return;
        
        fetch('<?php echo e(route("traffic_hub.worker.logs.clear")); ?>', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(() => {
            document.getElementById('worker-logs').textContent = 'Terminal vidé.';
        })
        .catch(error => console.error('Clear logs failed:', error));
    }

    function startLogPolling(ms) {
        if (logInterval) clearInterval(logInterval);
        logInterval = setInterval(refreshLogs, ms);
    }

    // Auto-refresh worker status every 10 seconds
    setInterval(function() {
        fetch('<?php echo e(route("traffic_hub.worker.status")); ?>')
            .then(response => response.json())
            .then(data => {
                updateWorkerStatusUI(data.is_running);
            })
            .catch(error => console.error('Status check failed:', error));
    }, 10000);

    // Initial setup
    if (isRunning) {
        startLogPolling(2000);
        document.getElementById('log-spinner').classList.remove('d-none');
    } else {
        startLogPolling(10000);
    }

    // Initial scroll to bottom
    const terminal = document.getElementById('terminal-container');
    terminal.scrollTop = terminal.scrollHeight;
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/admin.blade.php ENDPATH**/ ?>