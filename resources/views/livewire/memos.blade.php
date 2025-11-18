<div class="p-6 bg-gray-100 min-h-screen"> 
    <h1 class="text-3xl font-bold mb-4">MEMO RANDUMS</h1>
    <p class="text-gray-600 mb-6">Manage your memo randums.</p>

    <div class="flex space-x-4 mb-6 border-b border-gray-200">
        <button
            class="pb-3 px-4 text-lg font-medium {{ $activeTab === 'incoming' ? 'border-b-2 border-yellow-500 text-orange-600' : 'text-gray-500 hover:text-gray-700' }}"
            wire:click="selectTab('incoming')"
        >
            Mémos Entrants
            
            <span class="ml-2 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">3</span>
        </button>

        <button
            class="pb-3 px-4 text-lg font-medium {{ $activeTab === 'drafted' ? 'border-b-2 border-yellow-500 text-orange-600' : 'text-gray-500 hover:text-gray-700' }}"
            wire:click="selectTab('drafted')"
        >
            Mes Mémos 

            <span class="ml-2 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">2</span>
        </button>

        <button
            class="pb-3 px-4 text-lg font-medium {{ $activeTab === 'sent' ? 'border-b-2 border-yellow-500 text-orange-600' : 'text-gray-500 hover:text-gray-700' }}"
            wire:click="selectTab('sent')"
        >
            Mémos Envoyés
            <span class="ml-2 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">2</span>
        </button>
    </div>

    <div class="flex justify-end mb-4 space-x-2">
        <button
            class="bg-yellow-400 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded flex items-center"
            wire:click="openCreateForm" {{-- Appel à la méthode pour ouvrir le modal --}}
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            New Memo
        </button>
        <button class="border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold py-2 px-4 rounded">
            Filter
        </button>
    </div>

    {{-- Contenu des onglets --}}
    <div class="mt-8">
        @if ($activeTab === 'incoming')
            <livewire:incoming-memos />
        @elseif ($activeTab === 'drafted')
            <livewire:drafted-memos />
        @elseif ($activeTab === 'sent')
            <livewire:sent-memos>
        @endif
    </div>


    {{-- Le modal pour le formulaire de création de mémo --}}
    @if ($showCreateFormModal)
        <livewire:create-memo-form @close-modal="closeCreateForm" /> {{-- Écoute l'événement 'close-modal' --}}
    @endif

    

</div>