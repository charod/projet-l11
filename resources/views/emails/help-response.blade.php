<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réponse à votre demande d'aide</title>
</head>
<body>
    <p>Bonjour {{ $helpRequest->name ?? 'Utilisateur' }},</p>
    <p>Nous avons bien reçu votre demande concernant le sujet : <strong>{{ $helpRequest->subject }}</strong></p>
    <p>Voici la réponse de notre équipe d'assistance :</p>
    <hr>
    <p>{{ $helpRequest->admin_response }}</p>
    <hr>
    <p>Merci pour votre patience et votre compréhension.</p>
    <p>Cordialement,</p>
    <p>L'équipe d'assistance</p>
</body>
</html>