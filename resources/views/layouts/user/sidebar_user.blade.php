 <!-- Sidebar -->
 <div id="sidebar">
     <div class="sidebar-brand">
         <i class="bi bi-speedometer2"></i> Dashboard
     </div>
     <nav class="nav flex-column p-3">
         <a class="nav-link {{ Request::routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}"
             wire:navigate><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
         <a class="nav-link {{ Request::routeIs('user.entreprise') ? 'active' : '' }}"
             href="{{ route('user.entreprise') }}" wire:navigate><i class="bi bi-gear me-2"></i> Paramètres</a>
         <a class="nav-link {{ Request::routeIs('user.product.*') ? 'active' : '' }}"
             href="{{ route('user.product.index') }}" wire:navigate><i class="bi bi-cart me-2"></i> Produits</a>
         <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> Utilisateurs</a>
         <a class="nav-link" href="#"><i class="bi bi-file-text me-2"></i> Rapports</a>

         <a class="nav-link" href="#"><i class="bi bi-envelope me-2"></i> Messages</a>
         <a class="nav-link" href="#"><i class="bi bi-bell me-2"></i> Notifications</a>
     </nav>
 </div>
