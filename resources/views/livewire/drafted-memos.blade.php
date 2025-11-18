<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    
    @foreach($allMemosAuth as $memo)

           <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 flex flex-col justify-between relative overflow-hidden">
                <!-- Votre design de papier mémo et info expéditeur/auteur -->
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-100 opacity-50 transform rotate-45 translate-x-12 -translate-y-12 flex items-center justify-center">
                    <svg class="w-12 h-12 text-blue-400 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>

                <div>
                    <div class="flex items-center text-gray-700 mb-2">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-medium">Memo {{ $memo->id }}</span>
                    </div>

                    <div class="flex items-center text-gray-700 mb-2">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-sm font-medium">Author: <span class="font-semibold">{{ $memo->user->first_name }} {{ $memo->user->last_name }}</span></span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-800 mt-4 mb-2 truncate">{{ $memo->object }}</h3>
                </div>

                <div class="flex justify-between items-center mt-4">
                    <div class="flex items-center text-gray-500 text-sm">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Date: {{ $memo->created_at->format('d-m-Y') }} 
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex space-x-2">
                        <button wire:click="openDraftedShow" class="p-2 rounded-full bg-blue-100 text-blue-600 hover:bg-blue-200 transition duration-150 ease-in-out" title="Voir les détails">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    
                        <button wire:click="openDraftedEdit" class="p-2 rounded-full bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition duration-150 ease-in-out" title="Modifier">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        <button wire:click="$dispatch('sendMemo', { memoId: {{ $memo->id }} })" class="p-2 rounded-full bg-purple-100 text-purple-600 hover:bg-purple-200 transition duration-150 ease-in-out" title="Envoyer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                        <button wire:click="openDraftedDel" class="p-2 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition duration-150 ease-in-out" title="Suprimer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

    @endforeach

    {{-- Le modal pour le formulaire de création de mémo --}}
    @if ($showDraftedMemoModal)

    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
        <div class="relative mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white flex flex-col mt-5000 max-h-[70vh]">
            {{-- Bouton de fermeture du modal --}}
            <div class="text-right">
                <button wire:click="closeDraftedShow" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
            </div>
            {{-- Contenu du modal (maintenant avec défilement) --}}
            <div class="overflow-y-auto flex-grow">
                <livewire:drafted-memos-show :object="$memo->object" :content="$memo->content" :date="$memo->created_at->format('d-m-Y')"  :author="$memo->user->last_name" :entity="$memo->user->entity_id"/>
            </div>
        </div>
    </div>
        
    @endif

    @if ($editDraftedMemoModal)

        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="relative mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white flex flex-col mt-5000 max-h-[70vh]">
                {{-- Bouton de fermeture du modal --}}
                <div class="text-right">
                    <button wire:click="closeDraftedEdit" class="bg-red text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>
                {{-- Contenu du modal (maintenant avec défilement) --}}
                <div class="overflow-y-auto flex-grow">
                    <livewire:drafted-memos-edit :object="$memo->object" :content="$memo->content"  :author="$memo->user->last_name" :id="$memo->id"/>
                </div>
            </div>
        </div>
    
    @endif

    @if ($delDraftedMemoModal)

        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="relative mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white flex flex-col mt-5000 max-h-[70vh]">
                {{-- Bouton de fermeture du modal --}}
                <div class="text-right">
                    <button wire:click="closeDraftedDel" class="bg-red text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>
                {{-- Contenu du modal (maintenant avec défilement) --}}
                <div class="overflow-y-auto flex-grow">
                    <livewire:drafted-memos-del  :id="$memo->id"/>
                </div>
            </div>
        </div>
    
    @endif
   
            
    
        <!-- p class="col-span-full text-gray-600 text-center py-8">No incoming memos found.</p-->
   
</div>