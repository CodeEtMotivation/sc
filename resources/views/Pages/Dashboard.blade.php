@include('layouts.head')


        {{-- 1. La Sidebar --}}
        <livewire:sidebar :user="Auth::user()">
        {{-- 2. Le conteneur principal pour la Navbar et le Contenu --}}
        <livewire:topbar :user="Auth::user()">
            




@include('layouts.foot')


