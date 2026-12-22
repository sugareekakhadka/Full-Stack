<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

// Store errors and form values
$errors = [];

$title = '';
$courseId = '';
$resourceType = '';
$resourceURL = '';

$uploadDir = __DIR__ . '/uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );
    $resourceType = trim($_POST['resource_type'] ?? '');
    $resourceURL = trim($_POST['resource_url'] ?? '');

    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Please enter a valid resource title.';
    }

    // Validate course
    if ($courseId === false || $courseId === null || $courseId < 1) {
        $errors[] = 'Please select a course.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Course WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Selected course does not exist.';
        }
    }

    // Validate resource type
    $allowedTypes = ['PDF', 'Video', 'Website', 'Document'];

    if (!in_array($resourceType, $allowedTypes, true)) {
        $errors[] = 'Please select a valid resource type.';
    }

    // Validate URL
    if ($resourceURL !== '') {
        $validURL = filter_var($resourceURL, FILTER_VALIDATE_URL);
        $scheme = strtolower(
            parse_url($resourceURL, PHP_URL_SCHEME) ?? ''
        );

        if (
            !$validURL ||
            !in_array($scheme, ['http', 'https'], true)
        ) {
            $errors[] = 'Please enter a valid HTTP or HTTPS URL.';
        }
    }

    // Prepare thumbnail upload
    $thumbnailFile = null;
    $destination = null;

    if (
        isset($_FILES['thumbnail']) &&
        $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading the image.';
        } elseif ($_FILES['thumbnail']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {
            $allowedImages = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['thumbnail']['tmp_name']);

            if (!isset($allowedImages[$mimeType])) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
            } else {
                if (
                    !is_dir($uploadDir) &&
                    !mkdir($uploadDir, 0755, true)
                ) {
                    $errors[] = 'Upload directory could not be created.';
                }

                if (empty($errors)) {
                    $thumbnailFile = bin2hex(random_bytes(16))
                        . '.' . $allowedImages[$mimeType];

                    $destination = $uploadDir . $thumbnailFile;
                }
            }
        }
    }

    // Save resource
    if (empty($errors)) {
        try {
            // Move image if one was uploaded
            if ($thumbnailFile !== null) {
                if (!move_uploaded_file(
                    $_FILES['thumbnail']['tmp_name'],
                    $destination
                )) {
                    throw new RuntimeException('Image upload failed.');
                }
            }

            // Insert resource into database
            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                (Title, CourseID, ResourceType, ResourceURL, ThumbnailFile)
                VALUES
                (:title, :course, :type, :url, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'course' => $courseId,
                'type' => $resourceType,
                'url' => $resourceURL !== '' ? $resourceURL : null,
                'thumbnail' => $thumbnailFile
            ]);

            // Redirect after successful insertion
            header('Location: index.php#resources');
            exit;

        } catch (Throwable $e) {
            // Remove uploaded image if database insertion fails
            if ($destination !== null && is_file($destination)) {
                unlink($destination);
            }

            error_log($e->getMessage());

            $errors[] = 'Unable to save resource. Please try again.';
        }
    }
}

// Fetch available courses
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName'
)->fetchAll();

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Learning Resource - Learn It</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <nav>
        <h2 class="logo">Learn It</h2>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#courses">Courses</a></li>
            <li><a href="index.php#resources">Resources</a></li>
        </ul>
    </nav>
</header>

<main style="display: block; max-width: 650px;">

    <section class="section">

        <h2>Add New Learning Resource</h2>

        <!-- Display errors -->
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Add resource form -->
        <form method="POST"
              enctype="multipart/form-data"
              class="material-box">

            <label for="title">Resource Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="<?= e($title) ?>"
                maxlength="150"
                required
            >

            <br><br>

            <label for="course_id">Select Course</label>

            <select id="course_id" name="course_id" required>

                <option value="">-- Choose a Course --</option>

                <?php foreach ($courses as $course): ?>
                    <option
                        value="<?= (int)$course['CourseID'] ?>"
                        <?= (string)$course['CourseID'] === (string)$courseId ? 'selected' : '' ?>
                    >
                        <?= e($course['CourseName']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="resource_type">Resource Type</label>

            <select id="resource_type" name="resource_type" required>

                <option value="">-- Choose Type --</option>

                <?php foreach (['PDF', 'Video', 'Website', 'Document'] as $type): ?>
                    <option
                        value="<?= e($type) ?>"
                        <?= $resourceType === $type ? 'selected' : '' ?>
                    >
                        <?= e($type) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="resource_url">Resource URL</label>

            <input
                type="url"
                id="resource_url"
                name="resource_url"
                value="<?= e($resourceURL) ?>"
                placeholder="https://example.com"
            >

            <br><br>

            <label for="thumbnail">Upload Thumbnail Image</label>

            <input
                type="file"
                id="thumbnail"
                name="thumbnail"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small>Maximum image size: 2 MB.</small>

            <br><br>

            <button type="submit" class="button">
                Add Resource
            </button>

            <a href="index.php" class="button">
                Cancel
            </a>

        </form>

    </section>

</main>

<footer>
    <p>Learn It</p>
</footer>

</body>
</html>
