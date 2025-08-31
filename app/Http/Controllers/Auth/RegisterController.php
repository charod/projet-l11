<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {//validert formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'username' => $request->username,
            'phone' => $request->phone,
        ]);

        // Vous pouvez également connecter l'utilisateur après l'inscription
        auth()->login($user);
        return redirect()->route('users.index');
    }

    public function index()
    {
      $users=User::All();
      $users = User::paginate(10); // pagination a 10 user
      return view('users.index', compact('users'));

    }
    public function edit($id)
    {//affichage du form edit
        $user=User::findorFail($id);
        return view('users.edit', compact('user'));
    }
 public function update(Request $request, $id)
 {//fvaliddr mon formulaire
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' .$id,
        'password' => 'required|string|min:8|confirmed',
        'username' => 'required|string|max:255|unique:users,username,' .$id,
        'phone' => 'nullable|string|max:20',
    ]);
    //recuperation dans bd
    $user = User::findOrFail($id);
    
    $user->name = $request->name;
    $user->email = $request->email;
    $user->username = $request->username;
    $user->phone = $request->phone;

    // Mettre à jour le mot de passe si fourni
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    // Sauvegarder les modifications
    $user->save();

    // Rediriger avec un message de succès
    return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    
 }
 public function delete($id)
 {
    $user=User::findOrFail($id);
    $user->delete();
    return redirect()->route('users.index')->with('sucess','cet utilisateur a été supprimé avec succès');   
 }
}