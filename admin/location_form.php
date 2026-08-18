<?php

$pageTitle = 'Location';

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$isEdit = $id > 0;

$location = [
    'id' => '',
    'image' => '',
    'title' => '',
    'phone_number' => '',
    'location_text' => ''
];

if ($isEdit) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM locations
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        header('Location: locations.php');
        exit;
    }

    $location = $result;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $locationText = trim($_POST['location_text'] ?? '');

    if ($title === '' || $phoneNumber === '' || $locationText === '') {

        $error = 'Please fill in all required fields.';

    } else {

        $imageName = $location['image'];

        /*
         * Upload image
         */
        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] === UPLOAD_ERR_OK
        ) {

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            $fileType = mime_content_type($_FILES['image']['tmp_name']);

            if (!in_array($fileType, $allowedTypes, true)) {

                $error = 'Only JPG, PNG and WEBP images are allowed.';

            } else {

                $extension = strtolower(
                    pathinfo(
                        $_FILES['image']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $imageName = uniqid('location_', true) . '.' . $extension;

                $uploadDirectory =
                    __DIR__ . '/../uploads/locations/';

                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0777, true);
                }

                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $uploadDirectory . $imageName
                );

                /*
                 * Delete old image when editing
                 */
                if (
                    $isEdit &&
                    !empty($location['image']) &&
                    file_exists($uploadDirectory . $location['image'])
                ) {

                    unlink(
                        $uploadDirectory . $location['image']
                    );
                }
            }
        }

        if ($error === '') {

            if ($isEdit) {

                $stmt = $pdo->prepare("
                    UPDATE locations
                    SET
                        image = :image,
                        title = :title,
                        phone_number = :phone_number,
                        location_text = :location_text
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':image' => $imageName,
                    ':title' => $title,
                    ':phone_number' => $phoneNumber,
                    ':location_text' => $locationText,
                    ':id' => $id
                ]);

            } else {

                /*
                 * Image is required when adding
                 */
                if ($imageName === '') {

                    $error = 'Please select a location image.';

                } else {

                    $stmt = $pdo->prepare("
                        INSERT INTO locations
                        (
                            image,
                            title,
                            phone_number,
                            location_text
                        )
                        VALUES
                        (
                            :image,
                            :title,
                            :phone_number,
                            :location_text
                        )
                    ");

                    $stmt->execute([
                        ':image' => $imageName,
                        ':title' => $title,
                        ':phone_number' => $phoneNumber,
                        ':location_text' => $locationText
                    ]);
                }
            }

            if ($error === '') {

                header('Location: locations.php');
                exit;
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

?>

<div class="main-content">

    <div class="form-container">

        <div class="form-header">

            <h1>
                <?php echo $isEdit ? 'Edit Location' : 'Add Location'; ?>
            </h1>

            <a href="locations.php" class="back-btn">
                ← Back
            </a>

        </div>

        <?php if ($error !== ''): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label for="title">
                    Location Title
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?php echo htmlspecialchars($location['title']); ?>"
                    placeholder="Example: Abdoun"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone_number">
                    Phone Number
                </label>

                <input
                    type="text"
                    id="phone_number"
                    name="phone_number"
                    value="<?php echo htmlspecialchars($location['phone_number']); ?>"
                    placeholder="0795347341"
                    required
                >

            </div>


            <div class="form-group">

                <label for="location_text">
                    Location
                </label>

                <input
                    type="text"
                    id="location_text"
                    name="location_text"
                    value="<?php echo htmlspecialchars($location['location_text']); ?>"
                    placeholder="Amman - Abdoun"
                    required
                >

            </div>


            <div class="form-group">

                <label for="image">
                    Location Image
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    <?php echo !$isEdit ? 'required' : ''; ?>
                >

            </div>


            <?php if ($isEdit && !empty($location['image'])): ?>

                <div class="current-image">

                    <p>Current Image:</p>

                    <img
                        src="../uploads/locations/<?php echo htmlspecialchars($location['image']); ?>"
                        alt="Current location image"
                    >

                </div>

            <?php endif; ?>


            <button
                type="submit"
                class="save-btn"
            >
                <?php echo $isEdit ? 'Update Location' : 'Save Location'; ?>
            </button>

        </form>

    </div>

</div>


<style>

.form-container {
    max-width: 700px;
    margin: 0 auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.form-header h1 {
    margin: 0;
    color: #2D2E2E;
}

.back-btn {
    text-decoration: none;
    color: #ffffff;
    background: #2D2E2E;
    padding: 10px 16px;
    border-radius: 6px;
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
    box-sizing: border-box;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 15px;
}

.form-group input:focus {
    outline: none;
    border-color: #F99225;
}

.save-btn {
    width: 100%;
    border: none;
    background: #F99225;
    color: #ffffff;
    padding: 13px;
    border-radius: 7px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.save-btn:hover {
    background: #e47f12;
}

.error-message {
    background: #ffe5e5;
    color: #b00000;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.current-image {
    margin-bottom: 20px;
}

.current-image p {
    font-weight: bold;
    color: #2D2E2E;
}

.current-image img {
    width: 180px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
}

</style>