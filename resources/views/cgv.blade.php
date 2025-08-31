@extends('layouts.app')

@section('content')
<div class="cgv-container">
    <div class="cgv-header">
        <h1>Conditions Générales de Vente (CGV) <span class="brand">OkazDuCoin</span></h1>
        <div class="last-update">
            <i class="bi bi-calendar-check"></i> Dernière mise à jour : 28 juin 2025
        </div>
    </div>

    <div class="cgv-content">
        <div class="cgv-section" data-section="1">
            <h3><span class="section-number">1</span> Objet</h3>
            <div class="section-content">
                <p>Les présentes conditions générales régissent l'utilisation de la plateforme OkazDuCoin, accessible via l'adresse <a href="https://www.okazducoin.com" target="_blank">https://www.okazducoin.com</a>, qui permet aux utilisateurs de publier, vendre, acheter ou échanger des biens entre particuliers.</p>
            </div>
        </div>

        <div class="cgv-section" data-section="2">
            <h3><span class="section-number">2</span> Utilisateurs</h3>
            <div class="section-content">
                <p>OkazDuCoin est destiné à un usage par des personnes majeures capables juridiquement. Chaque utilisateur est responsable des informations qu'il publie et des transactions qu'il effectue.</p>
            </div>
        </div>

        <div class="cgv-section" data-section="3">
            <h3><span class="section-number">3</span> Fonctionnement du service</h3>
            <div class="section-content">
                <ul class="feature-list">
                    <li><i class="bi bi-check-circle"></i> Les annonces sont publiées librement par les utilisateurs</li>
                    <li><i class="bi bi-check-circle"></i> Les acheteurs peuvent acheter directement ou faire une offre</li>
                    <li><i class="bi bi-check-circle"></i> Le paiement est géré de manière sécurisée via notre partenaire Stripe</li>
                    <li><i class="bi bi-check-circle"></i> Une fois le paiement validé, le vendeur est informé pour expédier l'article</li>
                </ul>
            </div>
        </div>
<div>

    <h3>4. Frais de service</h3>
    <p>Des frais de service peuvent être appliqués à l’acheteur lors d’un achat. Ces frais sont calculés en fonction du montant de la transaction (voir détail sur la page de paiement).</p>

    <h3>5. Livraison</h3>
    <p>Plusieurs méthodes de livraison sont proposées. Les délais sont estimatifs. OkazDuCoin n’est pas responsable en cas de perte, retard ou détérioration du colis, sauf en cas d’assurance incluse.</p>

    <h3>6. Annulation & Remboursement</h3>
    <p>Les transactions sont définitives une fois confirmées. En cas de litige, l’acheteur et le vendeur s’engagent à trouver un accord via la messagerie intégrée. Un recours peut être fait au support d'OkazDuCoin si nécessaire.</p>

    <h3>7. Responsabilités</h3>
    <p>OkazDuCoin agit comme intermédiaire. La responsabilité concernant le contenu des annonces, la qualité des biens, et la conformité des transactions repose exclusivement sur les utilisateurs.</p>

    <h3>8. Données personnelles</h3>
    <p>Les données collectées sont traitées conformément à notre politique de confidentialité. Chaque utilisateur peut accéder, rectifier ou supprimer ses données via son compte.</p>

    <h3>9. Modifications</h3>
    <p>Les CGV peuvent être mises à jour à tout moment. L’utilisateur sera informé lors de sa prochaine connexion. L’acceptation des CGV est obligatoire pour continuer à utiliser la plateforme.</p>

  

</div>
        <div class="cgv-contact">
            <h3><span class="section-number">10</span> Contact</h3>
            <div class="contact-card">
                <i class="bi bi-envelope"></i>
                <p>Pour toute question : <a href="mailto:support@okazducoin.com" class="contact-link">support@okazducoin.com</a></p>
            </div>
        </div>
    </div>

    <div class="cgv-footer">
      
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Style général */
    .cgv-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .cgv-header {
        text-align: center;
        margin-bottom: 3rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
    }

    .cgv-header h1 {
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .brand {
        color: #4e73df;
    }

    .last-update {
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Sections */
    .cgv-section {
        margin-bottom: 2.5rem;
        transition: all 0.3s ease;
    }

    .cgv-section h3 {
        display: flex;
        align-items: center;
        color: #2c3e50;
        cursor: pointer;
        padding: 0.75rem 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .cgv-section h3:hover {
        background-color: #e9ecef;
    }

    .section-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background-color: #4e73df;
        color: white;
        border-radius: 50%;
        margin-right: 1rem;
        font-size: 0.9rem;
    }

    .section-content {
        padding: 1.5rem;
        line-height: 1.7;
        color: #495057;
    }

    /* Listes */
    .feature-list {
        list-style: none;
        padding-left: 0;
    }

    .feature-list li {
        padding: 0.5rem 0;
        display: flex;
        align-items: flex-start;
    }

    .feature-list .bi {
        color: #28a745;
        margin-right: 0.75rem;
        font-size: 1.1rem;
        margin-top: 0.2rem;
    }

    /* Contact */
    .cgv-contact {
        margin-top: 3rem;
    }

    .contact-card {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        background-color: #f8f9fa;
        border-radius: 8px;
        margin-top: 1rem;
    }

    .contact-card .bi {
        font-size: 1.5rem;
        color: #4e73df;
        margin-right: 1rem;
    }

    .contact-link {
        color: #4e73df;
        font-weight: 500;
    }

    /* Footer */
    .cgv-footer {
        text-align: center;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #eee;
    }

    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .cgv-section {
        animation: fadeIn 0.5s ease forwards;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cgv-container {
            padding: 1.5rem;
        }
        
        .cgv-section h3 {
            font-size: 1.1rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation des sections
    const sections = document.querySelectorAll('.cgv-section');
    sections.forEach((section, index) => {
        section.style.animationDelay = `${index * 0.1}s`;
    });

    // Bouton d'acceptation
    const acceptBtn = document.getElementById('accept-cgv');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            localStorage.setItem('cgvAccepted', 'true');
            window.location.href = "{{ url()->previous() }}";
        });
    }

    // Système d'ancre pour les sections
    const urlParams = new URLSearchParams(window.location.search);
    const sectionParam = urlParams.get('section');
    if (sectionParam) {
        const targetSection = document.querySelector(`[data-section="${sectionParam}"]`);
        if (targetSection) {
            setTimeout(() => {
                targetSection.scrollIntoView({ behavior: 'smooth' });
                targetSection.querySelector('.section-content').style.display = 'block';
            }, 500);
        }
    }

    // Accordéon pour les sections (optionnel)
    sections.forEach(section => {
        const heading = section.querySelector('h3');
        const content = section.querySelector('.section-content');
        
        heading.addEventListener('click', () => {
            const isOpen = content.style.display === 'block';
            content.style.display = isOpen ? 'none' : 'block';
            section.classList.toggle('active', !isOpen);
        });
        
        // Ouvrir par défaut
        content.style.display = 'block';
    });
});
</script>
@endsection