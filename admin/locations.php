<?php

$pageTitle = 'Locations';

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("
    SELECT *
    FROM locations
    ORDER BY id DESC
");

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

?>

<div class="main-content">

    <div class="page-header">

        <div>
            <h1>Locations</h1>
            <p>Manage Burger At The Burger Joint locations.</p>
        </div>

        <a href="location_form.php" class="add-btn">
            + Add Location
        </a>

    </div>

    <?php if (empty($locations)): ?>

        <div class="empty-message">
            No locations found.
        </div>

    <?php else: ?>

        <div class="locations-grid">

            <?php foreach ($locations as $location): ?>

                <div class="location-card">

                    <div class="location-image">

                        <img
                            src="../uploads/locations/<?php echo htmlspecialchars($location['image']); ?>"
                            alt="<?php echo htmlspecialchars($location['title']); ?>"
                        >

                    </div>

                    <div class="location-content">

                        <h2>
                            <?php echo htmlspecialchars($location['title']); ?>
                        </h2>

                        <p>
                            📞
                            <?php echo htmlspecialchars($location['phone_number']); ?>
                        </p>

                        <p>
                            📍
                            <?php echo htmlspecialchars($location['location_text']); ?>
                        </p>

                        <div class="location-actions">

                            <a
                                href="location_form.php?id=<?php echo $location['id']; ?>"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <a
                                href="location_delete.php?id=<?php echo $location['id']; ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this location?');"
                            >
                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>


<style>

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0 0 5px;
    color: #2D2E2E;
}

.page-header p {
    margin: 0;
    color: #777;
}

.add-btn {
    background: #F99225;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 7px;
    font-weight: bold;
}

.add-btn:hover {
    background: #e47f12;
}

.locations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.location-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.location-image {
    width: 100%;
    height: 190px;
    overflow: hidden;
}

.location-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.location-content {
    padding: 20px;
}

.location-content h2 {
    margin: 0 0 15px;
    color: #2D2E2E;
}

.location-content p {
    margin: 8px 0;
    color: #555;
}

.location-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.edit-btn,
.delete-btn {
    text-decoration: none;
    padding: 9px 15px;
    border-radius: 6px;
    color: white;
    font-weight: bold;
}

.edit-btn {
    background: #2D2E2E;
}

.delete-btn {
    background: #F99225;
}

.empty-message {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}

@media (max-width: 768px) {

    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

}

</style>