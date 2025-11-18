<div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full" style="display: {{ $editModal ? 'block' : 'none' }};">
    <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-lg rounded-md bg-white print:shadow-none print:top-0 print:left-0 print:m-0 print:w-full print:h-full">
        <!-- En-tête du modal / document -->
        <div class="flex justify-between items-center pb-3 border-b border-gray-200 print:hidden">
            <h3 class="text-xl leading-6 font-medium text-gray-900">Détails du Mémo</h3>
            <div class="flex space-x-2">
                {{-- Bouton Imprimer / Télécharger --}}
                <button onclick="window.print()" class="px-4 py-2 bg-purple-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Imprimer / PDF
                </button>

                <button wire:click="closeModal" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    <svg class="h-6 w-6 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Fermer
                </button>
            </div>
        </div>

        <!-- Corps du document (mise en page Word) -->
        <div class="mt-4 p-6 bg-white border border-gray-300 min-h-[500px] print:border-none print:p-0">
            @if ($memo)
                <div class="font-sans text-gray-800 text-sm">

                    <!-- Commercial Bank Header with Logo -->
                    <div class="text-center mb-6"> {{-- Utilisez text-center sur le parent pour centrer son contenu en ligne/inline-block, ou flex et justify-center si l'enfant est un flex item --}}
                        <img src="{{ asset('images/cbc.png') }}" alt="Commercial Bank Logo" class="h-10 mx-auto block">
                    </div>

                    <!-- Direction de la Gestion des Risques -->
                    <div class="text-center text-sm font-semibold mb-6">
                        DIRECTION DE LA GESTION DES RISQUES
                    </div>

                    <!-- MEMORANDUM Title -->
                    <div class="text-center text-xl font-bold uppercase mb-8">
                        MEMORANDUM
                    </div>

                    <!-- Prière de & Destinataires - Reconstructed as a table -->
                    <div class="flex justify-between mb-0">
                        <p class="font-semibold w-1/2 text-left">Prière de :</p>
                        <p class="font-semibold w-1/2 text-right">Destinataires :</p>
                    </div>
                    <table class="w-full text-sm border-collapse mb-6">
                        <tbody>
                            <tr>
                                <td class="border border-gray-400 p-0 w-1/2">
                                    <table class="w-full border-collapse">
                                        <tbody>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300"><input type="checkbox" @checked($memo->priere_faire_necessaire ?? false) class="mr-2">Faire le nécessaire</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300"><input type="checkbox" @checked($memo->priere_prendre_connaissance ?? false) class="mr-2">Prendre connaissance</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300"><input type="checkbox" @checked($memo->priere_prendre_position ?? false) class="mr-2">Prendre position</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1"><input type="checkbox" @checked($memo->priere_decider ?? false) class="mr-2">Décider</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                                <td class="border border-gray-400 p-0 w-1/2">
                                    <table class="w-full border-collapse">
                                        <tbody>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300 text-right">Toutes les Directions</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300 text-right">Toutes les Directions</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300 text-right">Toutes les Directions</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-1 border-b border-gray-300 text-right">Toutes les Directions</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Tableau d'informations (Date, N°, Emetteur, Service) -->
                    <table class="w-full text-sm border-collapse mb-8">
                        <tbody>
                            <tr>
                                <td class="border border-gray-400 p-2 w-1/4 bg-gray-100 font-semibold">Date :</td>
                                <td class="border border-gray-400 p-2 w-1/4">{{ \Carbon\Carbon::parse($memo->date)->format('d.m.Y') }}</td>
                                <td class="border border-gray-400 p-2 w-1/4 bg-gray-100 font-semibold">N° :</td>
                                <td class="border border-gray-400 p-2 w-1/4">{{ $memo->reference ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-400 p-2 w-1/4 bg-gray-100 font-semibold">Emetteur :</td>
                                <td class="border border-gray-400 p-2 w-1/4">{{ $memo->emetteur ?? 'N/A' }}</td>
                                <td class="border border-gray-400 p-2 w-1/4 bg-gray-100 font-semibold">Service :</td>
                                <td class="border border-gray-400 p-2 w-1/4">{{ $memo->service ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Objet -->
                    <div class="mb-6">
                        <p><strong class="font-semibold">Objet :</strong> {{ $memo->objet ?? 'N/A' }}</p>
                    </div>

                    <!-- Concerne -->
                    <div class="mb-6">
                        <p><strong class="font-semibold">Concerne :</strong> {{ $memo->concerne ?? 'N/A' }}</p>
                    </div>

                    <!-- Main Content -->
                    <div class="prose max-w-none text-gray-700 leading-relaxed text-sm">
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                       Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eos distinctio accusamus laudantium cupiditate adipisci quis. Nihil consectetur deleniti quia adipisci similique dolores, vero veniam illo dicta molestias, at sapiente?
                    </div>

                    <!-- Signatures (Placeholder for now, based on PDF structure) -->
                    <div class="flex justify-between items-end mt-12 text-xs">
                        <div class="w-1/2">
                            <p class="font-semibold">{{ $memo->sender_name ?? 'N/A' }}</p>
                            <p>{{ $memo->sender_title ?? 'N/A' }}</p>
                            <p>Commercial Bank</p>
                        </div>
                        <div class="w-1/2 text-right">
                            <p class="font-semibold">{{ $memo->recipient_name ?? 'N/A' }}</p>
                            <p>{{ $memo->recipient_title ?? 'N/A' }}</p>
                            <p>Commercial Bank</p>
                            <p class="mt-4">{{ $memo->document_id ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-center text-gray-600">Chargement des détails du mémo ou mémo introuvable.</p>
            @endif
        </div>
    </div>
</div>