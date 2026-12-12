<!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar" >
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
      <img src="{{ asset('assetsAdmin/images/niscala.png') }}" alt="Logo Niscala Royal"
      style="width: 75px; height: 75px; object-fit: contain;"> 
      <span>Admin Niscala Royal</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
      <!-- Group: Menu -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <!-- dashboard -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview" title="Overview">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>

        <!-- data paket -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.paket.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}"
              id="menu-paket" title="Data Paket">
                <i class="bi bi-gem"></i>
                <span>Data Paket</span>
            </a>
          </li>
        </ul>

        <!-- data kategori -->
        @if (Route::has('admin.kategori.index'))
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.kategori.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
              id="menu-kategori" title="Data Kategori">
                <i class="bi bi-tags"></i>
                <span>Data Kategori</span>
            </a>
          </li>
        </ul>
        @endif

        <!-- data pemesanan -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.booking.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}"
              id="menu-booking" title="Data Pemesanan">
                <i class="bi bi-calendar-check"></i>
                <span>Data Pemesanan</span>
            </a>
          </li>
        </ul>

        <!-- data pengguna -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.users.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
              id="menu-users" title="Data Pengguna">
                <i class="bi bi-people"></i>
                <span>Data Pengguna</span>
            </a>
          </li>
        </ul>

      </div>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
      <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img"
        onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
      <div class="sidebar-profile-info">
  <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
  <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
</div>
    </div>
  </div>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->