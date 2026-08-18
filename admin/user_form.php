<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$isEdit = $id > 0;

$pageTitle = $isEdit ? 'Edit User' : 'Add User';

$error = '';

$fullName = '';
$email = '';
$username = '';
$phoneNumber = '';
$dateOfBirth = '';
$location = '';

/*
|--------------------------------------------------------------------------
| Get existing user for Edit
|--------------------------------------------------------------------------
*/

if ($isEdit) {

    $stmt = $pdo->prepare("
        SELECT
            id,
            full_name,
            email,
            username,
            phone_number,
            date_of_birth,
            location
        FROM users
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    $user = $stmt->fetch();

    if (!$user) {
        die('User not found.');
    }

    $fullName = $user['full_name'];
    $email = $user['email'];
    $username = $user['username'];
    $phoneNumber = $user['phone_number'];
    $dateOfBirth = $user['date_of_birth'] ?? '';
    $location = $user['location'] ?? '';
}


/*
|--------------------------------------------------------------------------
| Handle Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
    $location = trim($_POST['location'] ?? '');

    $password = $_POST['password'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        $fullName === '' ||
        $email === '' ||
        $username === '' ||
        $phoneNumber === ''
    ) {

        $error = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (!$isEdit && $password === '') {

        $error = 'Password is required when adding a new user.';

    } else {

        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Email / Username
        |--------------------------------------------------------------------------
        */

        if ($isEdit) {

            $stmt = $pdo->prepare("
                SELECT id
                FROM users
                WHERE (email = :email OR username = :username)
                AND id != :id
                LIMIT 1
            ");

            $stmt->execute([
                ':email' => $email,
                ':username' => $username,
                ':id' => $id
            ]);

        } else {

            $stmt = $pdo->prepare("
                SELECT id
                FROM users
                WHERE email = :email OR username = :username
                LIMIT 1
            ");

            $stmt->execute([
                ':email' => $email,
                ':username' => $username
            ]);
        }

        $duplicate = $stmt->fetch();

        if ($duplicate) {

            $error = 'Email or username already exists.';

        } else {

            /*
            |--------------------------------------------------------------------------
            | Add User
            |--------------------------------------------------------------------------
            */

            if (!$isEdit) {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare("
                    INSERT INTO users
                    (
                        full_name,
                        email,
                        username,
                        phone_number,
                        date_of_birth,
                        location,
                        password
                    )
                    VALUES
                    (
                        :full_name,
                        :email,
                        :username,
                        :phone_number,
                        :date_of_birth,
                        :location,
                        :password
                    )
                ");

                $stmt->execute([
                    ':full_name' => $fullName,
                    ':email' => $email,
                    ':username' => $username,
                    ':phone_number' => $phoneNumber,
                    ':date_of_birth' => $dateOfBirth !== '' ? $dateOfBirth : null,
                    ':location' => $location !== '' ? $location : null,
                    ':password' => $hashedPassword
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Edit User
            |--------------------------------------------------------------------------
            */

            else {

                if ($password !== '') {

                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET
                            full_name = :full_name,
                            email = :email,
                            username = :username,
                            phone_number = :phone_number,
                            date_of_birth = :date_of_birth,
                            location = :location,
                            password = :password
                        WHERE id = :id
                    ");

                    $stmt->execute([
                        ':full_name' => $fullName,
                        ':email' => $email,
                        ':username' => $username,
                        ':phone_number' => $phoneNumber,
                        ':date_of_birth' => $dateOfBirth !== '' ? $dateOfBirth : null,
                        ':location' => $location !== '' ? $location : null,
                        ':password' => $hashedPassword,
                        ':id' => $id
                    ]);

                } else {

                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET
                            full_name = :full_name,
                            email = :email,
                            username = :username,
                            phone_number = :phone_number,
                            date_of_birth = :date_of_birth,
                            location = :location
                        WHERE id = :id
                    ");

                    $stmt->execute([
                        ':full_name' => $fullName,
                        ':email' => $email,
                        ':username' => $username,
                        ':phone_number' => $phoneNumber,
                        ':date_of_birth' => $dateOfBirth !== '' ? $dateOfBirth : null,
                        ':location' => $location !== '' ? $location : null,
                        ':id' => $id
                    ]);
                }
            }

            header('Location: users.php');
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
        max-width: 800px;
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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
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

    .required {
        color: #F99225;
    }

    .form-note {
        margin-top: -10px;
        margin-bottom: 20px;
        color: #777777;
        font-size: 13px;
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

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }

    }

</style>


<div class="form-header">

    <h1>
        <?php echo $isEdit ? 'Edit User' : 'Add User'; ?>
    </h1>

    <p>
        <?php echo $isEdit
            ? 'Update the user information below.'
            : 'Add a new user to the application.'; ?>
    </p>

</div>


<div class="form-card">

    <?php if ($error !== ''): ?>

        <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>


    <form method="POST">

        <div class="form-row">

            <div class="form-group">

                <label for="full_name">
                    Full Name <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo htmlspecialchars($fullName); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="username">
                    Username <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?php echo htmlspecialchars($username); ?>"
                    required
                >

            </div>

        </div>


        <div class="form-row">

            <div class="form-group">

                <label for="email">
                    Email <span class="required">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone_number">
                    Phone Number <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="phone_number"
                    name="phone_number"
                    value="<?php echo htmlspecialchars($phoneNumber); ?>"
                    required
                >

            </div>

        </div>


        <div class="form-row">

            <div class="form-group">

                <label for="date_of_birth">
                    Date of Birth
                </label>

                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    value="<?php echo htmlspecialchars($dateOfBirth); ?>"
                >

            </div>


            <div class="form-group">

                <label for="location">
                    Location
                </label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    value="<?php echo htmlspecialchars($location); ?>"
                    placeholder="Example: Amman - Abdoun"
                >

            </div>

        </div>


        <div class="form-group">

            <label for="password">

                Password

                <?php if (!$isEdit): ?>

                    <span class="required">*</span>

                <?php endif; ?>

            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="<?php echo $isEdit
                    ? 'Leave empty to keep current password'
                    : 'Enter password'; ?>"
                <?php echo !$isEdit ? 'required' : ''; ?>
            >

        </div>


        <?php if ($isEdit): ?>

            <p class="form-note">
                Leave the password empty if you do not want to change it.
            </p>

        <?php endif; ?>


        <div class="form-actions">

            <button
                type="submit"
                class="save-btn"
            >
                <?php echo $isEdit ? 'Update User' : 'Add User'; ?>
            </button>

            <a
                href="users.php"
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