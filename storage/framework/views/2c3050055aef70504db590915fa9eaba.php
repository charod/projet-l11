<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foire aux Questions (FAQ)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-top: 25px;
        }
        h1 {
            border-bottom: none;
            text-align: center;
            margin-bottom: 40px;
        }
        .faq-item {
            margin-bottom: 25px;
        }
        .faq-item h3 {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
            position: relative;
        }
        .faq-item p {
            padding: 15px;
            background-color: #fafafa;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
            display: none; /* Par défaut, les réponses sont cachées */
            margin: 0;
        }
        .faq-item h3::after {
            content: '+';
            font-size: 1.5em;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            transition: transform 0.3s ease;
        }
        .faq-item.active h3::after {
            content: '−';
            transform: translateY(-50%) rotate(0deg);
        }
        .faq-item.active p {
            display: block;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Foire aux Questions (FAQ)</h1>

    <div class="faq-item">
        <h3>Comment créer un compte ?</h3>
        <p>Cliquez sur "S'inscrire" en haut à droite de la page, remplissez les informations requises (nom, e-mail, mot de passe) et validez. Un e-mail de confirmation vous sera envoyé.</p>
    </div>

    <div class="faq-item">
        <h3>Comment publier une annonce ?</h3>
        <p>Connectez-vous à votre compte et cliquez sur "Vendre un article". Remplissez le formulaire en donnant un titre, une description détaillée, le prix et des photos réelles de l'article.</p>
    </div>

    <div class="faq-item">
        <h3>Comment contacter un vendeur ?</h3>
        <p>Utilisez la messagerie interne du site. Sur la page de l'annonce, cliquez sur "Contacter le vendeur" pour lui envoyer un message en toute sécurité. Ne partagez pas vos informations personnelles (e-mail, téléphone) avant d'être prêts à finaliser la transaction.</p>
    </div>

    <div class="faq-item">
        <h3>Quels sont les modes de paiement sécurisés ?</h3>
        <p>Nous recommandons d'utiliser le système de paiement intégré de la plateforme. Cela protège à la fois l'acheteur et le vendeur en retenant les fonds jusqu'à ce que l'article soit bien reçu et conforme à la description.</p>
    </div>
    
    <div class="faq-item">
        <h3>Que faire si mon article n'est pas conforme à la description ?</h3>
        <p>Contactez immédiatement le vendeur via la messagerie interne. Si vous ne trouvez pas de solution à l'amiable, vous pouvez signaler le problème à notre équipe de support. Nous interviendrons pour résoudre le litige en suivant notre politique de protection des acheteurs.</p>
    </div>

    <div class="faq-item">
        <h3>Comment signaler un utilisateur ou une annonce ?</h3>
        <p>Sur chaque annonce ou profil d'utilisateur, vous trouverez un bouton "Signaler". Choisissez la raison de votre signalement et fournissez le plus de détails possible. Notre équipe de modération traitera votre signalement dans les plus brefs délais.</p>
    </div>
    
    <div class="faq-item">
        <h3>Comment fonctionnent les frais de port ?</h3>
        <p>Les frais de port sont généralement à la charge de l'acheteur. Le vendeur doit indiquer clairement les options d'envoi et les coûts associés dans la description de son annonce.</p>
    </div>

</div>

<script>
    document.querySelectorAll('.faq-item h3').forEach(item => {
        item.addEventListener('click', event => {
            const parent = event.target.closest('.faq-item');
            parent.classList.toggle('active');
        });
    });
</script>

</body>
</html><?php /**PATH C:\xampp\projet-l11\resources\views/faq.blade.php ENDPATH**/ ?>