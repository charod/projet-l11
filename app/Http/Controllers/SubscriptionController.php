<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\UserPremium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
 public function index()
{
    $user = Auth::user();

    // Correction : On ajoute ->where('user_id', $user->id)
    $activeAd = Advertisement::where('user_id', $user->id)
        ->where('is_active', true)
        ->where('expires_at', '>', now())
        ->first();

    $userPremium = UserPremium::where('user_id', $user->id)
        ->where('featured_until', '>', now())
        ->first();

    return view('subscriptions.index', compact('activeAd', 'userPremium'));
}
  
}