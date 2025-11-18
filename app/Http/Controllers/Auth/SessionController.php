<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; // Ajouté
use Illuminate\View\View;

class SessionController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function create(): View
    {
        return view('index'); // Nous allons créer cette vue à partir de ton HTML
    }

    /**
     * Gérer la requête de connexion.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Tente d'authentifier l'utilisateur
        // C'est cette ligne qui effectue la vérification en base de données
        // Elle va chercher l'utilisateur par 'email' et comparer le 'password' fourni
        
        if (Auth::attempt($credentials, $request->boolean('remember_me'))) { // Utilise 'remember_me' de ta vue
            $request->session()->regenerate(); // Régénère la session pour éviter les attaques de fixation de session

            // Redirige vers le dashboard ou toute autre page après connexion réussie
            return redirect()->intended('/dashboard');
        }

        // Si l'authentification échoue
        throw ValidationException::withMessages([
            'email' => __('auth.failed'), // Message d'erreur par défaut de Laravel (tu peux le personnaliser dans resources/lang/fr/auth.php si tu as configuré les locales)
        ]);
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout(); // Déconnecte l'utilisateur

        $request->session()->invalidate(); // Invalide la session actuelle
        $request->session()->regenerateToken(); // Régénère le jeton CSRF

        return redirect('/'); // Redirige vers la page d'accueil après déconnexion
    }
}