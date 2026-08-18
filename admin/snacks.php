<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Snacks';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';


$stmt = $pdo->query("
    SELECT
        id,
        snack_name,
        meal_price,
        sandwich_price,
        created_at,
        updated_at
    FROM snacks
    ORDER BY id DESC
");

$snacks = $stmt->fetchAll();

?>

<style>

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-header h1 {
        margin: 0 0 7px;
        color: #2D2E2E;
    }

    .page-header p {
        margin: 0;
        color: #777777;
    }

    .add-btn {
        display: inline-block;
        text-decoration: none;
        background: #F99225;
        color: #ffffff;
        padding: 11px 18px;
        border-radius: 7px;
        font-weight: bold;
    }

    .add-btn:hover {
        background: #e47f12;
    }

    .table-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow-x: auto;
    }

    .snacks-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .snacks-table th {
        background: #2D2E2E;
        color: #ffffff;
        padding: 15px;
        text-align: left;
        font-size: 14px;
    }

    .snacks-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #eeeeee;
        color: #444444;
        font-size: 14px;
    }

    .snacks-table tr:hover td {
        background: #fff8f1;
    }

    .price {
        font-weight: bold;
        color: #F99225;
    }

    .actions {
        display: flex;
        gap: 7px;
    }

    .action-btn {
        display: inline-block;
        text-decoration: none;
        padding: 7px 11px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: bold;
    }

    .edit-btn {
        background: #2D2E2E;
        color: #ffffff;
    }

    .delete-btn {
        background: #F99225;
        color: #ffffff;
    }

    .empty-message {
        padding: 30px;
        text-align: center;
        color: #777777;
    }

</style>


<div class="page-header">

    <div>

        <h1>Snacks</h1>

        <p>
            Manage all snacks available in the application.
        </p>

    </div>

    <a href="snack_form.php" class="add-btn">
        + Add Snack
    </a>

</div>


<div class="table-card">

    <?php if (count($snacks) > 0): ?>

        <table class="snacks-table">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Snack Name</th>

                    <th>Meal Price</th>

                    <th>Sandwich Price</th>

                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($snacks as $snack): ?>

                    <tr>

                        <td>
                            <?php echo (int) $snack['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($snack['snack_name']); ?>
                        </td>

                        <td class="price">
                            <?php echo number_format((float) $snack['meal_price'], 2); ?> JD
                        </td>

                        <td class="price">
                            <?php echo number_format((float) $snack['sandwich_price'], 2); ?> JD
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="snack_form.php?id=<?php echo (int) $snack['id']; ?>"
                                    class="action-btn edit-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="snack_delete.php?id=<?php echo (int) $snack['id']; ?>"
                                    class="action-btn delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this snack?');"
                                >
                                    Delete
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <div class="empty-message">
            No snacks found.
        </div>

    <?php endif; ?>

</div>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>