@extends('layouts.app2')

@section('title', 'Politique de Confidentialité — OkazDuCoin')

@section('content')
<div class="container my-5 privacy-page">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-success"><i class="bi bi-shield-lock me-2"></i>Politique de Confidentialité</h1>
        <p class="text-muted">Dernière mise à jour : {{ date('d/m/Y') }}</p>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <div class="accordion" id="privacyAccordion">

            {{-- 1. Introduction --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading1">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        1. Introduction
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                         La présente politique de confidentialité a pour but d’informer les utilisateurs du site 
        <strong>OkazDuCoin</strong> sur la manière dont leurs données personnelles sont collectées, utilisées et protégées 
        conformément au Règlement Général sur la Protection des Données (RGPD) et à la législation française en vigueur.
                    </div>
                </div>
            </div>

            {{-- 2. Données collectées --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading2">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        2. Données collectées
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Nous collectons uniquement les informations nécessaires au bon fonctionnement de la plateforme :
                        <ul>
                            <li><strong>Informations de compte :</strong> nom, prénom, adresse e-mail, mot de passe chiffré ;</li>
                            <li><strong>Contenu publié :</strong> photos, descriptions d’articles, messages d’échange ;</li>
                            <li><strong>Données techniques :</strong> adresse IP, type d’appareil, navigateur utilisé.</li>
                        </ul>
                        Nous ne collectons <strong>aucune donnée bancaire</strong> ni information sensible.
                    </div>
                </div>
            </div>

            {{-- 3. Finalité du traitement --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading3">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        3. Finalité du traitement des données
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Vos données sont utilisées pour :
                        <ul>
                            <li>Permettre la création et la gestion de votre compte ;</li>
                            <li>Faciliter la mise en relation entre utilisateurs (échanges, dons, messages) ;</li>
                            <li>Garantir la sécurité du site et prévenir les fraudes ;</li>
                            <li>Améliorer le service et les fonctionnalités proposées.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- 4. Base légale --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading4">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        4. Base légale du traitement
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Conformément au <strong>Règlement Général sur la Protection des Données (RGPD)</strong>, le traitement repose sur :
                        <ul>
                            <li>Votre <strong>consentement</> lors de la création d’un compte ;</li>
                            <li>La nécessité de <strong>fournir le service</strong> demandé ;</li>
                            <li>Notre <strong>intérêt légitime</strong> à assurer la sécurité et la fiabilité de la plateforme.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- 5. Partage des données --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading5">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        5. Partage des données
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Nous ne partageons vos données personnelles avec <strong>aucun tiers commercial</strong>.
                        <br>Vos informations peuvent être communiquées uniquement :
                        <ul>
                            <li>Aux autorités légales, si la loi l’exige ;</li>
                            <li>Aux prestataires techniques strictement nécessaires (hébergement, maintenance).</li>
                        </ul>
                        Ces prestataires sont soumis à des obligations de confidentialité.
                    </div>
                </div>
            </div>

            {{-- 6. Durée de conservation --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading6">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        6. Durée de conservation
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Vos données personnelles sont conservées :
                        <ul>
                            <li>Pendant la durée d’utilisation de votre compte ;</li>
                            <li>Et jusqu’à <strong>12 mois après sa suppression</strong> pour des raisons de sécurité et de conformité légale.</li>
                        </ul>
                        Vous pouvez demander la suppression immédiate de vos données sur simple demande.
                    </div>
                </div>
            </div>

            {{-- 7. Sécurité --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading7">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        7. Sécurité des données
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Nous mettons en œuvre des mesures techniques et organisationnelles pour protéger vos informations :
                        <ul>
                            <li>Stockage sur serveurs sécurisés ;</li>
                            <li>Chiffrement des mots de passe ;</li>
                            <li>Accès restreint aux données administratives ;</li>
                            <li>Protection contre les accès non autorisés.</li>
                        </ul>
                        Malgré nos efforts, aucun système n’est totalement infaillible sur Internet.
                    </div>
                </div>
            </div>

            {{-- 8. Vos droits --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading8">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        8. Vos droits
                    </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Conformément au RGPD, vous disposez des droits suivants :
                        <ul>
                            <li>Droit d’accès à vos données ;</li>
                            <li>Droit de rectification ou suppression ;</li>
                            <li>Droit d’opposition et de limitation du traitement ;</li>
                            <li>Droit à la portabilité de vos données.</li>
                        </ul>
                        Pour exercer vos droits, contactez-nous à :
                        <a href="mailto:contact@okazducoin.com">contact@okazducoin.com</a>
                    </div>
                </div>
            </div>

            {{-- 9. Cookies --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading9">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        9. Cookies et traceurs
                    </button>
                </h2>
                <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Le site utilise des cookies nécessaires à son bon fonctionnement (connexion, sécurité, préférences).  
                        Vous pouvez désactiver les cookies non essentiels via les paramètres de votre navigateur.
                    </div>
                </div>
            </div>

            {{-- 10. Modifications --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading10">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                        10. Modification de la politique
                    </button>
                </h2>
                <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        OkazDuCoin se réserve le droit de modifier la présente politique à tout moment.  
                        Les utilisateurs seront informés par e-mail ou via le site en cas de changement important.
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Retour à la page précédente
            </a>
        </div>
    </div>
</div>
@endsection
