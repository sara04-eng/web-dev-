<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$isEdit = $id > 0;

$pageTitle = $isEdit ? 'Edit Snack' : 'Add Snack';

$error = '';

$snackName = '';
$mealPrice = '';
$sandwichPrice = '';


/*
|--------------------------------------------------------------------------
| Get Existing Snack
|--------------------------------------------------------------------------
*/

if ($isEdit) {

    $stmt = $pdo->prepare("
        SELECT
            id,
            snack_name,
            meal_price,
            sandwich_price
        FROM snacks
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    $snack = $stmt->fetch();

    if (!$snack) {
        die('Snack not found.');
    }

    $snackName = $snack['snack_name'];
    $mealPrice = $snack['meal_price'];
    $sandwichPrice = $snack['sandwich_price'];
}


/*
|--------------------------------------------------------------------------
| Handle Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $snackName = trim($_POST['snack_name'] ?? '');
    $mealPrice = trim($_POST['meal_price'] ?? '');
    $sandwichPrice = trim($_POST['sandwich_price'] ?? '');


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        $snackName === '' ||
        $mealPrice === '' ||
        $sandwichPrice === ''
    ) {

        $error = 'Please fill in all fields.';

    } elseif (
        !is_numeric($mealPrice) ||
        !is_numeric($sandwichPrice)
    ) {

        $error = 'Prices must be valid numbers.';

    } elseif (
        (float) $mealPrice < 0 ||
        (float) $sandwichPrice < 0
    ) {

        $error = 'Prices cannot be negative.';

    } else {

        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Snack Name
        |--------------------------------------------------------------------------
        */

        if ($isEdit) {

            $stmt = $pdo->prepare("
                SELECT id
                FROM snacks
                WHERE snack_name = :snack_name
                AND id != :id
                LIMIT 1
            ");

            $stmt->execute([
                ':snack_name' => $snackName,
                ':id' => $id
            ]);

        } else {

            $stmt = $pdo->prepare("
                SELECT id
                FROM snacks
                WHERE snack_name = :snack_name
                LIMIT 1
            ");

            $stmt->execute([
                ':snack_name' => $snackName
            ]);
        }

        $duplicate = $stmt->fetch();


        if ($duplicate) {

            $error = 'A snack with this name already exists.';

        } else {

            /*
            |--------------------------------------------------------------------------
            | Add Snack
            |--------------------------------------------------------------------------
            */

            if (!$isEdit) {

                $stmt = $pdo->prepare("
                    INSERT INTO snacks
                    (
                        snack_name,
                        meal_price,
                        sandwich_price
                    )
                    VALUES
                    (
                        :snack_name,
                        :meal_price,
                        :sandwich_price
                    )
                ");

                $stmt->execute([
                    ':snack_name' => $snackName,
                    ':meal_price' => $mealPrice,
                    ':sandwich_price' => $sandwichPrice
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Edit Snack
            |--------------------------------------------------------------------------
            */

            else {

                $stmt = $pdo->prepare("
                    UPDATE snacks
                    SET
                        snack_name = :snack_name,
                        meal_price = :meal_price,
                        sandwich_price = :sandwich_price,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':snack_name' => $snackName,
                    ':meal_price' => $mealPrice,
                    ':sandwich_price' => $sandwichPrice,
                    ':id' => $id
                ]);

            }


            header('Location: snacks.php');
            exit;
        }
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
        max-width: 700px;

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


    .form-group {
        margin-bottom: 20px;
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


    .form-group input {
        width: 100%;

        padding: 12px 14px;

        border: 1px solid #dddddd;

        border-radius: 7px;

        font-size: 14px;

        outline: none;
    }


    .form-group input:focus {
        border-color: #F99225;
    }


    .price-fields {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 20px;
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

        .price-fields {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }

    }

</style>


<div class="form-header">

    <h1>

        <?php echo $isEdit ? 'Edit Snack' : 'Add Snack'; ?>

    </h1>

    <p>

        <?php echo $isEdit
            ? 'Update the snack information below.'
            : 'Add a new snack to the application.'; ?>

    </p>

</div>


<div class="form-card">

    <?php if ($error !== ''): ?>

        <div class="error-message">

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>


    <form method="POST">


        <div class="form-group">

            <label for="snack_name">

                Snack Name

                <span class="required">*</span>

            </label>

            <input
                type="text"
                id="snack_name"
                name="snack_name"
                value="<?php echo htmlspecialchars($snackName); ?>"
                placeholder="Example: Crispy"
                required
            >

        </div>


        <div class="price-fields">


            <div class="form-group">

                <label for="meal_price">

                    Meal Price (JD)

                    <span class="required">*</span>

                </label>

                <input
                    type="number"
                    id="meal_price"
                    name="meal_price"
                    value="<?php echo htmlspecialchars($mealPrice); ?>"
                    min="0"
                    step="0.01"
                    placeholder="6.00"
                    required
                >

            </div>


            <div class="form-group">

                <label for="sandwich_price">

                    Sandwich Price (JD)

                    <span class="required">*</span>

                </label>

                <input
                    type="number"
                    id="sandwich_price"
                    name="sandwich_price"
                    value="<?php echo htmlspecialchars($sandwichPrice); ?>"
                    min="0"
                    step="0.01"
                    placeholder="5.00"
                    required
                >

            </div>


        </div>


        <div class="form-actions">

            <button
                type="submit"
                class="save-btn"
            >

                <?php echo $isEdit
                    ? 'Update Snack'
                    : 'Add Snack'; ?>

            </button>


            <a
                href="snacks.php"
                class="cancel-btn"
            >

                Cancel

            </a>

        </div>


    </form>

</div>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>