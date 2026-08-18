<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Dashboard';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

function getCount(PDO $pdo, string $table): int
{
    $allowedTables = [
        'users',
        'snacks',
        'burgers',
        'orders',
        'locations'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $stmt = $pdo->query("SELECT COUNT(*) FROM `$table`");

    return (int) $stmt->fetchColumn();
}

$totalUsers = getCount($pdo, 'users');
$totalSnacks = getCount($pdo, 'snacks');
$totalBurgers = getCount($pdo, 'burgers');
$totalOrders = getCount($pdo, 'orders');
$totalLocations = getCount($pdo, 'locations');

?>

<style>

    .dashboard-title {
        margin-bottom: 25px;
    }

    .dashboard-title h1 {
        margin: 0 0 8px;
        color: #2D2E2E;
    }

    .dashboard-title p {
        margin: 0;
        color: #777777;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
    }

    .dashboard-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        border-left: 5px solid #F99225;
    }

    .dashboard-card h3 {
        margin: 0 0 15px;
        font-size: 15px;
        color: #777777;
    }

    .dashboard-card .number {
        font-size: 34px;
        font-weight: bold;
        color: #2D2E2E;
    }

    .welcome-card {
        margin-top: 30px;
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .welcome-card h2 {
        margin-top: 0;
        color: #2D2E2E;
    }

    .welcome-card strong {
        color: #F99225;
    }

    @media (max-width: 1200px) {

        .dashboard-cards {
            grid-template-columns: repeat(3, 1fr);
        }

    }

    @media (max-width: 700px) {

        .dashboard-cards {
            grid-template-columns: 1fr;
        }

    }

</style>

<div class="dashboard-title">

    <h1>Dashboard</h1>

    <p>
        Welcome to the I Burger Admin Site.
    </p>

</div>

<div class="dashboard-cards">

    <div class="dashboard-card">

        <h3>Total Users</h3>

        <div class="number">
            <?php echo $totalUsers; ?>
        </div>

    </div>

    <div class="dashboard-card">

        <h3>Total Snacks</h3>

        <div class="number">
            <?php echo $totalSnacks; ?>
        </div>

    </div>

    <div class="dashboard-card">

        <h3>Total Burgers</h3>

        <div class="number">
            <?php echo $totalBurgers; ?>
        </div>

    </div>

    <div class="dashboard-card">

        <h3>Total Orders</h3>

        <div class="number">
            <?php echo $totalOrders; ?>
        </div>

    </div>

    <div class="dashboard-card">

        <h3>Total Locations</h3>

        <div class="number">
            <?php echo $totalLocations; ?>
        </div>

    </div>

</div>

<div class="welcome-card">

    <h2>
        Welcome to I Burger Admin Panel
    </h2>

    <p>
        You are logged in as
        <strong>
            <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
        </strong>.
    </p>

    <p>
        Use the sidebar to manage users, snacks, burgers,
        orders and locations.
    </p>

</div>

<?php

require_once __DIR__ . '/../includes/footer.php';

?>