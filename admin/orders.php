<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Orders';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';


$stmt = $pdo->query("
    SELECT
        id,
        user_id,
        user_name,
        phone_number,
        location,
        order_name,
        order_type,
        total_price,
        qrt,
        order_status,
        order_date,
        updated_at
    FROM orders
    ORDER BY id DESC
");

$orders = $stmt->fetchAll();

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

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1200px;
    }

    .orders-table th {
        background: #2D2E2E;
        color: #ffffff;
        padding: 14px;
        text-align: left;
        font-size: 13px;
    }

    .orders-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #eeeeee;
        color: #444444;
        font-size: 13px;
    }

    .orders-table tr:hover td {
        background: #fff8f1;
    }

    .price {
        font-weight: bold;
        color: #F99225;
        white-space: nowrap;
    }

    .qrt {
        font-weight: bold;
        color: #2D2E2E;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-pending {
        background: #fff1df;
        color: #c96b00;
    }

    .status-confirmed {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-preparing {
        background: #e3f2fd;
        color: #1565c0;
    }

    .status-completed {
        background: #eeeeee;
        color: #333333;
    }

    .status-cancelled {
        background: #ffebee;
        color: #c62828;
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
        font-size: 12px;
        font-weight: bold;
        white-space: nowrap;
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

        <h1>Orders</h1>

        <p>
            Manage all customer orders.
        </p>

    </div>

    <a href="order_form.php" class="add-btn">
        + Add Order
    </a>

</div>


<div class="table-card">

    <?php if (count($orders) > 0): ?>

        <table class="orders-table">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>User</th>

                    <th>Phone</th>

                    <th>Location</th>

                    <th>Order</th>

                    <th>Type</th>

                    <th>Total</th>

                    <th>QRT</th>

                    <th>Status</th>

                    <th>Date</th>

                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($orders as $order): ?>

                    <?php

                    $status = strtolower($order['order_status']);

                    $statusClass = 'status-' . $status;

                    ?>

                    <tr>

                        <td>
                            <?php echo (int) $order['id']; ?>
                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['user_name']); ?>

                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['phone_number']); ?>

                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['location']); ?>

                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['order_name']); ?>

                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['order_type']); ?>

                        </td>


                        <td class="price">

                            <?php echo number_format(
                                (float) $order['total_price'],
                                2
                            ); ?>

                            JD

                        </td>


                        <td class="qrt">

                            <?php echo htmlspecialchars($order['qrt']); ?>

                        </td>


                        <td>

                            <span class="status <?php echo htmlspecialchars($statusClass); ?>">

                                <?php echo htmlspecialchars($order['order_status']); ?>

                            </span>

                        </td>


                        <td>

                            <?php echo htmlspecialchars($order['order_date']); ?>

                        </td>


                        <td>

                            <div class="actions">

                                <a
                                    href="order_form.php?id=<?php echo (int) $order['id']; ?>"
                                    class="action-btn edit-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="order_delete.php?id=<?php echo (int) $order['id']; ?>"
                                    class="action-btn delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this order?');"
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

            No orders found.

        </div>

    <?php endif; ?>

</div>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>