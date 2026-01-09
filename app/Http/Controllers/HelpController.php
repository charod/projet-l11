<?php

namespace App\Http\Controllers;

use App\Mail\ConfirmHelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelpRequestResponse;
use App\Models\HelpRequest; // <-- Ajout de l'importation du modèle
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    /**
     * Affiche la page du centre d'aide avec le formulaire.
     *
     * @return \Illuminate\View\View
     */
    public function showHelpCenter()
    {
        return view('help.help-center');
    }

    /**
     * Traite la soumission du formulaire d'aide.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submitForm(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
           
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'email' => 'required|email|max:255',
        ]);

   // Création d'une nouvelle instance du modèle HelpRequest
        $helpRequest = new HelpRequest();
        $helpRequest->email = $request->email;
        $helpRequest->subject = $request->subject;
        $helpRequest->message = $request->message;
        $helpRequest->status = 'pending';

        // Association de l'ID et du nom de l'utilisateur si authentifié
        if (Auth::check()) {
            $helpRequest->user_id = Auth::id();
            $helpRequest->name = Auth::user()->name;
        }
        
        $helpRequest->save();

        try {
            // Envoi de l'e-mail de confirmation à l'utilisateur
            Mail::to($helpRequest->email)->send(new ConfirmHelpRequest($helpRequest));
            
            // Envoi de l'e-mail à l'administrateur
            Mail::to('votre-email@exemple.com')->send(new HelpRequestResponse($helpRequest));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer plus tard.');
        }

        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}