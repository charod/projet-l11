<?php

namespace Database\Seeders;

use App\Models\ForbiddenKeyword;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForbiddenKeywordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
  $phrases = [
        // Chiens – Ventes / Dons / Portées
        'chien à vendre', 'vends chien', 'vend chien', 'chiens à vendre',
        'chiot à vendre', 'vends chiot', 'chiots à vendre', 'chiots disponibles',
        'donne chien', 'donne chiot', 'donne chiots', 'donne contre bons soins',
        'chiots à réserver', 'portée de chiots', 'chiots lof', 'chiots non lof',
        'réservation chiots', 'future portée', 'chiens lof', 'chien lof',

        // Chats – Ventes / Dons / Portées
        'chat à vendre', 'vends chat', 'chaton à vendre', 'vends chaton',
        'chatons à vendre', 'chatons disponibles', 'donne chat', 'donne chaton',
        'donne chatons', 'chatons à réserver', 'portée de chatons', 'chatons loof',
        'chat loof', 'chats loof',

        // Saillie / Reproduction (toutes espèces)
        'saillie', 'recherche saillie', 'propose saillie', 'étalon saillie',
        'monte naturelle', 'saillie chien', 'saillie chat', 'saillie lapin',
        'étalon disponible', 'femelle pour saillie', 'recherche étalon',
        'saillie gratuite', 'saillie payante', 'portée prévue', 'portée à venir',

        // Pedigree / LOF / LOOF
        'lof', 'loof', 'pedigree', 'avec pedigree', 'sans pedigree',
        'parents lof', 'lof confirmé', 'inscrit lof',

        // Lapins
        'lapin à vendre', 'vends lapin', 'lapins à vendre', 'donne lapin',
        'portée lapins', 'lapins nains', 'lapins bélier',

        // Oiseaux
        'oiseau à vendre', 'vends oiseau', 'perruche à vendre', 'perroquet à vendre',
        'canari à vendre', 'donne oiseau', 'oiseaux à vendre',

        // Reptiles / Serpents / NAC
        'serpent à vendre', 'vends serpent', 'python à vendre', 'boa à vendre',
        'reptile à vendre', 'nac à vendre', 'furet à vendre', 'vends furet',
        'donne serpent', 'donne reptile', 'donne nac',

        // Autres animaux couramment concernés
        'hamster à vendre', 'vends hamster', 'cochon d\'inde à vendre',
        'rat à vendre', 'souris à vendre', 'poisson rouge à vendre',
        'aquarium avec poissons', 'tortue à vendre', 'donne tortue',

        // Dons déguisés / Adoptions payantes
        'adoption contre participation', 'adoption payante', 'frais d\'adoption',
        'donne contre bons soins', 'gratuit contre bons soins', 'donne avec panier',
        'réservation contre arrhes', 'caution pour adoption',

        // Expressions génériques suspectes
        'à réserver', 'réservation ouverte', 'bébés disponibles', 'petits disponibles',
        'à placer', 'à donner urgence', 'urgence placement', 'placement urgent','poisson aquarium',
        // --- Élevage et Identification (Obligations légales souvent contournées) ---
    'numéro de portée', 'n° de portée', 'puce électronique', 'tatouage chien', 
    'identifié par puce', 'carnet de santé à jour', 'primo vacciné', 
    'vermifugé', 'certificat de bonne santé', 'sevré', 'non sevré',

    // --- Termes d'élevages "sauvages" ---
    'pure race', 'type race', 'croisé malinois', 'croisé staff', 
    'non lof mais parents lof', 'non loof mais parents loof',
    'particulier vend chiot', 'particulier vend chaton',

    // --- Espèces sensibles et NAC (Nouveaux Animaux de Compagnie) ---
    'poule pondeuse', 'coq à vendre', 'vends chèvre', 'vends mouton', 
    'chevrette à vendre', 'chevreau à vendre', 'vends poney', 'vends cheval',
    'axolotl à vendre', 'phasmes à vendre', 'mygale à vendre',

    // --- Matériel utilisé pour "vendre" l'animal discrètement ---
    'vends cage avec oiseau', 'vends terrarium avec serpent', 
    'vends clapier avec lapin', 'vends aquarium avec ses habitants',
    'accessoires + animal',

    // --- Expressions d'urgence ou de pression psychologique ---
    'cherche nouvelle famille', 'recherche foyer', 'cause déménagement donne', 
    'cause allergie donne', 'cherche personne sérieuse pour donner',

    // --- Mots-clés isolés (Attention : très stricts) ---
    'saillies', 'étalonnage', 'pedigré', 'chiot', 'chaton', 'chatons'
    ];
foreach ($phrases as $phrase) {
    // 1. Minuscules et suppression des espaces inutiles
    $cleanPhrase = mb_strtolower(trim($phrase), 'UTF-8');

    // 2. Suppression des accents (pour correspondre au cleanText du Controller)
    $search  = ['à','á','â','ã','ä','å','ç','è','é','ê','ë','ì','í','î','ï','ò','ó','ô','õ','ö','ù','ú','û','ü','ý','ÿ'];
    $replace = ['a','a','a','a','a','a','c','e','e','e','e','i','i','i','i','o','o','o','o','o','o','u','u','u','u','y','y'];
    $cleanPhrase = str_replace($search, $replace, $cleanPhrase);
    
    ForbiddenKeyword::firstOrCreate([
        'phrase' => $cleanPhrase
    ]);
    }
    }
}
