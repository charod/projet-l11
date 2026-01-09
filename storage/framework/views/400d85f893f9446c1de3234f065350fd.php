

<?php $__env->startSection('content'); ?>
<div class="page-container">
    <?php if(session('error')): ?>
    <div class="alert-box error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <div class="form-card">
        <h1 class="form-title">
            <i class="fas fa-plus-circle"></i> Ajouter un nouvel article
        </h1>
        
        <form action="<?php echo e(route('articles.store')); ?>" method="POST" enctype="multipart/form-data" class="article-form">
            <?php echo csrf_field(); ?>
            
            <!-- Nom de l'article -->
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-tag"></i> Nom de l'article
                </label>
                <input type="text" name="name" id="name" class="form-input" required>
                <div class="input-icon">
                    <i class="fas fa-edit"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="category_id" class="form-label">
                    <i class="fas fa-list-ul"></i> Catégorie
                </label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              
            </div>

    <div id="vehicle-fields-container" style="display: none; padding-top: 15px; border-top: 1px solid #eee;">
    <h2 class="form-title small mb-4"><i class="fas fa-car-side"></i> Détails du Véhicule</h2>

    
    <div class="form-group">
        <label for="make_id" class="form-label"><i class="fas fa-star"></i> Marque</label>
        <select name="make_id" id="make_id" class="form-select">
            <option value="">-- Sélectionnez la marque --</option>
            
            <?php $__currentLoopData = $makes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $make): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($make->id); ?>" <?php echo e(old('make_id') == $make->id ? 'selected' : ''); ?>><?php echo e($make->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['make_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group">
        <label for="model_id" class="form-label"><i class="fas fa-car"></i> Modèle</label>
        <select name="model_id" id="model_id" class="form-select" disabled>
            <option value="">-- Sélectionnez le modèle --</option>
            
        </select>
        <?php $__errorArgs = ['model_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    
    <div class="form-row">
        <div class="form-group half-width">
            <label for="year" class="form-label"><i class="fas fa-calendar"></i> Année</label>
            <input type="number" name="year" id="year" class="form-input" min="1900" max="<?php echo e(date('Y') + 1); ?>" value="<?php echo e(old('year')); ?>">
            <?php $__errorArgs = ['year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-group half-width">
            <label for="km" class="form-label"><i class="fas fa-tachometer-alt"></i> Kilométrage (KM)</label>
            <input type="number" name="km" id="km" class="form-input" min="0" value="<?php echo e(old('km')); ?>">
            <?php $__errorArgs = ['km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
    
    
    <div class="form-row">
        <div class="form-group half-width">
            <label for="fuel_type" class="form-label"><i class="fas fa-gas-pump"></i> Carburant</label>
            <select name="fuel_type" id="fuel_type" class="form-select">
                <option value="">-- Carburant --</option>
                <?php
                    $fuelOptions = ['essence' => 'Essence', 'diesel' => 'Diesel', 'electrique' => 'Électrique', 'hybride' => 'Hybride'];
                ?>
                <?php $__currentLoopData = $fuelOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('fuel_type') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['fuel_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-group half-width">
            <label for="transmission" class="form-label"><i class="fas fa-cogs"></i> Transmission</label>
            <select name="transmission" id="transmission" class="form-select">
                <option value="">-- Transmission --</option>
                <?php
                    $transOptions = ['manuelle' => 'Manuelle', 'automatique' => 'Automatique'];
                ?>
                <?php $__currentLoopData = $transOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('transmission') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['transmission'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
    
    
    <div class="form-row">
        <div class="form-group half-width">
            <label for="color" class="form-label"><i class="fas fa-paint-roller"></i> Couleur</label>
            <input type="text" name="color" id="color" class="form-input" value="<?php echo e(old('color')); ?>">
            <?php $__errorArgs = ['color'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div class="form-group half-width">
            <label for="license_plate" class="form-label">
                <i class="fas fa-id-card"></i> Plaque d'Immatriculation
            </label>
            <input type="text" 
                       name="license_plate" 
                       id="license_plate" 
                       class="form-input text-uppercase" 
                       maxlength="9" 
                       placeholder="AA-123-BB"
                       value="<?php echo e(old('license_plate')); ?>"
                       oninput="formatLicensePlate(this)">
            <small class="form-hint">
                <i class="fas fa-info-circle"></i> Format automatique : AA-123-BB
            </small>
            <?php $__errorArgs = ['license_plate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                <div class="text-danger small"><?php echo e($message); ?></div> 
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    
    <div class="form-row">
        <div class="form-group full-width">
            <label for="vin" class="form-label"><i class="fas fa-fingerprint"></i> VIN (Châssis)</label>
            <input type="text" name="vin" id="vin" class="form-input" maxlength="17" value="<?php echo e(old('vin')); ?>">
            <small class="form-hint">
                <i class="fas fa-barcode"></i> Numéro d'identification du véhicule (17 caractères). Facultatif mais recommandé.
            </small>
            <?php $__errorArgs = ['vin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div> 
    
    <hr class="my-4">

    <h3 class="form-title small mb-4"><i class="fas fa-tools"></i> Détails techniques et Finition</h3>

    
    <div class="form-row">
        <div class="form-group half-width">
            <label for="number_of_doors" class="form-label"><i class="fas fa-door-open"></i> Nbre de Portes</label>
            <input type="number" name="number_of_doors" id="number_of_doors" class="form-input" min="2" max="5" value="<?php echo e(old('number_of_doors')); ?>">
            <?php $__errorArgs = ['number_of_doors'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-group half-width">
            <label for="number_of_seats" class="form-label"><i class="fas fa-users"></i> Nbre de Places</label>
            <input type="number" name="number_of_seats" id="number_of_seats" class="form-input" min="1" max="9" value="<?php echo e(old('number_of_seats')); ?>">
            <?php $__errorArgs = ['number_of_seats'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    
    <div class="form-row">
        <div class="form-group half-width">
            <label for="din_power" class="form-label"><i class="fas fa-bolt"></i> Puissance DIN (ch)</label>
            <input type="number" name="din_power" id="din_power" class="form-input" min="1" value="<?php echo e(old('din_power')); ?>">
            <?php $__errorArgs = ['din_power'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-group half-width">
            <label for="fiscal_power" class="form-label"><i class="fas fa-file-invoice"></i> Puissance Fiscale (CV)</label>
            <input type="number" name="fiscal_power" id="fiscal_power" class="form-input" min="1" value="<?php echo e(old('fiscal_power')); ?>">
            <?php $__errorArgs = ['fiscal_power'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

   
    <div class="form-row">
        
        <div class="form-group half-width">
            <label for="euro_standard" class="form-label"><i class="fas fa-leaf"></i> Norme Euro</label>
            <select name="euro_standard" id="euro_standard" class="form-select">
                <option value="">-- Norme Euro --</option>
                <?php
                    // Normes Euro de 1 à 6
                    $euroOptions = [
                        'EURO_1' => 'Euro 1',
                        'EURO_2' => 'Euro 2',
                        'EURO_3' => 'Euro 3',
                        'EURO_4' => 'Euro 4',
                        'EURO_5' => 'Euro 5',
                        'EURO_6' => 'Euro 6',
                        'EURO_7' => 'Euro 7',
                    ];
                ?>
                <?php $__currentLoopData = $euroOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('euro_standard') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['euro_standard'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        
        <div class="form-group half-width">
            <label for="finishing" class="form-label"><i class="fas fa-tag"></i> Finition / Niveau d'équipement</label>
            <input type="text" name="finishing" id="finishing" class="form-input" maxlength="100" value="<?php echo e(old('finishing')); ?>">
            <?php $__errorArgs = ['finishing'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
    
    

</div>

</div>
            <!-- Description -->
            <div class="form-group">
                <label for="description" class="form-label">
                    <i class="fas fa-align-left"></i> Description
                </label>
                <textarea name="description" id="description" class="form-textarea" required></textarea>
            </div>
            
            <!-- Prix -->
            <div class="form-group">
                <label for="price" class="form-label">
                    <i class="fas fa-euro-sign"></i> Prix
                </label>
                <div class="input-with-icon">
                    <input type="number" step="0.01" name="price" id="price" class="form-input" required>
                    <span class="currency-symbol">€</span>
                </div>
            </div>
            
            <!-- Localisation -->
            <div class="form-row">
                <!-- Code postal -->
                <div class="form-group half-width">
                    <label for="postal_code" class="form-label">
                        <i class="fas fa-mail-bulk"></i> Code postal
                    </label>
                    <input type="text" id="postal_code" class="form-input" placeholder="Entrez le code postal">
                </div>
                
                <!-- Ville -->
                <div class="form-group half-width">
                    <label for="city_name" class="form-label">
                        <i class="fas fa-city"></i> Ville
                    </label>
                    <input type="hidden" name="city_id" id="city_id">
                    <input type="text" id="city_name" class="form-input" placeholder="Sélectionnez une ville" readonly>
                    <div id="city-list" class="dropdown-list"></div>
                </div>
            </div>
            
          
            
            <!-- Téléphone -->
            <div class="form-group">
                <label for="telephone" class="form-label">
                    <i class="fas fa-phone"></i> Téléphone
                </label>
                <div class="input-with-icon">
                    <input type="text" class="form-input" id="telephone" name="telephone" value="<?php echo e(old('telephone', $article->telephone ?? '')); ?>">
                    <i class="fas fa-mobile-alt input-prefix"></i>
                </div>
            </div>
            
            <!-- Email (lecture seule) -->
            <?php if(auth()->guard()->check()): ?>
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <div class="input-with-icon">
                    <input type="text" class="form-input readonly" value="<?php echo e(auth()->user()->email); ?>" readonly>
                    <i class="fas fa-lock input-prefix"></i>
                </div>
                <small class="form-hint">Votre email sera associé à cet article</small>
            </div>
            <?php endif; ?>
  <div id="shipping-fields-container"> 
                
                
                <div class="mb-3">
                    <label for="package_size_profile" class="form-label">Taille estimée du colis</label>
                    <select name="package_size_profile" id="package_size_profile" class="form-control" required>
                        <option value="">-- Sélectionner une taille --</option>
                        <?php $__currentLoopData = config('shipping.package_profiles'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e(($article->package_size_profile ?? old('package_size_profile')) == $key ? 'selected' : ''); ?>>
                                <?php echo e($profile['label']); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <div class="form-text text-muted">
                        Choisissez la taille de colis qui correspond le mieux à votre article.
                    </div>
                    <?php $__errorArgs = ['package_size_profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                
                <div class="mb-3">
                    <label for="type_remise" class="form-label">Type de remise</label>
                    <select name="type_remise" id="type_remise" class="form-control <?php $__errorArgs = ['type_remise'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__currentLoopData = $remiseOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option 
                                value="<?php echo e($key); ?>"
                                <?php echo e((old('type_remise', $article->type_remise ?? null) == $key) ? 'selected' : ''); ?>

                            >
                                <?php echo e($label); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['type_remise'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
            </div>

<div class="mb-3">
    <label for="state" class="form-label">État de l'article</label>
    <select name="state" id="state" class="form-control <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <option value="">Sélectionnez l'état</option> 
        
        <?php $__currentLoopData = $stateOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option 
                value="<?php echo e($key); ?>"
                <?php echo e((old('state', $article->state ?? null) == $key) ? 'selected' : ''); ?>

            >
                <?php echo e($label); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="invalid-feedback"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
    <div class="form-text text-muted">
        Choisissez la taille de colis qui correspond le mieux à votre article. Assurez-vous que l'article rentrera dans ces dimensions maximales pour éviter les surcoûts.
    </div>
    <?php $__errorArgs = ['package_size_profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="text-danger"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
            <!-- Photos -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-camera"></i> Photos (max 3)
                </label>
                
                <div class="upload-options">
                    <!-- Upload depuis galerie -->
                    <label class="upload-btn gallery-btn">
                        <i class="fas fa-images"></i> Galerie
                        <input type="file" name="photos[]" accept="image/*" class="upload-input" multiple onchange="previewPhotos(event)">
                    </label>
                    
                    <!-- Utilisation de la caméra -->
                    <label class="upload-btn camera-btn">
                        <i class="fas fa-camera-retro"></i> Caméra
                        <input type="file" name="photos[]" accept="image/*" capture="environment" class="upload-input" onchange="previewPhotos(event)">
                    </label>
                </div>
                
                <small class="form-hint">Vous pouvez sélectionner jusqu'à 3 photos</small>
                
                <!-- Prévisualisation des photos -->
                <div id="photo-preview" class="photo-preview"></div>
            </div>
            
            <!-- Bouton de soumission -->
            <div class="form-submit">
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Créer l'article
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Font Awesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Scripts -->
<script>
    // ---------------------------------------------------------------------------------
    // FONCTION DE FORMATAGE DE PLAQUE D'IMMATRICULATION (Déportée en haut pour l'appel oninput)
    // ---------------------------------------------------------------------------------
    function formatLicensePlate(input) {
        // 1. On enlève tout sauf lettres et chiffres
        let value = input.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
        
        // 2. On limite à 7 caractères SIV (sans les tirets)
        if (value.length > 7) value = value.substr(0, 7);

        // 3. On applique le format automatique selon la longueur (AA-123-BB)
        let formatted = '';
        if (value.length <= 2) {
            formatted = value;
        } else if (value.length <= 5) {
            formatted = value.slice(0, 2) + '-' + value.slice(2);
        } else {
            formatted = value.slice(0, 2) + '-' + 
                        value.slice(2, 5) + '-' + 
                        value.slice(5);
        }

        // 4. On met à jour l'input
        input.value = formatted;
    }
    
    // Fonction de debounce pour limiter les appels API (utile pour le CP)
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    // Animation de la liste déroulante (utile pour la ville)
    function animateDropdown(element) {
        element.style.opacity = '0';
        element.style.transform = 'translateY(-10px)';
        element.style.display = 'block';
        
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, 10);
    }

    // Prévisualisation des photos
    function previewPhotos(event) {
        const preview = document.getElementById('photo-preview');
        preview.innerHTML = "";
        
        const files = Array.from(event.target.files).slice(0, 3); // Limite à 3 photos
        
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const photoContainer = document.createElement("div");
                photoContainer.className = "photo-container";
                photoContainer.innerHTML = `
                    <img src="${e.target.result}" class="photo-thumbnail">
                    <button type="button" onclick="removePhoto(${index})" class="remove-photo-btn">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                preview.appendChild(photoContainer);
                
                // Animation d'apparition
                setTimeout(() => {
                    photoContainer.style.opacity = '1';
                    photoContainer.style.transform = 'scale(1)';
                }, 50);
            };
            reader.readAsDataURL(file);
        });
    }

    // Suppression d'une photo
    function removePhoto(index) {
        const photoContainers = document.querySelectorAll('.photo-container');
        if (photoContainers[index]) {
            photoContainers[index].style.transform = 'scale(0)';
            photoContainers[index].style.opacity = '0';
            setTimeout(() => {
                photoContainers[index].remove();
            }, 300);
        }
    }


    // ---------------------------------------------------------------------------------
    // LOGIQUE PRINCIPALE DU DOMContentLoaded (TOUT LE CODE DOIT ÊTRE ICI)
    // ---------------------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', function() {
        // --- Constantes pour la Catégorie / Véhicule ---
        const categorySelect = document.getElementById('category_id');
        const vehicleFieldsContainer = document.getElementById('vehicle-fields-container');
        const makeSelect = document.getElementById('make_id');
        const modelSelect = document.getElementById('model_id');
        
        // AJOUT DE L'ID POUR LES CHAMPS DE LIVRAISON/TAILLE
        const shippingFieldsContainer = document.getElementById('shipping-fields-container');
        
        const packageSizeSelect = document.getElementById('package_size_profile');
        const typeRemiseSelect = document.getElementById('type_remise');
        
        // 🚨 ID DE LA CATÉGORIE AUTO
        const CATEGORY_ID_AUTO = 11; 
        
        // 🚨 Les marques et modèles doivent être passés via PHP/Blade
        const allMakes = <?php echo json_encode($makes, 15, 512) ?>; 
        const oldModelId = '<?php echo e(old('model_id')); ?>'; 

        /**
         * Affiche/masque les conteneurs de champs spécifiques.
         * Et gère les attributs 'required'
         */
        function toggleCategoryFields() {
            const selectedCategoryId = parseInt(categorySelect.value);
            const isAuto = selectedCategoryId === CATEGORY_ID_AUTO;

            // 1. Masquer/Afficher les champs Véhicule
            vehicleFieldsContainer.style.display = isAuto ? 'block' : 'none';
            
            // 2. Masquer/Afficher les champs Livraison/Colis (INVERSION)
            if (shippingFieldsContainer) {
                shippingFieldsContainer.style.display = isAuto ? 'none' : 'block';

                // 3. Gérer les attributs 'required' (pour la soumission du formulaire)
                packageSizeSelect.required = !isAuto;
                typeRemiseSelect.required = !isAuto;
            }
        }

        /**
         * Charge la liste des modèles pour la marque sélectionnée. (Inchangé)
         */
        function loadModels() {
            const selectedMakeId = parseInt(makeSelect.value);
            
            modelSelect.innerHTML = '<option value="">-- Sélectionnez le modèle --</option>';
            modelSelect.disabled = true;

            if (selectedMakeId) {
                const selectedMake = allMakes.find(make => make.id === selectedMakeId);
                
                if (selectedMake && selectedMake.models) {
                    selectedMake.models.forEach(model => {
                        const option = document.createElement('option');
                        option.value = model.id;
                        option.textContent = model.name;
                        
                        if (oldModelId && model.id == oldModelId) {
                            option.selected = true;
                        }

                        modelSelect.appendChild(option);
                    });
                    modelSelect.disabled = false;
                }
            }
        }
        
        // --- Écouteurs d'événements Catégorie/Véhicule ---
        categorySelect.addEventListener('change', toggleCategoryFields);
        makeSelect.addEventListener('change', loadModels);
        
        // --- Initialisation Catégorie/Véhicule ---
        toggleCategoryFields(); 
        if (makeSelect.value) {
            loadModels();
        }

        // ---------------------------------------------------------------------------------
        // --- LOGIQUE DE RECHERCHE DE VILLES PAR CODE POSTAL ---
        // ---------------------------------------------------------------------------------
        const postalCodeInput = document.getElementById('postal_code');
        const cityListContainer = document.getElementById('city-list');
        const cityNameInput = document.getElementById('city_name');
        const cityIdInput = document.getElementById('city_id');

        postalCodeInput.addEventListener('input', debounce(function() {
            const postalCode = this.value.trim();

            if (postalCode.length < 2) {
                cityListContainer.innerHTML = '';
                cityListContainer.style.display = 'none';
                return;
            }

            fetch(`/api/cities?postal_code=${postalCode}`)
                .then(response => response.json())
                .then(cities => {
                    cityListContainer.innerHTML = '';

                    if (cities.length === 0) {
                        const item = document.createElement('div');
                        item.className = 'dropdown-item empty';
                        item.textContent = 'Aucune ville trouvée';
                        cityListContainer.appendChild(item);
                    } else {
                        cities.forEach(city => {
                            const item = document.createElement('div');
                            item.className = 'dropdown-item';
                            item.innerHTML = `
                                <div class="city-name">${city.name}</div>
                                <div class="postal-code">${city.postal_code}</div>
                            `;
                            item.dataset.cityId = city.id;
                            item.dataset.cityName = `${city.name} (${city.postal_code})`;

                            item.addEventListener('click', function() {
                                cityNameInput.value = this.dataset.cityName;
                                cityIdInput.value = this.dataset.cityId;
                                cityListContainer.style.display = 'none';
                            });

                            cityListContainer.appendChild(item);
                        });
                    }
                    
                    if (cities.length > 0) {
                        cityListContainer.style.display = 'block';
                        animateDropdown(cityListContainer);
                    }
                });
        }, 300));

        // ---------------------------------------------------------------------------------
        // --- LOGIQUE DE FORMATAGE DU TÉLÉPHONE ---
        // ---------------------------------------------------------------------------------
        const phoneInput = document.getElementById('telephone');
        phoneInput.addEventListener('input', function(e) {
            let numbers = e.target.value.replace(/\D/g, '');
            // Limite à 10 chiffres (pour la France)
            numbers = numbers.substring(0, 10);
            
            let formatted = '';
            if (numbers.length > 0) formatted = numbers.substring(0, 2);
            if (numbers.length > 2) formatted += ' ' + numbers.substring(2, 4);
            if (numbers.length > 4) formatted += ' ' + numbers.substring(4, 6);
            if (numbers.length > 6) formatted += ' ' + numbers.substring(6, 8);
            if (numbers.length > 8) formatted += ' ' + numbers.substring(8, 10);
            
            e.target.value = formatted;
        });
    });
</script>

<style>
/* Base Styles */
.page-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.form-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    padding: 30px;
    margin-top: 20px;
    transition: all 0.3s ease;
}

.form-card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.form-title {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* Form Elements */
.form-group {
    margin-bottom: 25px;
    position: relative;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    color: #34495e;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-input, .form-textarea, .form-select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: all 0.3s ease;
    background-color: #f9f9f9;
}

.form-input:focus, .form-textarea:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    outline: none;
    background-color: white;
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
}

.form-select {
    appearance: none;
    padding-right: 40px;
}

.select-arrow {
    position: absolute;
    right: 15px;
    top: 38px;
    color: #7f8c8d;
    pointer-events: none;
}

/* Input with icons */
.input-with-icon {
    position: relative;
}

.input-icon {
    position: absolute;
    right: 15px;
    top: 38px;
    color: #7f8c8d;
}

.input-prefix {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7f8c8d;
}

.currency-symbol {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7f8c8d;
}

.form-input.readonly {
    background-color: #ecf0f1;
    cursor: not-allowed;
}

/* Form Layout */
.form-row {
    display: flex;
    gap: 20px;
}

.half-width {
    flex: 1;
}

/* Upload Options */
.upload-options {
    display: flex;
    gap: 15px;
    margin-bottom: 10px;
}

.upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
}

.gallery-btn {
    background-color: #e3f2fd;
    color: #1976d2;
    border: 1px dashed #1976d2;
}

.camera-btn {
    background-color: #e8f5e9;
    color: #388e3c;
    border: 1px dashed #388e3c;
}

.upload-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.upload-input {
    display: none;
}

/* Photo Preview */
.photo-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 15px;
}

.photo-container {
    width: calc(33.333% - 10px);
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    opacity: 0;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.photo-thumbnail {
    width: 100%;
    height: 120px;
    object-fit: cover;
    display: block;
}

.remove-photo-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    width: 25px;
    height: 25px;
    background: rgba(231, 76, 60, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.photo-container:hover .remove-photo-btn {
    opacity: 1;
}

/* Dropdown List */
.dropdown-list {
    position: absolute;
    width: 100%;
    max-height: 200px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ddd;
    border-radius: 0 0 6px 6px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    z-index: 10;
    display: none;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.dropdown-item {
    padding: 10px 15px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f5f5f5;
}

.dropdown-item.empty {
    color: #7f8c8d;
    cursor: default;
}

.city-name {
    font-weight: 500;
}

.postal-code {
    font-size: 12px;
    color: #7f8c8d;
}

/* Submit Button */
.form-submit {
    margin-top: 30px;
    text-align: center;
}

.submit-btn {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 14px rgba(0, 0, 0, 0.15);
    background: linear-gradient(135deg, #2980b9, #1a252f);
}

/* Alert Box */
.alert-box {
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.5s ease forwards;
}

.error {
    background-color: #fdecea;
    color: #d32f2f;
    border-left: 4px solid #d32f2f;
}

.form-hint {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    color: #7f8c8d;
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .half-width {
        width: 100%;
    }
    
    .photo-container {
        width: calc(50% - 8px);
    }
}

@media (max-width: 480px) {
    .photo-container {
        width: 100%;
    }
    
    .upload-options {
        flex-direction: column;
        gap: 10px;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/create.blade.php ENDPATH**/ ?>