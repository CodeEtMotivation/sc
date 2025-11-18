<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     */
    public function create(): View
    {
        return view('Register');
    }

    /**
     * Gérer la requête d'inscription.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'statut' => ['required', 'string', 'max:255'], // Ajouté et adapté
            'function' => ['required', 'string', 'max:255'], // Ajouté et adapté
        ]);

       

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'statut' => $request->statut,           // Ajouté
            'function' => $request->function,         // Ajouté
            'id_higher_level' => $request->id_higher_level, // Ajouté
            'entity_id' => $request->entity_id, // Ajouté
        ]);

        Auth::login($user); // Connecte l'utilisateur après l'inscription

        return redirect()->intended('/dashboard'); // Redirige vers le dashboard après connexion
    }
}