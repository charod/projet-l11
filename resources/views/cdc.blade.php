@extends('layouts.app2')

@section('content')
<div class="cgv-container container my-5"> {{-- Réutilisation de la classe générique pour le conteneur --}}
    <div class="cgv-header text-center mb-5 pb-3 border-bottom">
        <h1 class="display-4 fw-bold text-dark">Charte de Bonne Conduite <span class="brand text-primary">OkazDuCoin</span></h1>
        <p class="lead text-muted mt-3">
            <i class="bi bi-person-badge-fill me-2"></i> Version : 1.0 - Dernière mise à jour : 28 juin 2025 {{-- Icône et format --}}
        </p>
    </div>

    <div class="row">
        {{-- Table des Matières (Sidebar) --}}
        <div class="col-lg-3 d-none d-lg-block">
            <div class="sticky-top" style="top: 2rem;">
                <h4 class="mb-3 text-secondary">Sommaire</h4>
                <nav id="charte-sidebar" class="nav flex-column">
                    {{-- Les liens seront générés par JS ou ajoutés manuellement --}}
                    <a class="nav-link text-dark-emphasis py-2" href="#section-1">1. Objet de la Charte</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-2">2. Règles Générales de Conduite</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-3">3. Règles pour les Annonces</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-4">4. Communication entre Utilisateurs</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-5">5. Transactions et Paiements</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-6">6. Livraison et Retours</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-7">7. Avis et Réputation</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-8">8. Protection des Données & Vie Privée</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-9">9. Contenus Interdits</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-10">10. Modération et Signalement</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-11">11. Sanctions</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-12">12. Exemples Concrets</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-13">13. Rôle de la Plateforme</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-14">14. Bonnes Pratiques Recommandées</a>
                    <a class="nav-link text-dark-emphasis py-2" href="#section-15">15. Mise à Jour de la Charte</a>
                </nav>
            </div>
        </div>

        {{-- Contenu principal de la Charte --}}
        <div class="col-lg-9">
            <div class="cgv-content"> {{-- Réutilisation de la classe pour le contenu --}}

                <div class="cgv-section card shadow-sm mb-4" id="section-1">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">1</span>
                        <h3 class="mb-0 text-dark fw-bold">Objet de la Charte</h3>
                    </div>
                    <div id="collapse1" class="collapse show card-body">
                        <p>Cette charte de bonne conduite, complémentaire à nos <a href="{{ route('cgv') }}" class="text-primary fw-semibold">Conditions Générales de Vente</a>, définit les comportements attendus des utilisateurs et les règles applicables aux annonces, aux échanges et aux transactions sur la place de marché OkazDuCoin. Elle vise à garantir un environnement de confiance, de sécurité et une expérience positive pour l'ensemble de notre communauté.</p>
                        <p class="small text-muted fst-italic">En utilisant OkazDuCoin, vous vous engagez à respecter les principes énoncés dans la présente Charte.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-2">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">2</span>
                        <h3 class="mb-0 text-dark fw-bold">Règles Générales de Conduite</h3>
                    </div>
                    <div id="collapse2" class="collapse card-body">
                        <p>Le respect mutuel est la pierre angulaire de notre communauté. Chaque utilisateur s'engage à :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-people-fill text-info me-2"></i> Traiter les autres utilisateurs avec courtoisie et respect. Toute forme d'insulte, menace, harcèlement ou commentaire discriminatoire est strictement interdite.</li>
                            <li><i class="bi bi-shield-check-fill text-success me-2"></i> Fournir des informations vraies et pertinentes concernant son identité, la description des articles et les prix. Les fausses déclarations, la désinformation ou la manipulation sont proscrites.</li>
                            <li><i class="bi bi-law-fill text-danger me-2"></i> Respecter la législation en vigueur. Il est formellement interdit de proposer ou de rechercher des articles ou services illégaux (contrefaçons, stupéfiants, armes non autorisées, documents falsifiés, etc.).</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-3">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">3</span>
                        <h3 class="mb-0 text-dark fw-bold">Règles pour les Annonces</h3>
                    </div>
                    <div id="collapse3" class="collapse card-body">
                        <h4>3.1 Contenu de l’annonce <i class="bi bi-lightbulb-fill text-warning ms-2"></i></h4>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-chat-left-text-fill text-primary me-2"></i> **Titre :** Doit être clair, précis et refléter fidèlement l'article.</li>
                            <li><i class="bi bi-blockquote-left text-primary me-2"></i> **Description :** Complète et honnête, incluant l'état de l'article (neuf, excellent, bon, correct, pour pièces), ses dimensions, les éventuels défauts, la date d’achat approximative et les accessoires fournis.</li>
                            <li><i class="bi bi-tag-fill text-primary me-2"></i> **Prix :** Indiqué en euros (EUR) et clairement visible. Les frais de port doivent être précisés ou estimés.</li>
                            <li><i class="bi bi-image-fill text-primary me-2"></i> **Photos :** Réelles, récentes et non trompeuses. Elles doivent montrer l'état réel de l'article, y compris l'usure ou les rayures, sous différents angles.</li>
                        </ul>
                        <h4>3.2 Éléments interdits dans les annonces <i class="bi bi-slash-circle-fill text-danger ms-2"></i></h4>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Articles illégaux, contrefaits, volés, dangereux ou soumis à des restrictions légales.</li>
                            <li><i class="bi bi-person-lines-fill text-danger me-2"></i> Coordonnées de contact directes (téléphone, email) dans le titre ou la description. Utilisez la messagerie interne d'OkazDuCoin.</li>
                            <li><i class="bi bi-spam-fill text-danger me-2"></i> Spam, annonces répétées, ou multi-listings du même produit visant à manipuler la visibilité ou le classement.</li>
                        </ul>
                        <h4>3.3 Catégorisation et tags <i class="bi bi-folder-fill text-secondary ms-2"></i></h4>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Classez correctement votre annonce dans la catégorie appropriée, en spécifiant l'état et la localisation. Une mauvaise catégorisation peut entraîner le retrait de l'annonce.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-4">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">4</span>
                        <h3 class="mb-0 text-dark fw-bold">Communication entre utilisateurs</h3>
                    </div>
                    <div id="collapse4" class="collapse card-body">
                        <p>La messagerie interne est un outil précieux pour échanger. Nous vous demandons de :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-chat-square-text-fill text-primary me-2"></i> Utiliser la messagerie interne d'OkazDuCoin pour toutes négociations, clarifications ou questions relatives à une annonce.</li>
                            <li><i class="bi bi-emoji-smile-fill text-success me-2"></i> Rester courtois et respectueux. Les insultes, l'extorsion, le chantage ou tout comportement inapproprié sont prohibés.</li>
                            <li><i class="bi bi-x-octagon-fill text-danger me-2"></i> Ne pas envoyer d'e-mails, de messages ou de liens non sollicités pour faire de la publicité (spam) ou tenter de rediriger la transaction en dehors de la plateforme.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-5">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">5</span>
                        <h3 class="mb-0 text-dark fw-bold">Transactions et Paiements</h3>
                    </div>
                    <div id="collapse5" class="collapse card-body">
                        <p>Pour une transaction réussie :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-handshake-fill text-success me-2"></i> Respectez les conditions convenues avec l'autre partie (prix, délai d’envoi, modalités de remboursement).</li>
                            <li><i class="bi bi-truck-flatbed-fill text-info me-2"></i> Indiquez clairement les modalités d’envoi et de retour (si applicables) avant la finalisation de la transaction.</li>
                            <li><i class="bi bi-credit-card-fill text-primary me-2"></i> **Privilégiez les méthodes de paiement sécurisées via la plateforme OkazDuCoin (Stripe).** Évitez les virements directs ou autres méthodes non tracées qui n'offrent pas de protection.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> L’achat est considéré comme effectif seulement après accord des deux parties et la validation du paiement via le système sécurisé de la plateforme.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-6">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">6</span>
                        <h3 class="mb-0 text-dark fw-bold">Livraison et Retours</h3>
                    </div>
                    <div id="collapse6" class="collapse card-body">
                        <ul class="list-unstyled">
                            <li><i class="bi bi-send-fill text-info me-2"></i> **Pour le vendeur :** Envoyez l’article dans les délais annoncés et fournissez un numéro de suivi valide dès que possible. Emballez l'article de manière adéquate pour éviter les dommages.</li>
                            <li><i class="bi bi-exclamation-octagon-fill text-warning me-2"></i> **Problèmes de livraison :** Déclarez immédiatement à OkazDuCoin et au transporteur tout problème (perte, colis endommagé, non-réception) afin d'initier une réclamation.</li>
                            <li><i class="bi bi-arrow-return-left text-danger me-2"></i> **Retours :** Le vendeur doit accepter un retour lorsque l’article reçu est significativement non conforme à la description de l'annonce, sauf si des conditions spécifiques de "vente finale" étaient clairement stipulées et légalement applicables. Les modalités de retour doivent être convenues entre les parties.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-7">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">7</span>
                        <h3 class="mb-0 text-dark fw-bold">Avis et Réputation</h3>
                    </div>
                    <div id="collapse7" class="collapse card-body">
                        <p>Le système d'avis est essentiel pour la confiance sur OkazDuCoin :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-star-fill text-warning me-2"></i> Laissez des avis honnêtes, factuels et constructifs après chaque transaction.</li>
                            <li><i class="bi bi-ban-fill text-danger me-2"></i> Les faux avis, avis payés, avis publiés dans un but de manipulation de réputation, ou les menaces d'avis négatifs sont strictement interdits.</li>
                            <li><i class="bi bi-info-circle-fill text-primary me-2"></i> En cas de litige, n’utilisez pas le système d’avis pour faire pression sur l’autre partie. Utilisez la procédure de résolution des litiges d'OkazDuCoin.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-8">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">8</span>
                        <h3 class="mb-0 text-dark fw-bold">Protection des Données & Vie Privée</h3>
                    </div>
                    <div id="collapse8" class="collapse card-body">
                        <p>Le respect de la vie privée des utilisateurs est primordial :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-lock-fill text-success me-2"></i> Ne publiez pas d’informations personnelles d’un tiers (nom, adresse, numéro de téléphone, email) sans son consentement explicite.</li>
                            <li><i class="bi bi-shield-slash-fill text-danger me-2"></i> Ne demandez ni ne partagez de mots de passe, données bancaires complètes (numéro de carte, cryptogramme), numéros de sécurité sociale ou autres informations sensibles via la messagerie interne.</li>
                            <li><i class="bi bi-file-earmark-lock-fill text-info me-2"></i> Pour plus d'informations sur la gestion de vos données, consultez notre <a href="{{ route('pvp') }}" class="text-primary fw-semibold">Politique de Confidentialité</a>.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-9">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">9</span>
                        <h3 class="mb-0 text-dark fw-bold">Contenus Interdits (liste non exhaustive)</h3>
                    </div>
                    <div id="collapse9" class="collapse card-body">
                        <p class="text-danger fw-semibold">Sont strictement interdits sur OkazDuCoin :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-gavel text-danger me-2"></i> La vente ou l'échange d'articles illégaux : contrefaçons, produits volés, drogues, armes non autorisées, matériel explosif ou dangereux, documents falsifiés, etc.</li>
                            <li><i class="bi bi-flag-fill text-danger me-2"></i> Les contenus discriminatoires, les discours haineux, les menaces, l'incitation à la violence, à la haine ou à la discrimination.</li>
                            <li><i class="bi bi-person-x-fill text-danger me-2"></i> Tout contenu à caractère sexuel illicite, l'exploitation, la maltraitance ou la mise en danger d'enfants.</li>
                            <li><i class="bi bi-link-slash text-danger me-2"></i> La promotion d'activités illégales (ex : tutoriels pour fraude, services illégaux).</li>
                            <li><i class="bi bi-megaphone-fill text-danger me-2"></i> La publication d'informations personnelles sensibles d'autres utilisateurs sans leur consentement.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-10">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">10</span>
                        <h3 class="mb-0 text-dark fw-bold">Modération, Signalement et Traitement des Plaintes</h3>
                    </div>
                    <div id="collapse10" class="collapse card-body">
                        <h4>10.1 Signalement <i class="bi bi-flag-fill text-warning ms-2"></i></h4>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-bell-fill text-primary me-2"></i> Chaque annonce, message ou profil utilisateur suspect doit comporter un bouton clair de <strong>Signaler</strong>.</li>
                            <li><i class="bi bi-question-circle-fill text-info me-2"></i> Lors du signalement, l’utilisateur doit choisir une raison pertinente (ex. : contenu illicite, arnaque, publicité non autorisée, spam) et fournir un maximum de précisions pour faciliter l'enquête.</li>
                        </ul>
                        <h4>10.2 Processus interne <i class="bi bi-gear-fill text-secondary ms-2"></i></h4>
                        <p>Après réception d'une plainte :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-hourglass-split text-info me-2"></i> **Évaluation initiale :** Automatique et/ou manuelle par un modérateur qualifié.</li>
                            <li><i class="bi bi-lightning-fill text-warning me-2"></i> **Actions :** En fonction de la gravité, des mesures sont prises (avertissement, suppression d’annonce, suspension temporaire du compte, bannissement définitif).</li>
                            <li><i class="bi bi-envelope-fill text-primary me-2"></i> **Notification :** L’auteur du contenu signalé sera informé de la décision prise et des raisons motivées de celle-ci.</li>
                        </ul>
                        <p class="small text-muted fst-italic">Délai indicatif de traitement des signalements : 24 à 72 heures ouvrées.</p>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-11">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">11</span>
                        <h3 class="mb-0 text-dark fw-bold">Sanctions</h3>
                    </div>
                    <div id="collapse11" class="collapse card-body">
                        <p>Le non-respect de cette Charte ou des CGV peut entraîner diverses sanctions, proportionnelles à la gravité de l'infraction :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> **Avertissement :** Pour les infractions mineures.</li>
                            <li><i class="bi bi-trash-fill text-danger me-2"></i> **Suppression d’annonce :** Retrait du contenu litigieux.</li>
                            <li><i class="bi bi-pause-circle-fill text-danger me-2"></i> **Suspension temporaire du compte :** Accès limité ou bloqué pour une durée déterminée.</li>
                            <li><i class="bi bi-person-x-fill text-danger me-2"></i> **Bannissement définitif :** Suppression permanente du compte et interdiction d'accès à la plateforme.</li>
                            <li><i class="bi bi-house-door-fill text-danger me-2"></i> **Transmission aux autorités :** Pour les faits graves (ex : vente d’objets volés, fraudes, contenus illicites), les informations pertinentes pourront être transmises aux autorités compétentes.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-12">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">12</span>
                        <h3 class="mb-0 text-dark fw-bold">Exemples Concrets (FAQ rapide)</h3>
                    </div>
                    <div id="collapse12" class="collapse card-body">
                        <ul class="list-unstyled">
                            <li><i class="bi bi-question-circle-fill text-primary me-2"></i> **Question :** "Que se passe-t-il si je vends une montre volée ?" <br> <i class="bi bi-arrow-right-short text-muted me-2"></i> **Réponse :** Retrait immédiat de l'annonce, bannissement définitif du compte et signalement systématique aux forces de l'ordre.</li>
                            <li><i class="bi bi-question-circle-fill text-primary me-2"></i> **Question :** "J'ai acheté un article qui ne correspond pas du tout à la description." <br> <i class="bi bi-arrow-right-short text-muted me-2"></i> **Réponse :** Après une procédure de litige, l'article pourra être remboursé, l'annonce retirée et le vendeur pourra être sanctionné.</li>
                            <li><i class="bi bi-question-circle-fill text-primary me-2"></i> **Question :** "Un utilisateur m'envoie des liens frauduleux ou du spam." <br> <i class="bi bi-arrow-right-short text-muted me-2"></i> **Réponse :** Signalez l'utilisateur immédiatement. Son compte sera supprimé après vérification.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-13">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">13</span>
                        <h3 class="mb-0 text-dark fw-bold">Rôle de la Plateforme</h3>
                    </div>
                    <div id="collapse13" class="collapse card-body">
                        <p>OkazDuCoin s'engage à :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-globe-americas text-primary me-2"></i> Fournir un espace de mise en relation sécurisé et des outils performants (messagerie interne, système de paiement intégré, gestion de litiges simplifiée).</li>
                            <li><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> **Clarification de responsabilité :** La plateforme n’est pas partie aux transactions entre particuliers. Elle agit en tant qu'intermédiaire technique. La responsabilité de la qualité de l'article et de la conformité de la transaction incombe aux vendeurs et acheteurs.</li>
                            <li><i class="bi bi-file-earmark-bar-graph-fill text-info me-2"></i> Conserver les preuves (logs, messages, historique des transactions) en cas de litige ou de demande des autorités.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-14">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">14</span>
                        <h3 class="mb-0 text-dark fw-bold">Bonnes Pratiques Recommandées pour les Utilisateurs</h3>
                    </div>
                    <div id="collapse14" class="collapse card-body">
                        <p>Pour maximiser votre sécurité et votre satisfaction :</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-camera-fill text-success me-2"></i> **Documentation :** Prenez des photos détaillées, conservez les descriptions d'annonces, les échanges de messages et les preuves d’envoi/réception.</li>
                            <li><i class="bi bi-receipt-cutoff text-success me-2"></i> **Paiement :** Utilisez des modes de paiement sécurisés via la plateforme et conservez tous les reçus.</li>
                            <li><i class="bi bi-geo-alt-fill text-info me-2"></i> **Rencontres :** Pour les remises en main propre, privilégiez les lieux publics et fréquentés, et idéalement, soyez accompagné.</li>
                            <li><i class="bi bi-chat-left-dots-fill text-primary me-2"></i> **Communication :** N'hésitez pas à poser toutes les questions nécessaires avant d'acheter et à répondre de manière transparente en tant que vendeur.</li>
                        </ul>
                    </div>
                </div>

                <div class="cgv-section card shadow-sm mb-4" id="section-15">
                    <div class="card-header bg-light d-flex align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse15" aria-expanded="false" aria-controls="collapse15">
                        <span class="section-number bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">15</span>
                        <h3 class="mb-0 text-dark fw-bold">Mise à Jour de la Charte</h3>
                    </div>
                    <div id="collapse15" class="collapse card-body">
                        <p>OkazDuCoin se réserve le droit de modifier la présente Charte de Bonne Conduite à tout moment. Les changements seront publiés sur cette page et pourront être notifiés aux utilisateurs par email ou via la plateforme lorsque cela est jugé pertinent. La date de la dernière mise à jour sera indiquée en haut du document.</p>
                        <p class="small text-muted fst-italic">Nous encourageons les utilisateurs à consulter régulièrement cette page pour prendre connaissance des éventuelles modifications.</p>
                    </div>
                </div>

            </div> {{-- Fin cgv-content --}}
        </div> {{-- Fin col-lg-9 --}}
    </div> {{-- Fin row --}}

    <div class="cgv-footer text-center mt-5 pt-4 border-top">
        <p class="mb-0 text-muted small">&copy; {{ date('Y') }} OkazDuCoin. Tous droits réservés.</p>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Réutiliser les variables CSS définies dans le fichier des CGV pour une cohérence */
    :root {
        --primary-color: #4e73df; /* OkazDuCoin brand color */
        --secondary-color: #6c757d;
        --dark-color: #2c3e50;
        --light-bg: #f8f9fa;
        --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
        --border-color: #e0e0e0;
    }

    /* Général */
    .cgv-container { /* Appliquez les mêmes styles de conteneur */
        font-family: 'Inter', sans-serif;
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
        border-bottom: none;
        background-color: var(--light-bg) !important;
        padding: 1.25rem 1.5rem;
        border-radius: 8px 8px 0 0;
    }
    .cgv-section .card-body {
        padding: 1.5rem 1.5rem 1rem 1.5rem;
        border-top: 1px solid var(--border-color);
    }
    .cgv-section h3, .cgv-section h4 { /* Ajouter h4 ici */
        font-size: 1.4rem;
        color: var(--dark-color);
    }
    .cgv-section h4 { /* Style spécifique pour les sous-titres */
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex; /* Pour aligner l'icône */
        align-items: center;
        border-bottom: 1px dashed var(--border-color); /* Ligne de séparation légère */
        padding-bottom: 0.5rem;
    }
    .section-number {
        width: 32px;
        height: 32px;
        font-size: 1rem;
        font-weight: 600;
        background-color: var(--primary-color) !important;
    }

    /* Table des matières */
    #charte-sidebar .nav-link { /* Modifier l'ID ici */
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
        padding-left: 1rem;
    }
    #charte-sidebar .nav-link:hover {
        color: var(--primary-color) !important;
        border-left-color: var(--primary-color);
        background-color: rgba(78, 115, 223, 0.05);
    }
    #charte-sidebar .nav-link.active {
        color: var(--primary-color) !important;
        border-left-color: var(--primary-color);
        background-color: rgba(78, 115, 223, 0.1);
        font-weight: 600;
    }

    /* Listes améliorées */
    .list-unstyled li {
        margin-bottom: 0.75rem;
        display: flex;
        align-items: flex-start;
    }
    .list-unstyled li i {
        font-size: 1.1em;
        margin-top: 0.2em;
        flex-shrink: 0; /* Empêche l'icône de rétrécir */
    }
    .list-unstyled li p { /* Pour les p à l'intérieur des li */
        margin-bottom: 0;
    }
    .list-unstyled li .text-muted {
        font-size: 0.9em;
    }

    /* Liens */
    a.text-primary {
        text-decoration: none;
        transition: color 0.2s ease;
    }
    a.text-primary:hover {
        color: #3b5cb8 !important;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 991.98px) {
        .cgv-container {
            padding: 1.5rem;
        }
        .cgv-header h1 {
            font-size: 2.2rem;
        }
        .cgv-section h3 {
            font-size: 1.25rem;
        }
        .cgv-section h4 {
            font-size: 1.1rem;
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

    /* Animations (si vous souhaitez garder l'effet de fade-in) */
    .fade-in-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.5s ease-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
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

    // Animation au chargement
    const sections = document.querySelectorAll('.cgv-section');
    sections.forEach((section, index) => {
        section.style.animationDelay = `${index * 0.1}s`;
        section.classList.add('fade-in-up'); // Nouvelle classe pour l'animation CSS
    });

    // Génération dynamique des liens de la sidebar et gestion de l'état actif
    const charteSidebar = document.getElementById('charte-sidebar'); // Modifier l'ID ici
    if (charteSidebar) {
        charteSidebar.innerHTML = ''; // Nettoyer les liens statiques si vous préférez du 100% dynamique
        sections.forEach((section, index) => {
            const sectionId = section.id;
            const headingText = section.querySelector('h3').textContent;
            const navLink = document.createElement('a');
            navLink.classList.add('nav-link', 'text-dark-emphasis', 'py-2');
            navLink.href = `#${sectionId}`;
            navLink.textContent = `${index + 1}. ${headingText}`;
            charteSidebar.appendChild(navLink);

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
                // Si la section est visible (au moins 50% de sa hauteur depuis le haut, ajustez si besoin)
                if (rect.top >= 0 && rect.top <= window.innerHeight / 2) {
                    currentActiveSectionId = section.id;
                }
            });

            // Supprimer 'active' de tous les liens
            document.querySelectorAll('#charte-sidebar .nav-link').forEach(link => { // Modifier l'ID ici
                link.classList.remove('active');
            });

            // Ajouter 'active' au lien correspondant à la section visible
            if (currentActiveSectionId) {
                const activeLink = document.querySelector(`#charte-sidebar a[href="#${currentActiveSectionId}"]`); // Modifier l'ID ici
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        }

        // Écouter l'événement de scroll pour mettre à jour la sidebar
        window.addEventListener('scroll', updateActiveSidebarLink);
        updateActiveSidebarLink(); // Appel initial pour définir le lien actif au chargement
    }

    // Système d'ancre pour les sections via l'URL (par exemple ?section=X)
    const urlParams = new URLSearchParams(window.location.search);
    const sectionParam = urlParams.get('section');
    if (sectionParam) {
        const targetSection = document.getElementById(`section-${sectionParam}`);
        if (targetSection) {
            const collapseElement = targetSection.querySelector('.collapse');
            if (collapseElement && !collapseElement.classList.contains('show')) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, { toggle: false });
                bsCollapse.show();
            }
            setTimeout(() => {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'nearest' });
            }, 600);
        }
    }
});
</script>
@endsection