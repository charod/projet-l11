<?php
/**
* 2011-2023 Boxtal
*
* NOTICE OF LICENSE
*
* This program is free software: you can redistribute it and/or modify
* it under the terms of the GNU General Public License as published by
* the Free Software Foundation, either version 3 of the License, or
* (at your option) any later version.
*
* This program is distributed in the hope that it's will be useful,
* but WITHOUT ANY WARRANTY; without even the implied warranty of
* MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
* GNU General Public License for more details.
*
* @author      Boxtal <api@boxtal.com>
* @copyright 2011-2023 Boxtal
* @license     http://www.gnu.org/licenses/
*/

namespace Emc;

/**
* Env autoloader
*/
class Autoloader
{
    public static function register()
    {
        spl_autoload_register(array(__CLASS__,'autoload'));
    }

    public static function autoload($class)
    {
        // === DÉBUT DE LA MODIFICATION CRUCIALE ===
        // Cette condition est INDISPENSABLE pour que cet autoloader ne tente de charger QUE les classes Emc.
        // Toutes les autres classes doivent être ignorées et laissées aux autres autoloaders (celui de Composer).
        if (substr($class, 0, 4) == 'Emc\\') {
            $class = str_replace('Emc\\', '', $class); // Retire le préfixe 'Emc\'
            $class = str_replace('\\', '/', $class);   // Convertit les '\' en '/' pour le chemin de fichier

            // L'ancienne ligne '$class = str_replace('Env', '', $class);' reste commentée.

            // Reconstruit le chemin complet du fichier.
            // EMC_PARENT_DIR est défini dans config.php et est "" ou "../".
            // 'Emc/' correspond au dossier du namespace Emc.
            $filePath = EMC_PARENT_DIR . 'Emc/' . $class . '.php';

            // Vérifier si le fichier existe avant de le charger pour éviter les erreurs.
            if (file_exists($filePath)) {
                require $filePath;
            }
        }
        // === FIN DE LA MODIFICATION CRUCIALE ===
    }
}

// Assurez-vous que l'autoloader est enregistré au démarrage, idéalement juste après la définition de la classe.
// La librairie l'appelle généralement d'un de ses points d'entrée, mais si elle ne le fait pas,
// cela pourrait causer des problèmes. Pour l'instant, faisons confiance à leur point d'entrée.
// Si cela ne marche toujours pas, nous pourrions ajouter un appel à Emc\Autoloader::register();
// quelque part dans votre code d'initialisation.

// NOTE IMPORTANTE : Ce spl_autoload_register que j'avais ajouté après la classe est dupliqué si register() est appelé.
// Laissez la librairie appeler register(). Ce n'est pas nécessaire de le mettre en global.
// Le code ci-dessus est la version la plus "propre" de la modification.