

<?php $__env->startSection('content'); ?>
<div class="card shadow-lg border-0">
    <div class="card-header text-white text-center py-4 border-0">
        <h3 class="mb-1 fw-bold">Rejoindre Traffic Hub</h3>
        <p class="mb-0 opacity-75 small">Créez votre compte développeur</p>
    </div>
    <div class="card-body p-4 p-md-5">
        <?php if($errors->any()): ?>
            <div class="alert alert-danger border-0 mb-4 shadow-sm">
                <ul class="mb-0 small">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('register')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted mb-1">Nom complet</label>
                <div class="input-group custom-input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user text-primary"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" value="<?php echo e(old('name')); ?>" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted mb-1">Adresse Email</label>
                <div class="input-group custom-input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope text-primary"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" value="<?php echo e(old('email')); ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted mb-1">Téléphone</label>
                <div class="input-group custom-input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone text-primary"></i></span>
                    <input type="text" name="phone" class="form-control" placeholder="05XXXXXXXX" value="<?php echo e(old('phone')); ?>">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label small fw-bold text-muted mb-1">Mot de passe</label>
                    <div class="input-group custom-input-group">
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-muted mb-1">Confirmer</label>
                    <div class="input-group custom-input-group">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary py-3 fw-bold shadow-sm text-uppercase tracking-wider">
                    S'INSCRIRE <i class="fa-solid fa-user-plus ms-2"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="card-footer bg-transparent border-0 text-center pb-4">
        <p class="small text-muted">Vous avez déjà un compte? <a href="<?php echo e(route('login')); ?>" class="text-primary fw-bold text-decoration-none">Se connecter</a></p>
    </div>
</div>

<style>
    .custom-input-group {
        background-color: #f8f9fa;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    
    .custom-input-group:focus-within {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        background-color: #fff;
    }

    .custom-input-group .input-group-text {
        background: transparent;
        border: none;
        padding-left: 15px;
        padding-right: 10px;
    }

    .custom-input-group .form-control {
        background: transparent;
        border: none;
        padding: 12px 15px 12px 5px;
        font-size: 0.9rem;
    }

    .custom-input-group .form-control:focus {
        box-shadow: none;
        background: transparent;
    }

    .custom-check .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    .tracking-wider {
        letter-spacing: 0.5px;
    }

    .btn-primary {
        border-radius: 12px;
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/auth/register.blade.php ENDPATH**/ ?>