<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-area">
            <i class="fas fa-cube logo-icon"></i>
            <span class="logo-text">GDMC</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="menu-section">
            <span class="section-title">Main Menu</span>
            <ul>
                {{-- Ajout de la classe 'active' si $activeTab est 'dashboard' --}}
                <li class="{{ $activeTab == 'dashboard' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('dashboard')" id="nav-dashboard">
                        <i class="fas fa-th-large"></i> <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                {{-- Ajout de la classe 'active' si $activeTab est 'overview' --}}
                <li class="{{ $activeTab == 'memos' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('memos')" id="nav-overview">
                        <i class="fas fa-file-alt"></i> <span class="nav-text">Mémos</span>
                    </a>
                </li>
                {{-- Ajout de la classe 'active' si $activeTab est 'analytic' --}}
                <li class="{{ $activeTab == 'analytic' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('analytic')" id="nav-analytic">
                        <i class="fas fa-envelope"></i> <span class="nav-text">Courriers</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <span class="section-title">General</span>
            <ul>
                {{-- Modifiez ici aussi pour refléter les bonnes valeurs pour selectTab --}}
             
                <li class="{{ $activeTab == 'groups' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('groups')" id="nav-groups">
                        <i class="fas fa-users"></i> <span class="nav-text">Groups</span>
                    </a>
                </li>
                <li class="{{ $activeTab == 'reports' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('reports')" id="nav-reports">
                        <i class="fas fa-flag"></i> <span class="nav-text">Reports</span>
                    </a>
                </li>
                 {{-- J'ajoute quelques éléments pour simuler un contenu long et voir le scroll --}}
                <li class="{{ $activeTab == 'tasks' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('tasks')" id="nav-tasks">
                        <i class="fas fa-tasks"></i> <span class="nav-text">Tasks</span>
                    </a>
                </li>
                <li class="{{ $activeTab == 'calendar' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('calendar')" id="nav-calendar">
                        <i class="fas fa-calendar-alt"></i> <span class="nav-text">Calendar</span>
                    </a>
                </li>
                <li class="{{ $activeTab == 'documents' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('documents')" id="nav-documents">
                        <i class="fas fa-copy"></i> <span class="nav-text">Documents</span>
                    </a>
                </li>
                <li class="{{ $activeTab == 'notifications' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('notifications')" id="nav-notifications">
                        <i class="fas fa-bell"></i> <span class="nav-text">Notifications</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <span class="section-title">Account</span>
            <ul>
                <li class="{{ $activeTab == 'profile' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('profile')" id="nav-profile">
                        <i class="fas fa-user-circle"></i> <span class="nav-text">Profile</span>
                    </a>
                </li>
                <li class="{{ $activeTab == 'settings' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('settings')" id="nav-settings">
                        <i class="fas fa-cog"></i> <span class="nav-text">Settings</span>
                    </a>
                </li>
                 {{-- Ajout pour le scroll --}}
                <li class="{{ $activeTab == 'logout' ? 'active' : '' }}">
                    <a href="#" wire:click="selectTab('logout')" id="nav-logout">
                        <i class="fas fa-sign-out-alt"></i> <span class="nav-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <img src="{{ asset('images/logo_profil.png') }}" alt="User Avatar" class="user-avatar">
            <div class="user-details">
                <span class="user-name">{{ $user->first_name }} {{ $user->last_name }}</span>
                <span class="user-role">{{ $user->function }}</span>
            </div>
        </div>
    </div>
</aside>