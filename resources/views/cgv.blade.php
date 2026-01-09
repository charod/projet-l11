@extends('layouts.app2')

@section('content')
<div class="cgv-container container my-5"> {{-- Ajout de `container` et marges Bootstrap --}}
    <div class="cgv-header text-center mb-5 pb-3 border-bottom">
        <h1 class="display-4 fw-bold text-dark">Conditions Générales de Vente <span class="brand text-primary">OkazDuCoin</span></h1> {{-- Classes Bootstrap pour la typographie --}}
        <p class="lead text-muted mt-3">
            <i class="bi bi-calendar-check-fill me-2"></i> Dernière mise à jour : 28 juin 2025 {{-- Icône améliorée --}}
        </p>
    </div>

    <div class="row">
        {{-- Table des Matières (Sidebar) --}}
        <div class="col-lg-3 d-none d-lg-block"> {{-- Cache sur mobile, visible sur grand écran --}}
            <div class="sticky-top" style="top: 2rem;"> {{-- Rendre la sidebar fixe --}}
                <h4 class="mb-3 text-secondary">Sommaire</h4>
                <nav id="cgv-sidebar" class="nav flex-column">
                    {{-- Les liens seront générés par JS ou ajoutés manuellement --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-1">1. Objet</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-2">2. Utilisateurs et Compte</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-3">3. Fonctionnement de la plateforme</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-4">4. Frais de Service et Paiement</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-5">5. Livraison</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-6">6. Annulation, Retours et Remboursements</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-7">7. Responsabilités et Garanties</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-8">8. Données Personnelles</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-9">9. Modifications des CGV</a> {{-- Titre mis à jour --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-10">10. Contact et Litiges</a> {{-- Titre mis à jour --}}
                </nav>
            </div>
        </div>

        {{-- Contenu principal des CGV --}}
        <div class="col-lg-9">
            <div class="cgv-content">
                <div class="cgv-section card shadow-sm mb-4" id="section-1"> {{-- Ajout de `card` pour l'esthétique et `id` pour les ancres --}}
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1"> {{-- Utilisation de l'accordéon Bootstrap --}}
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">1</span>
                        <h3 class="mb-0 text-dark fw-bold">Objet</h3>
                    </div>
                    <div id="collapse1" class="collapse show card-body"> {{-- 'show' pour que le premier soit ouvert par défaut --}}
                        <p>Les présentes Conditions Générales de Vente (CGV) régissent l'utilisation de la plateforme OkazDuCoin, accessible via l'adresse <a href="https://www.okazducoin.com" target="_blank" class="text-primary fw-semibold">https://www.okazducoin.com</a>. Cette plateforme innovante permet aux utilisateurs, agissant en tant que particuliers, de publier des annonces, de vendre, d'acheter ou d'échanger des biens d'occasion en toute simplicité et sécurité.</p>
                        <p class="small text-muted fst-italic">En accédant à la plateforme OkazDuCoin, vous reconnaissez avoir lu, compris et accepté sans réserve l'intégralité des présentes CGV.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-2">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">2</span>
                        <h3 class="mb-0 text-dark fw-bold">Utilisateurs et Compte</h3>
                    </div>
                    <div id="collapse2" class="collapse card-body">
                        <p>L'accès et l'utilisation de la plateforme OkazDuCoin sont réservés aux personnes physiques majeures, capables juridiquement. L'utilisateur est seul responsable de la création, de la gestion et de la sécurité de son compte, ainsi que de l'exactitude des informations qu'il y dépose.</p>
                        <p>Chaque utilisateur s'engage à :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-person-check-fill text-success me-2"></i> Fournir des informations exactes et à jour.</li>
                            <li><i class="bi bi-shield-lock-fill text-success me-2"></i> Maintenir la confidentialité de ses identifiants de connexion.</li>
                            <li><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Ne pas céder, louer ou transférer son compte à un tiers.</li>
                        </ul>
                        <p class="small text-muted fst-italic">Toute utilisation non autorisée du compte sera de la responsabilité de l'utilisateur.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-3">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">3</span>
                        <h3 class="mb-0 text-dark fw-bold">Fonctionnement de la plateforme</h3>
                    </div>
                    <div id="collapse3" class="collapse card-body">
                        <p>OkazDuCoin est une plateforme de mise en relation entre particuliers. Voici les principales fonctionnalités et étapes d'une transaction :</p>
                        <ul class="list-unstyled feature-list">
                            <li><i class="bi bi-file-earmark-plus-fill text-primary me-2"></i> **Publication d'annonces :** Les vendeurs peuvent publier des annonces détaillées avec photos, prix et description.</li>
                            <li><i class="bi bi-cart-fill text-success me-2"></i> **Achat et Offres :** Les acheteurs peuvent acheter directement un article au prix affiché ou faire une proposition de prix via le système d'offres.</li>
                            <li><i class="bi bi-credit-card-fill text-info me-2"></i> **Paiement sécurisé :** Tous les paiements sont gérés de manière sécurisée par notre partenaire de paiement Stripe, assurant la protection des transactions.</li>
                            <li><i class="bi bi-box-seam-fill text-warning me-2"></i> **Expédition :** Une fois le paiement validé, le vendeur est informé et dispose d'un délai défini pour expédier l'article à l'acheteur.</li>
                            <li><i class="bi bi-chat-dots-fill text-secondary me-2"></i> **Communication :** Un système de messagerie interne permet aux acheteurs et vendeurs de communiquer facilement.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-4">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">4</span>
                        <h3 class="mb-0 text-dark fw-bold">Frais de service et paiement</h3>
                    </div>
                    <div id="collapse4" class="collapse card-body">
                        <p>OkazDuCoin applique des frais de service à l'acheteur lors de chaque transaction. Ces frais sont calculés en fonction du montant total de l'achat et sont clairement affichés sur la page de paiement avant validation. Ces frais permettent la maintenance et l'amélioration continue de la plateforme, ainsi que la sécurisation des transactions.</p>
                        <p>Le paiement est effectué par carte bancaire via Stripe. Les fonds sont sécurisés par Stripe jusqu'à la confirmation de la bonne réception de l'article par l'acheteur.</p>
                        <p class="small text-muted fst-italic">Le détail des frais applicables est toujours visible lors de la finalisation de la commande.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-5">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">5</span>
                        <h3 class="mb-0 text-dark fw-bold">Livraison</h3>
                    </div>
                    <div id="collapse5" class="collapse card-body">
                        <p>Plusieurs méthodes de livraison sont proposées, avec des délais qui sont fournis à titre indicatif par les transporteurs partenaires. Les frais de livraison sont calculés en fonction des dimensions, du poids de l'article et de la méthode choisie (standard, express), ainsi que de la destination. Ces informations sont fournies par le vendeur lors de la publication de l'annonce.</p>
                        <p class="text-danger fw-semibold"><i class="bi bi-exclamation-circle-fill me-2"></i> OkazDuCoin décline toute responsabilité en cas de perte, retard, avarie ou détérioration du colis lors du transport, sauf si une assurance spécifique a été souscrite par l'acheteur et que les conditions d'indemnisation du transporteur sont remplies. Il est de la responsabilité de l'acheteur de vérifier l'état du colis à réception.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-6">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">6</span>
                        <h3 class="mb-0 text-dark fw-bold">Annulation, Retours et Remboursements</h3>
                    </div>
                    <div id="collapse6" class="collapse card-body">
                        <p>Étant une plateforme de vente entre particuliers, les transactions sont généralement considérées comme définitives une fois que le paiement est confirmé et l'article expédié. Le droit de rétractation de 14 jours applicable aux ventes à distance ne s'applique pas aux ventes entre particuliers.</p>
                        <p>En cas de litige (article non conforme à la description, article non reçu), l'acheteur et le vendeur s'engagent à privilégier la résolution amiable via la messagerie intégrée. Si aucun accord n'est trouvé, un recours peut être fait auprès du support client d'OkazDuCoin, qui interviendra comme médiateur pour tenter de résoudre la situation. Les conditions de remboursement seront alors étudiées au cas par cas.</p>
                        <p class="small text-muted fst-italic">Tout retour d'article doit être préalablement approuvé par le vendeur et se faire selon les modalités convenues entre les parties.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-7">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">7</span>
                        <h3 class="mb-0 text-dark fw-bold">Responsabilités et Garanties</h3>
                    </div>
                    <div id="collapse7" class="collapse card-body">
                        <p>OkazDuCoin agit en tant que simple intermédiaire technique de mise en relation. À ce titre, la plateforme n'est pas partie aux contrats de vente ou d'échange conclus entre les utilisateurs.</p>
                        <p>La responsabilité concernant :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-patch-check-fill text-success me-2"></i> Le contenu et l'exactitude des annonces.</li>
                            <li><i class="bi bi-box-fill text-success me-2"></i> La qualité, la conformité et la livraison des biens.</li>
                            <li><i class="bi bi-truck-flatbed text-success me-2"></i> Le respect des obligations de vente ou d'achat.</li>
                        </ul>
                        <p>repose exclusivement sur les utilisateurs (vendeur et acheteur) impliqués dans la transaction. OkazDuCoin ne saurait être tenue pour responsable des dommages résultant de l'utilisation de la plateforme ou de transactions effectuées entre utilisateurs.</p>
                        <p class="small text-muted fst-italic">Les utilisateurs sont invités à faire preuve de prudence et de bon sens lors de leurs interactions.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-8">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">8</span>
                        <h3 class="mb-0 text-dark fw-bold">Données Personnelles</h3>
                    </div>
                    <div id="collapse8" class="collapse card-body">
                        <p>OkazDuCoin s'engage à protéger la vie privée de ses utilisateurs. Les données personnelles collectées lors de l'inscription et de l'utilisation de la plateforme sont traitées dans le respect des réglementations en vigueur, notamment le Règlement Général sur la Protection des Données (RGPD).</p>
                        <p>Chaque utilisateur dispose d'un droit d'accès, de rectification, de suppression et d'opposition concernant ses données. Pour plus de détails sur la collecte, l'utilisation et la protection de vos données, veuillez consulter notre <a href="{{ route('pvp') }}" class="text-primary fw-semibold">Politique de Confidentialité</a>.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-9">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">9</span>
                        <h3 class="mb-0 text-dark fw-bold">Modifications des CGV</h3>
                    </div>
                    <div id="collapse9" class="collapse card-body">
                        <p>Les présentes Conditions Générales de Vente sont susceptibles d'être mises à jour et modifiées à tout moment par OkazDuCoin, afin de s'adapter aux évolutions de la plateforme, des services proposés ou de la législation en vigueur.</p>
                        <p class="text-warning fw-semibold"><i class="bi bi-info-circle-fill me-2"></i> En cas de modification substantielle, l'utilisateur sera informé lors de sa prochaine connexion et l'acceptation des nouvelles CGV sera obligatoire pour continuer à utiliser la plateforme. La date de la dernière mise à jour sera clairement indiquée en haut du document.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-10">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">10</span>
                        <h3 class="mb-0 text-dark fw-bold">Contact et Litiges</h3>
                    </div>
                    <div id="collapse10" class="collapse card-body">
                        <p>Pour toute question relative aux présentes CGV, pour signaler un abus ou pour toute assistance, vous pouvez contacter le support d'OkazDuCoin :</p>
                        <div class="contact-card border p-3 rounded d-flex align-items-center bg-white">
                            <i class="bi bi-envelope-fill text-primary fs-4 me-3"></i>
                            <p class="mb-0">Email : <a href="mailto:support@okazducoin.com" class="contact-link text-primary fw-semibold">support@okazducoin.com</a></p>
                        </div>
                        <p class="mt-3">En cas de litige non résolu à l'amiable avec notre support, les utilisateurs peuvent se référer aux instances de médiation de la consommation, conformément à la législation en vigueur.</p>
                    </div>
                </div>

            </div> {{-- Fin cgv-content --}}
        </div> {{-- Fin col-lg-9 --}}
    </div> {{-- Fin row --}}

    <div class="cgv-footer text-center mt-5 pt-4 border-top">
        <p class="mb-0 text-muted small">&copy; {{ date('Y') }} OkazDuCoin. Tous droits réservés.</p> {{-- Ajout du copyright --}}
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Variables CSS pour faciliter la gestion des couleurs et tailles */
    :root {
        --primary-color: #4e73df; /* OkazDuCoin brand color */
        --secondary-color: #6c757d;
        --dark-color: #2c3e50;
        --light-bg: #f8f9fa;
        --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
        --border-color: #e0e0e0;
    }

    /* Général */
    .cgv-container {
        font-family: 'Inter', sans-serif; /* Utilisation d'une police plus moderne (ex: Google Fonts Inter) */
        line-height: 1.8;
        color: var(--dark-color);
    }

    /* Header */
    .cgv-header {
        margin-bottom: 3.5rem !important;
    }
    .cgv-header h1 {
        color: var(--dark-color);
    }
    .cgv-header .lead {
        font-size: 1.15rem;
        color: var(--secondary-color);
    }

    /* Sections */
    .cgv-section .card-header {
        border-bottom: none; /* Supprime la bordure par défaut du header de card */
        background-color: var(--light-bg) !important;
        padding: 1.25rem 1.5rem; /* Ajuster le padding */
        border-radius: 8px 8px 0 0; /* Coins arrondis pour le haut */
    }
    .cgv-section .card-body {
        padding: 1.5rem 1.5rem 1rem 1.5rem;
        border-top: 1px solid var(--border-color); /* Ajout d'une fine bordure pour séparer du header */
    }
    .cgv-section h3 {
        font-size: 1.4rem; /* Taille de titre légèrement plus grande */
    }
    .section-number {
        width: 32px;
        height: 32px;
        font-size: 1rem;
        font-weight: 600;
        background-color: var(--primary-color) !important; /* Utilisation de la variable */
    }

    /* Table des matières */
    #cgv-sidebar .nav-link {
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
        padding-left: 1rem;
    }
    #cgv-sidebar .nav-link:hover {
        color: var(--primary-color) !important;
        border-left-color: var(--primary-color);
        background-color: rgba(78, 115, 223, 0.05); /* Lighter primary color */
    }
    /* Style pour le lien actif */
    #cgv-sidebar .nav-link.active {
        color: var(--primary-color) !important;
        border-left-color: var(--primary-color);
        background-color: rgba(78, 115, 223, 0.1);
        font-weight: 600;
    }


    /* Listes améliorées */
    .list-unstyled li {
        margin-bottom: 0.75rem;
        display: flex; /* Pour aligner l'icône et le texte */
        align-items: flex-start;
    }
    .list-unstyled li i {
        font-size: 1.1em;
        margin-top: 0.2em; /* Aligner l'icône avec le texte */
    }
    .feature-list li { /* Styles spécifiques pour la liste des fonctionnalités */
        font-weight: 500;
        color: var(--dark-color);
    }
    .feature-list li strong {
        color: var(--primary-color);
    }


    /* Contact Card */
    .contact-card {
        background-color: var(--light-bg) !important;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    .contact-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    /* Liens */
    a.text-primary {
        text-decoration: none;
        transition: color 0.2s ease;
    }
    a.text-primary:hover {
        color: #3b5cb8 !important; /* Une teinte plus foncée au survol */
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 991.98px) { /* Pour les écrans plus petits que large (lg) */
        .cgv-container {
            padding: 1.5rem;
        }
        .cgv-header h1 {
            font-size: 2.2rem;
        }
        .cgv-section h3 {
            font-size: 1.25rem;
        }
        .cgv-section .card-header {
            padding: 1rem 1.25rem;
        }
        .section-number {
            width: 28px;
            height: 28px;
            font-size: 0.9rem;
            margin-right: 0.75rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des tooltips Bootstrap si vous les utilisez
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Animation au chargement (peut être retirée si les cards Bootstrap suffisent)
    const sections = document.querySelectorAll('.cgv-section');
    sections.forEach((section, index) => {
        section.style.animationDelay = `${index * 0.1}s`;
        section.classList.add('fade-in-up'); // Nouvelle classe pour l'animation CSS
    });

    // Génération dynamique des liens de la sidebar et gestion de l'état actif
    const cgvSidebar = document.getElementById('cgv-sidebar');
    if (cgvSidebar) {
        cgvSidebar.innerHTML = ''; // Nettoyer les liens statiques si vous préférez du 100% dynamique
        sections.forEach((section, index) => {
            const sectionId = section.id;
            const headingText = section.querySelector('h3').textContent;
            const navLink = document.createElement('a');
            navLink.classList.add('nav-link', 'text-dark-emphasis', 'py-2');
            navLink.href = `#${sectionId}`;
            navLink.textContent = `${index + 1}. ${headingText}`;
            cgvSidebar.appendChild(navLink);

            // Gestion du scroll smooth et de l'état actif de la sidebar
            navLink.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Mettre à jour la classe 'active' après le scroll
                    setTimeout(() => updateActiveSidebarLink(), 600); // Délai pour le scroll
                }
            });
        });

        // Fonction pour mettre à jour le lien actif dans la sidebar en fonction du scroll
        function updateActiveSidebarLink() {
            let currentActiveSectionId = null;
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                // Si la section est visible (au moins 50% de sa hauteur depuis le haut)
                if (rect.top >= 0 && rect.top <= window.innerHeight / 2) {
                    currentActiveSectionId = section.id;
                }
            });

            // Supprimer 'active' de tous les liens
            document.querySelectorAll('#cgv-sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            // Ajouter 'active' au lien correspondant à la section visible
            if (currentActiveSectionId) {
                const activeLink = document.querySelector(`#cgv-sidebar a[href="#${currentActiveSectionId}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        }

        // Écouter l'événement de scroll pour mettre à jour la sidebar
        window.addEventListener('scroll', updateActiveSidebarLink);
        updateActiveSidebarLink(); // Appel initial pour définir le lien actif au chargement
    }


    // Gestion de l'accordéon (s'appuie sur Bootstrap 5)
    // Les data-bs-toggle="collapse" et data-bs-target sont déjà en place.
    // Pas besoin de JS supplémentaire pour la fonctionnalité de base.
    // L'option `collapse show` sur la première section ouvre le premier item par défaut.

    // Bouton d'acceptation des CGV (gardé si pertinent pour votre flux)
    const acceptBtn = document.getElementById('accept-cgv');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            localStorage.setItem('cgvAccepted', 'true');
            // Redirection vers la page précédente ou une page d'accueil
            window.location.href = "{{ url()->previous() ?: route('home') }}"; // Fallback vers une route 'home'
        });
    }

    // Système d'ancre pour les sections via l'URL (par exemple ?section=2)
    const urlParams = new URLSearchParams(window.location.search);
    const sectionParam = urlParams.get('section');
    if (sectionParam) {
        const targetSection = document.getElementById(`section-${sectionParam}`); // Utiliser getElementById avec l'ID complet
        if (targetSection) {
            // Ouvrir l'accordéon si ce n'est pas déjà fait
            const collapseElement = targetSection.querySelector('.collapse');
            if (collapseElement && !collapseElement.classList.contains('show')) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, { toggle: false });
                bsCollapse.show();
            }

            setTimeout(() => {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'nearest' });
            }, 600); // Délai pour assurer l'ouverture de l'accordéon
        }
    }
});
</script>
@endsection