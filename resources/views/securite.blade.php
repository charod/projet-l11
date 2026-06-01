@extends('layouts.app2')

@section('content')
<div class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <div class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">Confiance & Sérénité</div>
            <h1 class="display-5 fw-bold">Votre sécurité, <br><span class="text-primary">notre priorité absolue.</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Chez OkazDuCoin, nous mettons tout en œuvre pour que vos échanges, ventes et achats se déroulent dans un environnement sain et protégé.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4">
                    <div class="bg-primary text-white rounded-4 mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Paiement Sécurisé</h5>
                    <p class="small text-muted mb-0">
                        L'argent est conservé par notre partenaire de paiement jusqu'à ce que l'acheteur confirme la bonne réception de l'article. Le vendeur n'est payé que si tout est conforme.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4">
                    <div class="bg-primary text-white rounded-4 mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-badge fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Profils Vérifiés</h5>
                    <p class="small text-muted mb-0">
                        Nous encourageons la vérification des comptes (email, téléphone, identité) et utilisons un système d'avis transparent pour que vous sachiez toujours à qui vous parlez.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4">
                    <div class="bg-primary text-white rounded-4 mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-headset fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Support Dédié</h5>
                    <p class="small text-muted mb-0">
                        Une équipe humaine est à votre écoute en cas de litige. Nous intervenons rapidement pour arbitrer et rembourser si nécessaire.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-light rounded-4 p-4 p-md-5 mb-5">
            <h3 class="fw-bold mb-4 text-center">Comment fonctionne la protection Okazcoin ?</h3>
            
            
            
            <div class="row g-4 mt-2">
                <div class="col-md-3 text-center">
                    <div class="fw-bold fs-3 text-primary mb-2">01</div>
                    <h6 class="fw-bold">L'Acheteur paie</h6>
                    <p class="small text-muted">Les fonds sont sécurisés dans un coffre-fort numérique.</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="fw-bold fs-3 text-primary mb-2">02</div>
                    <h6 class="fw-bold">Envoi du colis</h6>
                    <p class="small text-muted">Le vendeur expédie l'article avec un suivi obligatoire.</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="fw-bold fs-3 text-primary mb-2">03</div>
                    <h6 class="fw-bold">Réception</h6>
                    <p class="small text-muted">L'acheteur a 48h pour valider la conformité de l'objet.</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="fw-bold fs-3 text-primary mb-2">04</div>
                    <h6 class="fw-bold">Versement</h6>
                    <p class="small text-muted">L'argent est libéré vers le porte-monnaie du vendeur.</p>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4">Conseils pour des transactions sans stress</h3>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Restez sur la plateforme</h6>
                        <p class="small text-muted">N'acceptez jamais de payer via un lien externe ou en dehors du système OkazDuCoin. Vous perdriez toute protection.</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-chat-left-dots-fill text-primary fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Utilisez la messagerie interne</h6>
                        <p class="small text-muted">En cas de litige, nos équipes ne peuvent utiliser que les échanges effectués sur notre messagerie comme preuve.</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Remise en main propre</h6>
                        <p class="small text-muted">Privilégiez les lieux publics et fréquentés. Vérifiez l'article avant de valider la transaction sur votre téléphone.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="p-4 bg-warning-subtle rounded-4 border-start border-4 border-warning">
                    <h5 class="fw-bold text-dark"><i class="bi bi-exclamation-triangle-fill me-2"></i>Signaler un problème</h5>
                    <p class="small text-dark mb-3">Vous avez remarqué une annonce suspecte ou un comportement déplacé ?</p>
                    <a href="{{ route('help.center') }}" class="btn btn-warning rounded-pill px-4 fw-bold">Signaler maintenant</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection