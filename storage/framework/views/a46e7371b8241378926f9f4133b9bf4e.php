<?php $__env->startComponent('mail::message'); ?>

<div style="text-align: center; background: #4361ee; padding: 20px; border-radius: 10px 10px 0 0;">
    <h1 style="color: white; margin: 0;">OkazDuCoin</h1>
    <p style="color: white; margin: 10px 0 0;">Réinitialisation de votre mot de passe</p>
</div>


<div style="padding: 30px; text-align: center; background: #f8f9fa;">
    <h2>Bonjour <?php echo new \Illuminate\Support\EncodedHtmlString($user->name ?? 'utilisateur'); ?>,</h2>
    <p>Vous avez demandé une réinitialisation de votre mot de passe.</p>
    <p>Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :</p>

    <?php $__env->startComponent('mail::button', ['url' => $url, 'color' => 'success']); ?>
        Réinitialiser mon mot de passe
    <?php echo $__env->renderComponent(); ?>

    <p style="color: #666; font-size: 0.9em; margin-top: 30px;">
        Ce lien expire dans <?php echo new \Illuminate\Support\EncodedHtmlString(config('auth.passwords.'.config('auth.defaults.passwords').'.expire')); ?> minutes.
    </p>
    <p style="color: #666; font-size: 0.9em;">
        Si vous n'avez pas demandé cette réinitialisation, ignorez simplement cet email.
    </p>
</div>


<div style="text-align: center; padding: 20px; background: #eeeeee; border-radius: 0 0 10px 10px; font-size: 0.8em; color: #666;">
    © <?php echo new \Illuminate\Support\EncodedHtmlString(date('Y')); ?> OkazDuCoin • Tous droits réservés<br>
    Vous recevez cet email car une demande a été faite sur votre compte.
</div>
<?php echo $__env->renderComponent(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/vendor/notifications/email.blade.php ENDPATH**/ ?>