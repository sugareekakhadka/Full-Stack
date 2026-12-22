<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$resourceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$resourceId || $resourceId < 1) {
    exit("Invalid resource ID.");
}

// Fetch the resource before deleting it
$stmt = $pdo->prepare("
    SELECT ResourceID, Title, ThumbnailFile
    FROM Resource
    WHERE ResourceID = :id
");
$stmt->execute(['id' => $resourceId]);

$resource = $stmt->fetch();

if (!$resource) {
    exit("Resource not found.");
}

// Delete only after the user confirms
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $stmt = $pdo->prepare("
            DELETE FROM Resource
            WHERE ResourceID = :id
        ");

        $stmt->execute(['id' => $resourceId]);

        // Remove the thumbnail from uploads
        if (!empty($resource['ThumbnailFile'])) {
            $imagePath = __DIR__ . '/uploads/' .
                basename($resource['ThumbnailFile']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header("Location: index.php#resources");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit("Could not delete the resource. Please try again.");
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - Learn It</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="content">

    <h1>Delete Resource</h1>

    <p>Are you sure you want to delete this resource?</p>

    <h3><?= e($resource['Title']) ?></h3>

    <form method="POST">
        <button type="submit">Yes, Delete</button>
        <a href="index.php#resources">Cancel</a>
    </form>

</main>

</body>
</html>
