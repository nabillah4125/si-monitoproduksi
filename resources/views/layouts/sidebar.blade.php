<style>
/* ===== SIDEBAR ===== */
.app-container {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 250px;
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    position: fixed;
    height: 100vh;
    border-right: 1px solid #334155;
    overflow-y: auto;
}

.logo {
    padding: 25px;
    color: #fff;
    font-size: 1.4rem;
    font-weight: bold;
    border-bottom: 1px solid #334155;
    text-align: center;
}

.menu {
    padding: 20px 0;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    margin: 6px 15px;
    border-radius: 8px;
    color: #cbd5e1;
    text-decoration: none;
    transition: .3s;
}

.menu-link:hover,
.menu-link.active {
    background: rgba(59,130,246,.15);
    color: #fff;
}

.menu-icon {
    width: 24px;
    margin-right: 12px;
    text-align: center;
}
</style>

<aside class="sidebar">
    <div class="logo">
        <i class="fas fa-industry"></i> ProdMonitor
    </div>

    <div class="menu">

        <a href="{{ route('dashboard') }}"
           class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line menu-icon"></i> Dashboard
        </a>

        @if(auth()->check() && in_array(auth()->user()->role, ['admin','manager']))
            <a href="{{ route('produk.index') }}" class="menu-link">
                <i class="fas fa-box menu-icon"></i> Produk
            </a>
            <a href="{{ route('mesin.index') }}" class="menu-link">
                <i class="fas fa-cogs menu-icon"></i> Mesin
            </a>
            <a href="{{ route('shift.index') }}" class="menu-link">
                <i class="fas fa-clock menu-icon"></i> Shift
            </a>
            <a href="{{ route('defect.index') }}" class="menu-link">
                <i class="fas fa-bug menu-icon"></i> Defect
            </a>
        @endif

       
        @if(auth()->user()->role !== 'admin')
        
            <a href="{{ route('produksi.index') }}" class="menu-link">
                <i class="fas fa-industry menu-icon"></i> Produksi
            </a>
        @endif

    </div>
</aside>
