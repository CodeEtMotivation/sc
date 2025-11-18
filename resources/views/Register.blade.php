<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire</title>
    @livewireStyles {{-- Si tu utilises Livewire --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class="min-h-screen flex items-center justify-center bg-gray-100 p-4" style="background-color: var(--secondary-color);">
  <div class="max-w-md w-full p-8 bg-white rounded-lg shadow-lg" style="background-color: #f0f0f0; border-radius: 15px;">
    <div class="text-center mb-6">
      <!-- Placeholder pour le logo -->
      <div class="w-24 h-24 mx-auto mb-4 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold text-2xl" style="background-color: var(--primary-color);">
        <!-- Remplacez ceci par votre balise <img> pour le logo -->
        LOGO
      </div>
      <h2 class="text-2xl font-bold text-gray-800">Créer un compte</h2>
    </div>

    {{-- Début du formulaire Laravel --}}
    <form method="POST" action="{{ route('register.store') }}">
      @csrf {{-- Jeton CSRF obligatoire pour la sécurité --}}

      <div class="mb-4">
        <label for="first_name" class="sr-only">Prénom</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Prénom" style="background-color: var(--secondary-color); color: white;" required autofocus>
        @error('first_name')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="last_name" class="sr-only">Nom</label>
        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nom" style="background-color: var(--secondary-color); color: white;" required>
        @error('last_name')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="email" class="sr-only">Adresse Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Adresse Email" style="background-color: var(--secondary-color); color: white;" required>
        @error('email')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="password" class="sr-only">Mot de passe</label>
        <input type="password" id="password" name="password" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mot de passe" style="background-color: var(--secondary-color); color: white;" required>
        @error('password')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="password_confirmation" class="sr-only">Confirmer le mot de passe</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Confirmer le mot de passe" style="background-color: var(--secondary-color); color: white;" required>
      </div>

      {{-- Champs supplémentaires pour ta table users --}}
      <div class="mb-4">
        <label for="statut" class="sr-only">Statut</label>
        <select id="statut" name="statut" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: var(--secondary-color); color: white;" required>
            <option value="" disabled selected>Sélectionner le statut</option>
            <option value="Actif" {{ old('statut') == 'Actif' ? 'selected' : '' }}>Actif</option>
            <option value="Inactif" {{ old('statut') == 'Inactif' ? 'selected' : '' }}>Inactif</option>
            {{-- Ajoutez d'autres options de statut si nécessaire --}}
        </select>
        @error('statut')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="function" class="sr-only">Fonction</label>
        <input type="text" id="function" name="function" value="{{ old('function') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Fonction" style="background-color: var(--secondary-color); color: white;" required>
        @error('function')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="higher_level" class="sr-only">Niveau Hiérarchique</label>
        <input type="text" id="higher_level" name="id_higher_level" value="{{ old('higher_level') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Niveau Hiérarchique" style="background-color: var(--secondary-color); color: white;" required>
        @error('higher_level')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="higher_level" class="sr-only">Entity</label>
        <input type="text" id="higher_level" name="entity_id" value="{{ old('higher_level') }}" class="w-full pl-4 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Niveau Hiérarchique" style="background-color: var(--secondary-color); color: white;" required>
        @error('higher_level')
            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-lg font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" style="background-color: var(--primary-color);">
          S'inscrire
        </button>
      </div>
    </form>
    {{-- Fin du formulaire Laravel --}}

    <div class="mt-6 text-center text-sm">
      <p class="text-gray-700">Tu as déjà un compte ? <a href="{{ route('login') }}" class="font-medium" style="color: var(--primary-color);">Connecte-toi ici</a></p>
    </div>
  </div>
</div>

<style>
  :root {
    --primary-color: #b8962f;          /* Or/Jaune foncé du logo */
    --secondary-color: #5c5c5c;         /* Gris foncé du logo */
  }
</style>

@livewireScripts
</body>
</html>