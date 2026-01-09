<!DOCTYPE html>
<html>
<head>
    <title>Confirmation de votre requête d'aide</title>
</head>
<body>
    <p>Bonjour {{ $helpRequest->name ?? 'Cher utilisateur' }},</p>
    
    <p>Nous avons bien reçu votre requête d'aide concernant :</p>
    
    <h3>Sujet : {{ $helpRequest->subject }}</h3>
    
    <p>Nous vous remercions de nous avoir contactés. Notre équipe s'efforce de traiter votre demande dans les plus brefs délais et nous vous répondrons sous 48 heures ouvrables.</p>

    <p>En attendant, vous pouvez consulter la section FAQ de notre centre d'aide pour trouver des informations utiles.</p>
    
    <p>Cordialement,<br>
    L'équipe d'assistance</p>
</body>
</html>