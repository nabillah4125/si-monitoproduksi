<style>
/* ================= RESET ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f7fb;
}

/* ================= LAYOUT ================= */
.app-container {
    display: flex;
    min-height: 100vh;
}

/* ================= SIDEBAR ================= */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    border-right: 1px solid #334155;
    z-index: 1000;
}

/* ================= MAIN CONTENT ================= */
.main-content {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-height: 100vh;
    background: #f5f7fb;
}

/* ================= NAVBAR (FIXED) ================= */
.navbar {
    position: fixed;          /* PENTING */
    top: 0;
    left: 250px;              /* SEJAJAR SIDEBAR */
    right: 0;
    height: 70px;

    background: #1e293b;
    color: #fff;
    padding: 0 30px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    z-index: 999;
    box-shadow: 0 2px 10px rgba(0,0,0,0.25);
}

/* ================= CONTENT ================= */
.content {
    padding: 30px;
    padding-top: 100px;       /* BIAR GA KETIBAN NAVBAR */
}

/* ================= USER MENU ================= */
.user-menu {
    position: relative;
    cursor: pointer;
}

.user-dropdown {
    position: absolute;
    right: 0;
    top: 120%;
    background: #0f172a;
    width: 180px;
    padding: 12px;
    border-radius: 8px;
    display: none;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.user-dropdown.active {
    display: block;
}

.logout-btn {
    width: 100%;
    padding: 8px;
    margin-top: 10px;
    background: #dc2626;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {

    .sidebar {
        width: 70px;
    }

    .main-content {
        margin-left: 70px;
        width: calc(100% - 70px);
    }

    .navbar {
        left: 70px;
    }
}

</style>

<!-- ===== NAVBAR ===== -->
<div class="navbar">

    <!-- LEFT -->
    <div class="nav-left">
        <h3>@yield('title','Dashboard')</h3>

        <div class="nav-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Cari data...">
        </div>
    </div>

    <!-- RIGHT -->
    <div class="nav-right">

        <!-- NOTIFICATION -->
        <div class="nav-icon">
            <i class="fas fa-bell"></i>
            <span>3</span>
        </div>

        <!-- MESSAGE -->
        <div class="nav-icon">
            <i class="fas fa-envelope"></i>
            <span>1</span>
        </div>

        <!-- TIME -->
        <div class="nav-time" id="navTime"></div>

        <!-- USER -->
        <div class="user-menu" onclick="toggleUserMenu()">
            {{ auth()->user()->name ?? 'User' }}

            <div class="user-dropdown" id="userDropdown">
                <div class="user-info">
                    <div><b>{{ auth()->user()->name ?? '-' }}</b></div>
                    <small>Role: {{ auth()->user()->role ?? '-' }}</small>
                </div>

                <hr>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

    </div>
</div>
