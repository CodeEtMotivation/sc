<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memos; // Assurez-vous d'importer votre modèle Memo
use Illuminate\Support\Facades\Auth; // Pour accéder à l'utilisateur authentifié

class MemoController extends Controller
{
    /**
     * Store a newly created memo in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validation des données du formulaire
        $request->validate([
            'object' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // 2. Création du nouveau mémo
        $memo = new Memos();
        $memo->object = $request->object;
        $memo->content = $request->content;
        $memo->user_id = Auth::id(); // Associe le mémo à l'utilisateur actuellement connecté
        $memo->save();

        // 3. Redirection après succès avec un message flash
       
        // Ou vers une autre page, par exemple :
         return redirect()->route('dashboard')->with('success', 'Mémo créé avec succès !');
    }

    // Vous pouvez ajouter d'autres méthodes ici pour afficher, éditer, supprimer des mémos, etc.

    public function update(Request $request, Memos $memo)
    {
        $validatedData = $request->validate([
            'object' => 'required|string|max:255',
            'content' => 'required|string',
            // 'user_id' => 'required|exists:users,id', // Si vous le validez ici, mais il est souvent géré automatiquement
        ]);

        $memo->update($validatedData);

        // Rediriger après la mise à jour
        return redirect()->route('dashboard')->with('activeTab', 'memos');
    }

    public function delete($id)
    {
        $memos = Memos::find($id);

        $memos->delete();

        // Rediriger après la mise à jour
        return redirect()->route('dashboard')->with('activeTab', 'memos');
    }
}