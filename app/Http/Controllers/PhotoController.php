<?php
namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{public function destroy($id)
    {
        $photo = Photo::findOrFail($id);  // Récupérer la photo par son ID
        
        // Supprimer la photo du stockage
        Storage::disk('public')->delete($photo->url);
        
        // Supprimer l'entrée en base de données
        $photo->delete();
    
        // Retourner une réponse JSON
        return response()->json(['success' => true]);
    }
}