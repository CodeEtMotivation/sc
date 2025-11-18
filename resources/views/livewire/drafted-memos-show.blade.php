
<div class="font-sans text-gray-800 text-sm">

    <!-- Commercial Bank Header with Logo -->
    <div class="text-center mb-6"> {{-- Utilisez text-center sur le parent pour centrer son contenu en ligne/inline-block, ou flex et justify-center si l'enfant est un flex item --}}
        <img src="{{ asset('images/cbc.png') }}" alt="Commercial Bank Logo" class="h-10 mx-auto block">
    </div>

                    <!-- Direction de la Gestion des Risques -->
    <div class="text-center text-sm font-semibold mb-6">
         {{$entityName}}
    </div>

                    <!-- MEMORANDUM Title -->
    <div class="text-center text-xl font-bold uppercase mb-8">
         MEMORANDUM 
    </div>

    <!-- Objet -->
    <div class="mb-6">
        <p><strong class="font-semibold">Objet : {{$object}} {{$entity}}</strong> </p>
    </div>

    <!-- Author -->
    <div class="mb-6">
        <p><strong class="font-semibold">Auteur : {{$author}}</strong> </p>
    </div>

    <!-- Date -->
    <div class="mb-6">
        <p><strong class="font-semibold">Date : {{$date}}</strong> </p>
    </div>

    <!-- Main Content -->
    <div class="prose max-w-none text-gray-700 leading-relaxed text-sm break-words">
        {{$content}}
    </div>

    <!-- Signatures (Placeholder for now, based on PDF structure) -->
    <div class="flex justify-between items-end mt-12 text-xs">
            <div class="w-1/2">
                <p class="font-semibold"></p>
                <p></p>
                <p>Commercial Bank</p>
            </div>
            <div class="w-1/2 text-right">
                <p class="font-semibold"></p>
                <p></p>
                <p>Commercial Bank</p>
                <p class="mt-4"></p>
            </div>
    </div>

</div>