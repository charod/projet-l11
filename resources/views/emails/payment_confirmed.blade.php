<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Paiement confirmé</title>
</head>
<body>
    <h1>Paiement confirmé !</h1>
    <p>Bonjour {{ $seller->name }},</p>
    <p>Le paiement de <strong>{{ $amount }}€</strong> pour l'article <strong>{{ $article->title }}</strong> a été confirmé.</p>
    <p>Acheteur : {{ $buyer->name }}</p>
    <p>Merci d'utiliser notre plateforme.</p>
</body>
</html>
