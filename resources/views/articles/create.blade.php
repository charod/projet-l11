@extends('layouts.app2')

@section('content')
<div class="page-container">
    @if(session('error'))
    <div class="alert-box error">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="form-card">
        <h1 class="form-title">
            <i class="fas fa-plus-circle"></i> Créer un nouvel article
        </h1>
        
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="article-form">
            @csrf
            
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
            
            <!-- Catégorie -->
            <div class="form-group">
                <label for="category_id" class="form-label">
                    <i class="fas fa-list-ul"></i> Catégorie
                </label>
                <select name="category_id" id="category_id" class="form-select" required>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="select-arrow">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
            
            <!-- Téléphone -->
            <div class="form-group">
                <label for="telephone" class="form-label">
                    <i class="fas fa-phone"></i> Téléphone
                </label>
                <div class="input-with-icon">
                    <input type="text" class="form-input" id="telephone" name="telephone" value="{{ old('telephone', $article->telephone ?? '') }}">
                    <i class="fas fa-mobile-alt input-prefix"></i>
                </div>
            </div>
            
            <!-- Email (lecture seule) -->
            @auth
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <div class="input-with-icon">
                    <input type="text" class="form-input readonly" value="{{ auth()->user()->email }}" readonly>
                    <i class="fas fa-lock input-prefix"></i>
                </div>
                <small class="form-hint">Votre email sera associé à cet article</small>
            </div>
            @endauth
            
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
document.addEventListener('DOMContentLoaded', function() {
    // Recherche de villes par code postal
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

    // Formatage du téléphone
 // Formatage du téléphone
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

    // Animation de la liste déroulante
    function animateDropdown(element) {
        element.style.opacity = '0';
        element.style.transform = 'translateY(-10px)';
        element.style.display = 'block';
        
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, 10);
    }

    // Fonction de debounce pour limiter les appels API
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
});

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
    // Implémentez la logique de suppression si nécessaire
    const photoContainers = document.querySelectorAll('.photo-container');
    if (photoContainers[index]) {
        photoContainers[index].style.transform = 'scale(0)';
        photoContainers[index].style.opacity = '0';
        setTimeout(() => {
            photoContainers[index].remove();
        }, 300);
    }
}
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
@endsection