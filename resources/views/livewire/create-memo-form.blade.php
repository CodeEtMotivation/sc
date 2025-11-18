<div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex justify-center items-center" x-data="{ open: @entangle('showCreateFormModal').defer }">
    <div
        class="relative p-8 mt-20 bg-white w-full max-w-2xl mx-auto rounded-lg shadow-xl"
        @click.away="close()" {{-- Ferme le modal si on clique à extérieur --}}
    >

            <h1 class="text-3xl font-bold text-center">REDIGER UN MEMO</h1>
            <br>

    {{-- Début du formulaire Laravel pour la création de mémo --}}


            <form method="POST" action="{{route('memos.store')}}">

                @csrf {{-- Jeton CSRF obligatoire pour la sécurité --}}

                {{-- Affichage des erreurs générales ou spécifiques aux champs du mémo --}}
                @error('object')
                    <p class="text-red-500 text-xs italic mb-2">{{ $message }}</p>
                @enderror
                @error('date')
                    <p class="text-red-500 text-xs italic mb-2">{{ $message }}</p>
                @enderror
                @error('content')
                    <p class="text-red-500 text-xs italic mb-2">{{ $message }}</p>
                @enderror
                {{-- Vous pouvez ajouter d'autres @error pour d'autres champs si nécessaire, comme 'user_id' si vous le gériez directement ici --}}

                <div class="mb-4">
                    <label for="object" class="sr-only">Objet du Mémo</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            {{-- Icône pour l'objet --}}
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M17 16l4.243-4.243a2 2 0 000-2.828L18.828 7.757a2 2 0 00-2.828 0L12 13.757m-6 4a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                        </span>
                        <input type="text" id="object" name="object" value="{{ old('object') }}"
                            class="w-full pl-10 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Objet du Mémo" style="background-color: var(--secondary-color); color: white;">
                    </div>
                </div>

               

                <div class="mb-6">
                    <label for="content" class="sr-only">Contenu du Mémo</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pt-2">
                            {{-- Icône pour le contenu (alignée en haut pour un textarea) --}}
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </span>
                        <textarea id="content" name="content" rows="6"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Contenu du Mémo..." style="background-color: var(--secondary-color); color: white;">{{ old('content') }}</textarea>
                    </div>
                </div>

                {{-- Note: Le 'user_id' devrait être automatiquement renseigné par le contrôleur à partir de l'utilisateur authentifié, pas via un champ de formulaire. --}}

                <div class="flex justify-end space-x-4">
                <button type="button" wire:click="close"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Annuler
                </button>
                <button type="submit"
                        class="bg-yellow-400 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Envoyer
                </button>
            </div>

            </form>


    {{-- Fin du formulaire Laravel --}}


    </div>
</div>