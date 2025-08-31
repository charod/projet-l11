<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $user = Auth::user();

        // Créer le ticket
        $ticket = Ticket::create([
            'user_id' => $user->id,
            'order_id' => $request->order_id,
            'subject' => $request->subject,
            'status' => 'open',
        ]);

        // Ajouter le premier message
        Message::create([
            'user_id' => $user->id,
            'ticket_id' => $ticket->id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Votre ticket a été créé avec succès.');
    }
}