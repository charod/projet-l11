@extends('layouts.app2')

@section('title', 'Conditions Générales — OkazDuCoin')

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-danger"><i class="bi bi-file-earmark-text me-2"></i>Conditions Générales de Troc et de Don</h1>
        <p class="text-muted">Dernière mise à jour : {{ date('d/m/Y') }}</p>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <div class="accordion" id="cgvAccordion">

            {{-- 1. Objet --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading1">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        1. Objet
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        Les présentes conditions ont pour objet de définir les modalités selon lesquelles les utilisateurs du site 
                        <strong>OkazDuCoin</strong> peuvent proposer, échanger ou donner des articles entre particuliers. 
                        <br>La plateforme agit comme un <strong>intermédiaire technique</strong> mettant en relation des particuliers.
                    </div>
                </div>
            </div>

            {{-- 2. Nature du service --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading2">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        2. Nature du service
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        OkazDuCoin n’est <strong>ni vendeur, ni acheteur</strong>. La plateforme ne prend pas possession des biens proposés.
                        Les échanges, dons et accords sont conclus <strong>directement entre utilisateurs</strong> sous leur responsabilité.
                    </div>
                </div>
            </div>

            {{-- 3. Accès au service --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading3">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        3. Accès au service
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        L’accès au site est gratuit. La création d’un compte est requise pour publier, échanger ou donner un article.
                        L’utilisateur s’engage à fournir des informations exactes et à ne pas posséder plusieurs comptes.
                    </div>
                </div>
            </div>

            {{-- 4. Mise en ligne des articles --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading4">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        4. Mise en ligne des articles
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        L’utilisateur est responsable du contenu de ses annonces et s’engage à :
                        <ul>
                            <li>Décrire fidèlement les biens proposés ;</li>
                            <li>Publier uniquement des photos dont il détient les droits ;</li>
                            <li>Ne pas proposer d’objets illégaux, dangereux ou contrefaits.</li>
                        </ul>
                        OkazDuCoin se réserve le droit de supprimer toute annonce non conforme.
                    </div>
                </div>
            </div>

            {{-- 5. Fonctionnement du troc et du don --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading5">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        5. Fonctionnement du troc et du don
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        <p><strong>Troc :</strong> Deux utilisateurs conviennent d’un échange d’articles selon un accord mutuel.</p>
                        <p><strong>Don :</strong> Un utilisateur cède gratuitement un bien à un autre, sans contrepartie.</p>
                        <p>Les modalités (remise, transport, etc.) sont fixées librement entre les utilisateurs.</p>
                    </div>
                </div>
            </div>

            {{-- 6. Responsabilités des utilisateurs --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading6">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        6. Responsabilités des utilisateurs
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        Les utilisateurs sont seuls responsables de leurs transactions, de la conformité des articles et des accords conclus.  
                        OkazDuCoin décline toute responsabilité en cas de litige, fraude ou non-exécution d’un échange.
                    </div>
                </div>
            </div>

            {{-- 7. Litiges --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading7">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        7. Litiges entre utilisateurs
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        En cas de désaccord, les utilisateurs doivent privilégier un règlement à l’amiable.  
                        En cas de signalement, l’équipe d’OkazDuCoin pourra suspendre temporairement les comptes concernés, sans arbitrage contractuel.
                    </div>
                </div>
            </div>

            {{-- 8. Sécurité --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading8">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        8. Sécurité et comportements interdits
                    </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        Il est interdit d’utiliser le site à des fins commerciales, de monnayer un don, ou de proposer des biens interdits.  
                        Tout manquement pourra entraîner la suppression du compte.
                    </div>
                </div>
            </div>

            {{-- 9. Données personnelles --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading9">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        9. Protection des données personnelles
                    </button>
                </h2>
                <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        Les données personnelles collectées sont utilisées uniquement pour le bon fonctionnement du site.  
                        Elles ne sont jamais revendues et sont protégées conformément au <strong>RGPD</strong>.  
                        <br>Pour toute demande : <a href="mailto:contact@okazducoin.com">contact@okazducoin.com</a>
                    </div>
                </div>
            </div>

            {{-- 10. Loi applicable --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading10">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                        10. Loi applicable
                    </button>
                </h2>
                <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#cgvAccordion">
                    <div class="accordion-body">
                        Les présentes conditions sont régies par le droit français.  
                        En cas de litige, les tribunaux compétents seront ceux du ressort du siège social d’OkazDuCoin.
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
