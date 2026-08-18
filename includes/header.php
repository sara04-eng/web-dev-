<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'I Burger Admin';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($pageTitle); ?> | I Burger
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;

            font-family: Arial, sans-serif;

            background: #f5f5f5;

            color: #2D2E2E;
        }


        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            height: 70px;

            background: #2D2E2E;

            color: #ffffff;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 25px;

            margin-left: 250px;

            transition: margin-left 0.3s ease;
        }


        .navbar-title {
            display: flex;

            align-items: center;

            gap: 15px;

            font-size: 22px;

            font-weight: bold;
        }


        /* =========================
           SIDEBAR TOGGLE BUTTON
        ========================= */

        .sidebar-toggle {
            width: 42px;

            height: 42px;

            border: none;

            border-radius: 7px;

            background: #F99225;

            color: #ffffff;

            font-size: 22px;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            transition: 0.2s;
        }

        .sidebar-toggle:hover {
            background: #e47f12;
        }


        /* =========================
           ADMIN INFO
        ========================= */

        .admin-info {
            display: flex;

            align-items: center;

            gap: 15px;
        }

        .admin-name {
            color: #ffffff;
        }


        /* =========================
           LOGOUT
        ========================= */

        .logout-btn {
            text-decoration: none;

            background: #F99225;

            color: #ffffff;

            padding: 9px 16px;

            border-radius: 6px;

            font-weight: bold;
        }

        .logout-btn:hover {
            background: #e47f12;
        }


        /* =========================
           MAIN CONTENT
        ========================= */

        .main-content {
            margin-left: 250px;

            padding: 30px;

            min-height: calc(100vh - 70px);

            transition: margin-left 0.3s ease;
        }


        /* =========================
           SIDEBAR CLOSED
        ========================= */

        body.sidebar-closed .navbar {
            margin-left: 0;
        }

        body.sidebar-closed .main-content {
            margin-left: 0;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 768px) {

            .navbar {
                margin-left: 0;

                padding: 0 15px;
            }

            .main-content {
                margin-left: 0;

                padding: 20px;
            }

            .admin-name {
                display: none;
            }

        }

    </style>

</head>

<body>

<header class="navbar">

    <div class="navbar-title">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Toggle sidebar"
        >
            ☰
        </button>

        <span>
            <?php echo htmlspecialchars($pageTitle); ?>
        </span>

    </div>


    <div class="admin-info">

        <span class="admin-name">

            Welcome,
            <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>

        </span>

        <a
            href="../auth/logout.php"
            class="logout-btn"
        >
            Logout
        </a>

    </div>

</header>


<main class="main-content">


<script>

    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle) {

        sidebarToggle.addEventListener('click', function () {

            document.body.classList.toggle('sidebar-closed');

        });

    }

</script>