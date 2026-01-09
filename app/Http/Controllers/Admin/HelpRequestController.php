<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelpRequestResponse;
use Exception;

class HelpRequestController extends Controller
{
    public function index()
    {
        $requests = HelpRequest::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.help_requests.index', compact('requests'));
    }

    // Changement ici : $request devient $helpRequest
    public function show(HelpRequest $helpRequest)
    {
        return view('admin.help_requests.show', compact('helpRequest'));
    }

    public function respond(Request $request, HelpRequest $helpRequest)
    {
        $request->validate([
            'response' => 'required|string|min:10',
        ]);

        $helpRequest->admin_response = $request->response;
        $helpRequest->status = 'closed';
        $helpRequest->save();

        try {
            Mail::to($helpRequest->email)->send(new HelpRequestResponse($helpRequest));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Réponse enregistrée, mais l\'e-mail n\'a pas pu être envoyé.');
        }

        return redirect()->route('admin.help_requests.index')->with('success', 'La réponse a été envoyée avec succès.');
    }
}