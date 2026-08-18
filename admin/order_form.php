<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$isEdit = $id > 0;

$pageTitle = $isEdit ? 'Edit Order' : 'Add Order';

$error = '';

$userId = '';
$userName = '';
$phoneNumber = '';
$location = '';
$orderName = '';
$orderType = 'Meal';
$totalPrice = '';
$qrt = '';
$orderStatus = 'Pending';


/*
|--------------------------------------------------------------------------
| Get Users
|--------------------------------------------------------------------------
*/

$usersStmt = $pdo->query("
    SELECT
        id,
        full_name,
        phone_number
    FROM users
    ORDER BY full_name ASC
");

$users = $usersStmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Get Existing Order
|--------------------------------------------------------------------------
*/

if ($isEdit) {

    $stmt = $pdo->prepare("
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
            order_status
        FROM orders
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    $order = $stmt->fetch();

    if (!$order) {
        die('Order not found.');
    }

    $userId = $order['user_id'];
    $userName = $order['user_name'];
    $phoneNumber = $order['phone_number'];
    $location = $order['location'];
    $orderName = $order['order_name'];
    $orderType = $order['order_type'];
    $totalPrice = $order['total_price'];
    $qrt = $order['qrt'];
    $orderStatus = $order['order_status'];
}


/*
|--------------------------------------------------------------------------
| Handle Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userId = (int) ($_POST['user_id'] ?? 0);
    $userName = trim($_POST['user_name'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $orderName = trim($_POST['order_name'] ?? '');
    $orderType = $_POST['order_type'] ?? 'Meal';
    $totalPrice = trim($_POST['total_price'] ?? '');
    $qrt = trim($_POST['qrt'] ?? '');
    $orderStatus = $_POST['order_status'] ?? 'Pending';


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        $userId <= 0 ||
        $userName === '' ||
        $phoneNumber === '' ||
        $location === '' ||
        $orderName === '' ||
        $totalPrice === '' ||
        $qrt === ''
    ) {

        $error = 'Please fill in all fields.';

    } elseif (!in_array($orderType, ['Meal', 'Sandwich'], true)) {

        $error = 'Invalid order type.';

    } elseif (
        !in_array(
            $orderStatus,
            ['Pending', 'Confirmed', 'Preparing', 'Completed', 'Cancelled'],
            true
        )
    ) {

        $error = 'Invalid order status.';

    } elseif (!is_numeric($totalPrice)) {

        $error = 'Total price must be a valid number.';

    } elseif ((float) $totalPrice < 0) {

        $error = 'Total price cannot be negative.';

    } else {


        /*
        |--------------------------------------------------------------------------
        | Add Order
        |--------------------------------------------------------------------------
        */

        if (!$isEdit) {

            $stmt = $pdo->prepare("
                INSERT INTO orders
                (
                    user_id,
                    user_name,
                    phone_number,
                    location,
                    order_name,
                    order_type,
                    total_price,
                    qrt,
                    order_status
                )
                VALUES
                (
                    :user_id,
                    :user_name,
                    :phone_number,
                    :location,
                    :order_name,
                    :order_type,
                    :total_price,
                    :qrt,
                    :order_status
                )
            ");

            $stmt->execute([
                ':user_id' => $userId,
                ':user_name' => $userName,
                ':phone_number' => $phoneNumber,
                ':location' => $location,
                ':order_name' => $orderName,
                ':order_type' => $orderType,
                ':total_price' => $totalPrice,
                ':qrt' => $qrt,
                ':order_status' => $orderStatus
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | Edit Order
        |--------------------------------------------------------------------------
        */

        else {

            $stmt = $pdo->prepare("
                UPDATE orders
                SET
                    user_id = :user_id,
                    user_name = :user_name,
                    phone_number = :phone_number,
                    location = :location,
                    order_name = :order_name,
                    order_type = :order_type,
                    total_price = :total_price,
                    qrt = :qrt,
                    order_status = :order_status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ");

            $stmt->execute([
                ':user_id' => $userId,
                ':user_name' => $userName,
                ':phone_number' => $phoneNumber,
                ':location' => $location,
                ':order_name' => $orderName,
                ':order_type' => $orderType,
                ':total_price' => $totalPrice,
                ':qrt' => $qrt,
                ':order_status' => $orderStatus,
                ':id' => $id
            ]);

        }


        header('Location: orders.php');
        exit;
    }
}


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<style>

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        margin: 0 0 8px;
        color: #2D2E2E;
    }

    .form-header p {
        margin: 0;
        color: #777777;
    }

    .form-card {
        max-width: 850px;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .error-message {
        background: #ffe5e5;
        color: #b00020;
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #2D2E2E;
        font-weight: bold;
    }

    .required {
        color: #F99225;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dddddd;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        background: #ffffff;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #F99225;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .save-btn,
    .cancel-btn {
        display: inline-block;
        border: none;
        text-decoration: none;
        padding: 11px 20px;
        border-radius: 7px;
        font-weight: bold;
        cursor: pointer;
        font-size: 14px;
    }

    .save-btn {
        background: #F99225;
        color: #ffffff;
    }

    .save-btn:hover {
        background: #e47f12;
    }

    .cancel-btn {
        background: #2D2E2E;
        color: #ffffff;
    }

    @media (max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .form-card {
            padding: 20px;
        }

    }

</style>


<div class="form-header">

    <h1>
        <?php echo $isEdit ? 'Edit Order' : 'Add Order'; ?>
    </h1>

    <p>
        <?php echo $isEdit
            ? 'Update the order information below.'
            : 'Add a new customer order.'; ?>
    </p>

</div>


<div class="form-card">

    <?php if ($error !== ''): ?>

        <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>


    <form method="POST">

        <div class="form-grid">


            <!-- User -->

            <div class="form-group">

                <label for="user_id">

                    User

                    <span class="required">*</span>

                </label>

                <select
                    id="user_id"
                    name="user_id"
                    required
                >

                    <option value="">
                        Select User
                    </option>

                    <?php foreach ($users as $user): ?>

                        <option
                            value="<?php echo (int) $user['id']; ?>"
                            data-phone="<?php echo htmlspecialchars($user['phone_number']); ?>"
                            <?php echo (int) $userId === (int) $user['id']
                                ? 'selected'
                                : ''; ?>
                        >

                            <?php echo htmlspecialchars($user['full_name']); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- User Name -->

            <div class="form-group">

                <label for="user_name">

                    User Name

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="user_name"
                    name="user_name"
                    value="<?php echo htmlspecialchars($userName); ?>"
                    required
                >

            </div>


            <!-- Phone -->

            <div class="form-group">

                <label for="phone_number">

                    Phone Number

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="phone_number"
                    name="phone_number"
                    value="<?php echo htmlspecialchars($phoneNumber); ?>"
                    required
                >

            </div>


            <!-- Location -->

            <div class="form-group">

                <label for="location">

                    Location

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    value="<?php echo htmlspecialchars($location); ?>"
                    placeholder="Example: Amman - Abdoun"
                    required
                >

            </div>


            <!-- Order Name -->

            <div class="form-group">

                <label for="order_name">

                    Order Name

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="order_name"
                    name="order_name"
                    value="<?php echo htmlspecialchars($orderName); ?>"
                    placeholder="Example: Beef Burger"
                    required
                >

            </div>


            <!-- Order Type -->

            <div class="form-group">

                <label for="order_type">

                    Meal or Sandwich

                    <span class="required">*</span>

                </label>

                <select
                    id="order_type"
                    name="order_type"
                    required
                >

                    <option
                        value="Meal"
                        <?php echo $orderType === 'Meal' ? 'selected' : ''; ?>
                    >
                        Meal
                    </option>

                    <option
                        value="Sandwich"
                        <?php echo $orderType === 'Sandwich' ? 'selected' : ''; ?>
                    >
                        Sandwich
                    </option>

                </select>

            </div>


            <!-- Total Price -->

            <div class="form-group">

                <label for="total_price">

                    Total Price (JD)

                    <span class="required">*</span>

                </label>

                <input
                    type="number"
                    id="total_price"
                    name="total_price"
                    value="<?php echo htmlspecialchars($totalPrice); ?>"
                    min="0"
                    step="0.01"
                    placeholder="7.00"
                    required
                >

            </div>


            <!-- QRT -->

            <div class="form-group">

                <label for="qrt">

                    QRT

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="qrt"
                    name="qrt"
                    value="<?php echo htmlspecialchars($qrt); ?>"
                    placeholder="Example: QRT-1004"
                    required
                >

            </div>


            <!-- Status -->

            <div class="form-group full-width">

                <label for="order_status">

                    Order Status

                    <span class="required">*</span>

                </label>

                <select
                    id="order_status"
                    name="order_status"
                    required
                >

                    <?php
                    $statuses = [
                        'Pending',
                        'Confirmed',
                        'Preparing',
                        'Completed',
                        'Cancelled'
                    ];
                    ?>

                    <?php foreach ($statuses as $status): ?>

                        <option
                            value="<?php echo $status; ?>"
                            <?php echo $orderStatus === $status
                                ? 'selected'
                                : ''; ?>
                        >

                            <?php echo $status; ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


        </div>


        <div class="form-actions">

            <button
                type="submit"
                class="save-btn"
            >

                <?php echo $isEdit
                    ? 'Update Order'
                    : 'Add Order'; ?>

            </button>


            <a
                href="orders.php"
                class="cancel-btn"
            >
                Cancel
            </a>

        </div>

    </form>

</div>


<script>

const userSelect = document.getElementById('user_id');
const userNameInput = document.getElementById('user_name');
const phoneInput = document.getElementById('phone_number');

userSelect.addEventListener('change', function () {

    const selectedOption =
        this.options[this.selectedIndex];

    if (!selectedOption.value) {
        return;
    }

    userNameInput.value =
        selectedOption.text.trim();

    phoneInput.value =
        selectedOption.dataset.phone || '';

});

</script>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>