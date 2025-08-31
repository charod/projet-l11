<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Category;
use App\Models\Article;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth;
class ArticleController extends Controller
{
    public function create()
    {
        $cities = City::all();
        $categories = Category::all();
        return view('articles.create', compact('cities', 'categories'));
    }
    public function store(Request $request)
    {
        // Validation des données
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'city_id' => 'required|exists:cities,id', // Validation de l'ID de la ville
            'category_id' => 'required|exists:categories,id',
            'photos' => 'required|array|max:3', // Maximum 3 photos
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);
    
        $validatedData['user_id'] = auth()->id();
    
        // Enregistrer l'article
        $article = Article::create($validatedData);
    
        // Enregistrer les photos dans la table `photos`
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if (!$photo->isValid()) {
                    return back()->with('error', 'Une des photos est invalide.');
                }
    
                // Stocker la photo dans `storage/app/public/photos`
                $path = $photo->store('photos', 'public');
    
                // Créer l'entrée pour la photo dans la base de données
                Photo::create([
                    'url' => $path,
                    'article_id' => $article->id,
                ]);
            }
        }
    
        return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
    }
    
    public function index()
    {
        // Récupérer tous les articles avec leurs relations
        $articles = Article::with(['city', 'category', 'user', 'photos'])->get();

        return view('articles.index', compact('articles'));
    }
    public function show($id)
    {
        $article = Article::with('city', 'category')->findOrFail($id);
        return view('articles.show', compact('article'));
    }
    
    public function edit(Article $article)
    {
        $cities = City::all();
        $categories = Category::all();
        return view('articles.edit', compact('cities', 'categories', 'article'));
    }
    
    public function update(Request $request, Article $article)
    {
        // Validation des données
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'city_id' => 'required|exists:cities,id',
            'category_id' => 'required|exists:categories,id',
            'photos' => 'nullable|array|max:3', // Photos optionnelles
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);
    
        // Mettre à jour l'article
        $article->update([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'price' => $validatedData['price'],
            'city_id' => $validatedData['city_id'],
            'category_id' => $validatedData['category_id'],
        ]);
    
        // Suppression des anciennes photos si de nouvelles sont ajoutées
        if ($request->hasFile('photos')) {
            foreach ($article->photos as $photo) {
                // Supprimer l'ancienne photo du stockage
                Storage::disk('public')->delete($photo->url);
                // Supprimer l'entrée de la base de données
                $photo->delete();
            }
    
            // Enregistrement des nouvelles photos
            foreach ($request->file('photos') as $photo) {
                // Déplacer la photo vers le répertoire `public/photos` et obtenir le chemin
                $path = $photo->store('photos', 'public'); // Déplace le fichier et retourne le chemin
    
                // Sauvegarder la nouvelle photo dans la base de données
                Photo::create([
                    'url' => $path,
                    'article_id' => $article->id,
                ]);
            }
        }
    
        // Rediriger avec un message de succès
        return redirect()->route('articles.index')->with('success', 'Article mis à jour avec succès !');
        
    }
    
 public function destroy($id)
 {
    $article=Article::findOrFail($id);
    $article->delete();
    return redirect()->route('articles.index')->with('sucess','cet article a été supprimé avec succès');   
 }
}    