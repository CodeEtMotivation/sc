<div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full" style="display: {{ $showReplyModal ? 'block' : 'none' }}; z-index: 100;">
    <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-lg rounded-md bg-white">
        <h3 class="text-xl leading-6 font-medium text-gray-900 mb-4">Répondre au Mémo</h3>
        @if ($memo)
            <p class="mb-4">Vous répondez au mémo de: <strong class="text-blue-700">{{ $memo->from }}</strong> (Sujet: <span class="font-semibold">{{ $memo->subject }}</span>)</p>
            <form wire:submit.prevent="sendReply">
                <textarea wire:model="replyContent" class="mt-2 w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" rows="8" placeholder="Écrivez votre réponse ici..."></textarea>
                @error('replyContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" wire:click="closeReplyModal" class="px-5 py-2.5 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400">Annuler</button>
                    <button type="submit" class="px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">Envoyer la réponse</button>
                </div>
            </form>
        @else
            <p class="text-center text-gray-600">Chargement des détails du mémo de réponse...</p>
        @endif
    </div>
</div>