<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Users';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

$stmt = $pdo->query("
    SELECT
        id,
        full_name,
        email,
        username,
        phone_number,
        date_of_birth,
        location
    FROM users
    ORDER BY id DESC
");

$users = $stmt->fetchAll();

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

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .users-table th {
        background: #2D2E2E;
        color: #ffffff;
        padding: 15px;
        text-align: left;
        font-size: 14px;
    }

    .users-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #eeeeee;
        color: #444444;
        font-size: 14px;
    }

    .users-table tr:hover td {
        background: #fff8f1;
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

    @media (max-width: 700px) {

        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

    }

</style>

<div class="page-header">

    <div>

        <h1>Users</h1>

        <p>
            Manage all users registered in the application.
        </p>

    </div>

    <a href="user_form.php" class="add-btn">
        + Add User
    </a>

</div>


<div class="table-card">

    <?php if (count($users) > 0): ?>

        <table class="users-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Phone Number</th>
                    <th>Date of Birth</th>
                    <th>Location</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>
                            <?php echo (int) $user['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['username']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['phone_number']); ?>
                        </td>

                        <td>
                            <?php
                            echo $user['date_of_birth']
                                ? htmlspecialchars($user['date_of_birth'])
                                : '-';
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $user['location']
                                ? htmlspecialchars($user['location'])
                                : '-';
                            ?>
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="user_form.php?id=<?php echo (int) $user['id']; ?>"
                                    class="action-btn edit-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="user_delete.php?id=<?php echo (int) $user['id']; ?>"
                                    class="action-btn delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this user?');"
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
            No users found.
        </div>

    <?php endif; ?>

</div>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>