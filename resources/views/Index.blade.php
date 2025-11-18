<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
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
      <h2 class="text-2xl font-bold text-gray-800">Welcome back!</h2>
    </div>

    {{-- Début du formulaire Laravel --}}
    <form method="POST" action="{{ route('login.store') }}">
      @csrf {{-- Jeton CSRF obligatoire pour la sécurité --}}

      {{-- Affichage des erreurs générales ou spécifiques à l'email --}}
      @error('email')
          <p class="text-red-500 text-xs italic mb-2">{{ $message }}</p>
      @enderror
      {{-- Affichage des erreurs générales ou spécifiques au mot de passe --}}
      @error('password')
          <p class="text-red-500 text-xs italic mb-2">{{ $message }}</p>
      @enderror

      <div class="mb-4">
        <label for="email" class="sr-only">Email Address</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
          </span>
          {{-- Ajout de name="email" et value="{{ old('email') }}" --}}
          <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full pl-10 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Email Address" style="background-color: var(--secondary-color); color: white;">
        </div>
      </div>

      <div class="mb-6">
        <label for="password" class="sr-only">Password</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
          </span>
          {{-- Ajout de name="password" --}}
          <input type="password" id="password" name="password" class="w-full pl-10 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Password" style="background-color: var(--secondary-color); color: white;">
        </div>
      </div>

      <div class="flex items-center justify-between mb-6 text-sm">
        <div class="flex items-center">
          {{-- Ajout de name="remember_me" --}}
          <input type="checkbox" id="remember_me" name="remember_me" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" style="color: var(--primary-color);">
          <label for="remember_me" class="ml-2 block text-gray-700">Remember me</label>
        </div>
        <a href="#" class="font-medium" style="color: var(--primary-color);">Forgot Password?</a>
      </div>

      <div>
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-lg font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" style="background-color: var(--primary-color);">
          Log In
        </button>
      </div>
    </form>
    {{-- Fin du formulaire Laravel --}}

    <div class="mt-6 text-center text-sm">
      <p class="text-gray-700">Don't have an account yet? <a href="{{ route('register') }}" class="font-medium" style="color: var(--primary-color);">Sign Up</a></p>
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