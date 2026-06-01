<h2>Bonjour {{ $user->name }},</h2>

@if($type === 'ban')
    <p>Nous vous informons que votre compte a été <strong>banni définitivement</strong> de notre plateforme.</p>
    <p><strong>Motif :</strong> {{ $reason ?? 'Non respect des conditions générales.' }}</p>
@else
    <p>Votre compte vient de faire l'objet d'une <strong>restriction de 7 jours</strong>.</p>
    <p>Pendant cette période, vous ne pourrez plus publier d'annonces ni envoyer de messages. Nous vous invitons à relire nos règles concernant la vente d'animaux.</p>
@endif

<p>Cordialement,<br>L'équipe de modération.</p>