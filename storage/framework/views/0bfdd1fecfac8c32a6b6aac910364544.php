<?php use Illuminate\Support\Facades\Storage; ?>
<?php
    $proposePhotoUrl = asset('images/default.png');
    $proposeName = 'Article non listé';
    $proposeDescription = $offre->description_propose_hors_bdd ?? '';
    $proposeValue = number_format($offre->valeur_proposee, 2) . ' €'; // Pour article non listé
    $proposeLink = '#';

    if ($offre->echangePropose) {
        $proposePhotoUrl = $offre->echangePropose->getMainPhotoUrlAttribute();
        $proposeName = $offre->echangePropose->name;
        $proposeDescription = Str::limit($offre->echangePropose->description, 100);
        $proposeValue = number_format($offre->echangePropose->price, 2) . ' €';
        
        if ($offre->echangePropose->slug) {
            // CORRECTION ICI : 'articles.show' -> 'echanges.show'
            $proposeLink = route('echanges.show', $offre->echangePropose->slug);
        } else {
            // CORRECTION ICI : 'articles.show' -> 'echanges.show'
            $proposeLink = route('echanges.show', $offre->echangePropose->id);
        }
    } elseif (!empty($offre->photos_propose_hors_bdd) && is_array($offre->photos_propose_hors_bdd) && count($offre->photos_propose_hors_bdd) > 0) {
        $proposePhotoUrl = Storage::url($offre->photos_propose_hors_bdd[0]);
    }

    // --- Article Cible ---
    $ciblePhotoUrl = asset('images/default.png');
    $cibleName = 'Article non listé';
    $cibleDescription = '';
    $cibleValue = '';
    $cibleLink = '#';

    if ($offre->echangeCible) {
        $ciblePhotoUrl = $offre->echangeCible->getMainPhotoUrlAttribute();
        $cibleName = $offre->echangeCible->name;
        $cibleDescription = Str::limit($offre->echangeCible->description, 100);
        $cibleValue = number_format($offre->echangeCible->price, 2) . ' €';

        if ($offre->echangeCible->slug) {
            // CORRECTION ICI : 'articles.show' -> 'echanges.show'
            $cibleLink = route('echanges.show', $offre->echangeCible->slug);
        } else {
            // CORRECTION ICI : 'articles.show' -> 'echanges.show'
            $cibleLink = route('echanges.show', $offre->echangeCible->id);
        }
    }
?>

<div class="row align-items-stretch g-4">
    
    <div class="col-md-5">
        <div class="card h-100 border-0 shadow-sm bg-light d-flex flex-column">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title text-success mb-3"><i class="bi bi-gift-fill me-2"></i> Article Proposé (à recevoir)</h5>
                
                
                <div class="mb-3 text-center">
                    <?php if($proposeLink !== '#'): ?>
                        <a href="<?php echo e($proposeLink); ?>" class="text-decoration-none">
                            <img src="<?php echo e($proposePhotoUrl); ?>" alt="<?php echo e($proposeName); ?>" class="img-fluid rounded-3" style="max-height: 200px; width: auto; object-fit: cover;">
                        </a>
                    <?php else: ?>
                        <img src="<?php echo e($proposePhotoUrl); ?>" alt="<?php echo e($proposeName); ?>" class="img-fluid rounded-3" style="max-height: 200px; width: auto; object-fit: cover;">
                    <?php endif; ?>
                </div>

                
                <div class="mb-2">
                    <strong>Nom : </strong>
                    <?php if($proposeLink !== '#'): ?>
                        <a href="<?php echo e($proposeLink); ?>" class="text-decoration-none fw-bold text-dark"><?php echo e($proposeName); ?></a>
                    <?php else: ?>
                        <span class="fw-bold text-dark"><?php echo e($proposeName); ?></span>
                    <?php endif; ?>
                </div>
                
                
                <div class="mb-2">
                    <strong>Description : </strong> <?php echo e($proposeDescription); ?>

                </div>
                
                
                <div class="mt-auto">
                    <?php if($offre->echangePropose): ?>
                        <strong>Prix estimé :</strong> <?php echo e($proposeValue); ?>

                    <?php else: ?>
                        <strong>Valeur déclarée :</strong> <?php echo e($proposeValue); ?>

                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <div class="text-center">
            <i class="bi bi-arrow-left-right text-muted display-4"></i>
            <p class="mt-2 text-muted">Échange contre</p>
        </div>
    </div>

    
    <div class="col-md-5">
        <div class="card h-100 border-0 shadow-sm bg-light d-flex flex-column">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title text-danger mb-3"><i class="bi bi-tag-fill me-2"></i> Votre Article Cible (à donner)</h5>
                
                
                <div class="mb-3 text-center">
                    <?php if($cibleLink !== '#'): ?>
                        <a href="<?php echo e($cibleLink); ?>" class="text-decoration-none">
                            <img src="<?php echo e($ciblePhotoUrl); ?>" alt="<?php echo e($cibleName); ?>" class="img-fluid rounded-3" style="max-height: 200px; width: auto; object-fit: cover;">
                        </a>
                    <?php else: ?>
                        <img src="<?php echo e($ciblePhotoUrl); ?>" alt="<?php echo e($cibleName); ?>" class="img-fluid rounded-3" style="max-height: 200px; width: auto; object-fit: cover;">
                    <?php endif; ?>
                </div>

                
                <div class="mb-2">
                    <strong>Nom : </strong>
                    <?php if($cibleLink !== '#'): ?>
                        <a href="<?php echo e($cibleLink); ?>" class="text-decoration-none fw-bold text-dark"><?php echo e($cibleName); ?></a>
                    <?php else: ?>
                        <span class="fw-bold text-dark"><?php echo e($cibleName); ?></span>
                    <?php endif; ?>
                </div>
                
                
                <div class="mb-2">
                    <strong>Description : </strong> <?php echo e($cibleDescription); ?>

                </div>
                
                
                <div class="mt-auto">
                    <?php if($offre->echangeCible): ?>
                        <strong>Prix estimé :</strong> <?php echo e($cibleValue); ?>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\xampp\projet-l11\resources\views/offres/partials/offre_details_display.blade.php ENDPATH**/ ?>