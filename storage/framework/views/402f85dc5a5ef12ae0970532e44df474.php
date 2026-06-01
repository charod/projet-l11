

<?php $__env->startSection('content'); ?>

<div class="auth-shell">
    <div class="auth-bg-glow auth-bg-glow-1"></div>
    <div class="auth-bg-glow auth-bg-glow-2"></div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-8 col-lg-5">

                <div class="auth-card">

                    
                    <div class="auth-header text-center">

                       <div class="auth-logo-wrap">
    <img src="<?php echo e(asset('assets/images/1.png')); ?>"
         alt="OkazDuCoin"
         class="auth-logo">
</div>

                        <h1 class="auth-title">
                            Bon retour 👋
                        </h1>

                        <p class="auth-subtitle">
                            Connectez-vous à votre compte OkazDuCoin
                        </p>
                    </div>

                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('status')): ?>
                        <div class="alert alert-info rounded-4 border-0 shadow-sm mb-4">
                            <?php echo e(session('status')); ?>

                        </div>
                    <?php endif; ?>

                    
                    <div class="mb-4">

                        <a href="<?php echo e(route('auth.google')); ?>"
                           class="social-btn google-btn">

                            <div class="social-icon">
                                <i class="fab fa-google"></i>
                            </div>

                            <span>
                                Continuer avec Google
                            </span>
                        </a>

                    </div>

                    
                    <div class="auth-divider">
                        <span>ou continuer avec email</span>
                    </div>

                    
                    <form method="POST"
                          action="<?php echo e(route('login')); ?>"
                          class="auth-form">
                        <?php echo csrf_field(); ?>

                        
                        <div class="mb-4">

                            <label for="email"
                                   class="auth-label">
                                Adresse email
                            </label>

                            <div class="auth-input-wrap">

                                <i class="bi bi-envelope auth-input-icon"></i>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="auth-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       placeholder="exemple@email.com"
                                       value="<?php echo e(old('email')); ?>"
                                       required
                                       autofocus>
                            </div>

                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block mt-2">
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-3">

                            <label for="password"
                                   class="auth-label">
                                Mot de passe
                            </label>

                            <div class="auth-input-wrap">

                                <i class="bi bi-lock auth-input-icon"></i>

                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="auth-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       placeholder="Votre mot de passe"
                                       required>

                                <button type="button"
                                        class="password-toggle"
                                        onclick="togglePassword()">

                                    <i class="bi bi-eye" id="passwordIcon"></i>
                                </button>
                            </div>

                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block mt-2">
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="auth-options">

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="remember"
                                       id="remember"
                                       <?php echo e(old('remember') ? 'checked' : ''); ?>>

                                <label class="form-check-label"
                                       for="remember">
                                    Rester connecté
                                </label>
                            </div>

                            <a href="<?php echo e(route('password.request')); ?>"
                               class="forgot-link">
                                Mot de passe oublié ?
                            </a>

                        </div>

                        
                        <button type="submit"
                                class="auth-submit-btn">

                            <span>Se connecter</span>

                            <i class="bi bi-arrow-right-short"></i>
                        </button>

                    </form>

                    
                    <div class="auth-footer">

                        <p>
                            Pas encore de compte ?
                        </p>

                        <a href="<?php echo e(route('register')); ?>">
                            Créer un compte
                        </a>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<style>

:root{
    --auth-indigo: #4f46e5;
    --auth-indigo-dark: #312e81;
    --auth-indigo-soft: #eef2ff;
    --auth-text: #0f172a;
    --auth-muted: #64748b;
    --auth-border: #e2e8f0;
}

/* BACKGROUND */

.auth-shell{
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    background:
        radial-gradient(circle at top left, rgba(79,70,229,0.08), transparent 35%),
        radial-gradient(circle at bottom right, rgba(99,102,241,0.08), transparent 35%),
        #f8fafc;
}

.auth-bg-glow{
    position: absolute;
    border-radius: 999px;
    filter: blur(90px);
    opacity: 0.6;
}

.auth-bg-glow-1{
    width: 300px;
    height: 300px;
    background: #6366f1;
    top: -120px;
    left: -120px;
}

.auth-bg-glow-2{
    width: 260px;
    height: 260px;
    background: #818cf8;
    right: -100px;
    bottom: -100px;
}

/* CARD */

.auth-card{
    position: relative;
    z-index: 2;

    background: rgba(255,255,255,0.82);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.7);

    border-radius: 34px;

    padding: 42px;

    box-shadow:
        0 10px 40px rgba(15,23,42,0.08),
        inset 0 1px 0 rgba(255,255,255,0.7);
}

/* HEADER */

.auth-logo{
    width: 62px;
    height: 62px;
    object-fit: contain;
    margin-bottom: 18px;
}

.auth-title{
    font-size: 2rem;
    font-weight: 900;
    color: var(--auth-text);
    margin-bottom: 8px;
    letter-spacing: -1px;
}

.auth-subtitle{
    color: var(--auth-muted);
    font-size: 0.96rem;
    margin-bottom: 0;
}

/* SOCIAL */

.social-btn{
    width: 100%;
    height: 58px;

    border-radius: 18px;

    border: 1px solid var(--auth-border);

    background: white;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;

    text-decoration: none;

    font-weight: 700;
    color: #111827;

    transition: all 0.22s ease;
}

.social-btn:hover{
    transform: translateY(-2px);

    box-shadow:
        0 10px 24px rgba(15,23,42,0.08);

    color: #111827;
}

.social-icon{
    width: 38px;
    height: 38px;

    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #fff4f2;
    color: #ea4335;
}
/* LOGO */
.auth-logo{
    width: clamp(160px, 28vw, 240px);
    height: auto;
}
/* DIVIDER */

.auth-divider{
    position: relative;
    text-align: center;
    margin: 32px 0;
}

.auth-divider::before{
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--auth-border);
}

.auth-divider span{
    position: relative;
    z-index: 2;

    background: rgba(255,255,255,0.95);

    padding: 0 14px;

    color: var(--auth-muted);
    font-size: 0.88rem;
}

/* FORM */

.auth-label{
    font-weight: 700;
    color: var(--auth-text);
    margin-bottom: 10px;
    display: block;
}

.auth-input-wrap{
    position: relative;
}

.auth-input-icon{
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1rem;
}

.auth-input{
    width: 100%;
    height: 58px;

    border-radius: 18px;

    border: 1px solid var(--auth-border);

    background: rgba(255,255,255,0.9);

    padding-left: 52px;
    padding-right: 52px;

    font-size: 1rem;

    transition: all 0.2s ease;
}

.auth-input:focus{
    outline: none;

    border-color: var(--auth-indigo);

    box-shadow:
        0 0 0 4px rgba(79,70,229,0.12);
}

.password-toggle{
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);

    border: none;
    background: transparent;

    color: #64748b;
}

/* OPTIONS */

.auth-options{
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-bottom: 28px;
}

.forgot-link{
    color: var(--auth-indigo);
    font-weight: 600;
    text-decoration: none;
}

.forgot-link:hover{
    color: var(--auth-indigo-dark);
}

/* BUTTON */

.auth-submit-btn{
    width: 100%;
    height: 58px;

    border: none;

    border-radius: 18px;

    background:
        linear-gradient(135deg, #4f46e5, #6366f1);

    color: white;

    font-weight: 800;
    font-size: 1rem;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    transition: all 0.25s ease;

    box-shadow:
        0 12px 24px rgba(79,70,229,0.22);
}

.auth-submit-btn:hover{
    transform: translateY(-2px);

    box-shadow:
        0 16px 32px rgba(79,70,229,0.28);
}

/* FOOTER */

.auth-footer{
    margin-top: 30px;
    text-align: center;
}

.auth-footer p{
    color: var(--auth-muted);
    margin-bottom: 6px;
}

.auth-footer a{
    color: var(--auth-indigo);
    font-weight: 800;
    text-decoration: none;
}

/* MOBILE */

@media(max-width: 576px){

    .auth-card{
        padding: 28px 22px;
        border-radius: 28px;
    }

    .auth-title{
        font-size: 1.7rem;
    }

    .auth-options{
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}

</style>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/auth/login.blade.php ENDPATH**/ ?>