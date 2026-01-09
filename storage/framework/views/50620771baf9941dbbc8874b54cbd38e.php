
<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des utilisateurs</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Nom d'utilisateur</th>
                    <th>Téléphone</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($user->id); ?></td>
                    <td><?php echo e($user->name); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td><?php echo e($user->username); ?></td>
                    <td><?php echo e($user->phone ?? 'Non renseigné'); ?></td>
                   <td>
                    
                <!-- Bouton Ajouterr-->
                <a href="<?php echo e(route('register')); ?>" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle-fill"></i>
                </a>
                <!-- Bouton Modifier -->
                <a href="<?php echo e(route('users.edit', $user->id)); ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> 
                </a>

                <!-- Formulaire de suppression -->
                <form action="<?php echo e(route('users.delete', $user->id)); ?>" method="POST" id="delete-form-<?php echo e($user->id); ?>" style="display: inline-block;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo e($user->id); ?>)">
        <i class="fas fa-trash"></i> 
    </button>
</form>

<script>
function confirmDelete(userId) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Vous ne pourrez pas annuler cette action !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Soumettre le formulaire correspondant à l'utilisateur
            document.getElementById('delete-form-' + userId).submit();
        }
    });
}
</script>

            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-4"> 
    <?php echo e($users->links()); ?>

</div>
    </div>
</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/index.blade.php ENDPATH**/ ?>