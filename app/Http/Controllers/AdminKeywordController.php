<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BlockedAttempt;
use App\Models\ForbiddenKeyword;
use Illuminate\Http\Request;

class AdminKeywordController extends Controller
{
 public function store(Request $request) {
    $request->validate(['phrase' => 'required|string|unique:forbidden_keywords,phrase']);
    ForbiddenKeyword::create($request->all());
    return back()->with('success', 'Phrase ajoutée !');
}

public function destroy(ForbiddenKeyword $keyword) {
    $keyword->delete();
    return back()->with('success', 'Phrase supprimée !');
}
public function index() 
    {
        $keywords = ForbiddenKeyword::all(); 
        return view('admin.keywords', compact('keywords'));
    }
public function logs() {
    $logs = BlockedAttempt::with('user')->latest()->paginate(20);
    return view('admin.logs_blocked', compact('logs'));
}
}
