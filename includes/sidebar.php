<?php

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<aside class="sidebar">

    <div class="sidebar-logo">

        <h2>BURGER</h2>

        <p>AT THE BURGER JOINT</p>

    </div>

    <nav class="sidebar-menu">

        <a
            href="dashboard.php"
            class="<?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"
        >
            <span>▣</span>
            Dashboard
        </a>

        <a
            href="users.php"
            class="<?php echo $currentPage === 'users.php' ? 'active' : ''; ?>"
        >
            <span>👤</span>
            Users
        </a>

        <a
            href="snacks.php"
            class="<?php echo $currentPage === 'snacks.php' ? 'active' : ''; ?>"
        >
            <span>🍟</span>
            Snacks
        </a>

        <a
            href="burgers.php"
            class="<?php echo $currentPage === 'burgers.php' ? 'active' : ''; ?>"
        >
            <span>🍔</span>
            Burger
        </a>

        <a
            href="orders.php"
            class="<?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>"
        >
            <span>🛒</span>
            Orders
        </a>

        <a
            href="locations.php"
            class="<?php echo $currentPage === 'locations.php' ? 'active' : ''; ?>"
        >
            <span>📍</span>
            Locations
        </a>

        <a
            href="../auth/logout.php"
            class="logout-menu"
        >
            <span>↪</span>
            Logout
        </a>

    </nav>

</aside>


<style>

    /* =========================
       SIDEBAR
    ========================= */

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;

        width: 250px;
        height: 100vh;

        background: #2D2E2E;
        color: #ffffff;

        z-index: 1000;

        overflow-y: auto;

        transform: translateX(0);

        transition: transform 0.3s ease;
    }


    /* =========================
       SIDEBAR CLOSED
    ========================= */

    body.sidebar-closed .sidebar {
        transform: translateX(-100%);
    }


    /* =========================
       LOGO
    ========================= */

    .sidebar-logo {
        text-align: center;

        padding: 30px 15px;

        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-logo h2 {
        margin: 0 0 7px;

        color: #F99225;

        font-size: 28px;

        font-weight: 800;
    }

    .sidebar-logo p {
        margin: 0;

        color: #ffffff;

        font-size: 11px;

        letter-spacing: 1px;
    }


    /* =========================
       MENU
    ========================= */

    .sidebar-menu {
        padding: 20px 12px;
    }

    .sidebar-menu a {
        display: flex;

        align-items: center;

        gap: 12px;

        text-decoration: none;

        color: #ffffff;

        padding: 13px 15px;

        margin-bottom: 7px;

        border-radius: 7px;

        font-size: 15px;

        transition: 0.2s;
    }

    .sidebar-menu a span {
        width: 25px;

        text-align: center;
    }

    .sidebar-menu a:hover {
        background: #444444;
    }

    .sidebar-menu a.active {
        background: #F99225;

        color: #ffffff;

        font-weight: bold;
    }


    /* =========================
       LOGOUT
    ========================= */

    .sidebar-menu .logout-menu {
        margin-top: 25px;

        border-top: 1px solid rgba(255, 255, 255, 0.1);

        padding-top: 20px;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 768px) {

        .sidebar {
            width: 250px;

            transform: translateX(-100%);
        }

        body:not(.sidebar-closed) .sidebar {
            transform: translateX(0);
        }

    }

</style>