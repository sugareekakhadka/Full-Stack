<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';
$resourceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$resourceId || $resourceId < 1) {
    exit("Invalid resource ID.");
}

// Fetch the existing resource
$stmt = $pdo->prepare("SELECT * FROM Resource WHERE ResourceID = :id");
$stmt->execute(['id' => $resourceId]);
$resource = $stmt->fetch();

if (!$resource) {
    exit("Resource not found.");
}

// Fetch courses for the dropdown
$courses = $pdo->query("SELECT CourseID, CourseName FROM Course ORDER BY CourseName")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_input(INPUT_POST, 'course', FILTER_VALIDATE_INT);
    $type = $_POST['type'] ?? '';
    $url = trim($_POST['url'] ?? '');
    $allowedTypes = ['PDF', 'Video', 'Website', 'Document'];

    // Validate title
    if ($title === '' || strlen($title) > 150) {
        $errors[] = "Title is required and must be under 150 characters.";
    }

    // Validate course
    $validCourse = false;
    foreach ($courses as $course) {
        if ((int)$course['CourseID'] === (int)$courseId) {
            $validCourse = true;
            break;
        }
    }
    if (!$validCourse) {
        $errors[] = "Please select a valid course.";
    }

    // Validate resource type
    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = "Please select a valid resource type.";
    }

    // Validate URL
    if ($url !== '') {
        $parsedUrl = filter_var($url, FILTER_VALIDATE_URL);
        $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');
        if (!$parsedUrl || !in_array($scheme, ['http', 'https'], true)) {
            $errors[] = "Please enter a valid URL starting with http:// or https://.";
        }
    }

    $oldThumbnail = $resource['ThumbnailFile'];
    $thumbnailFile = null;
    $newFilePath = null;

    // Handle a new thumbnail upload
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "There was a problem uploading the image.";
        } elseif ($_FILES['thumbnail']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Image must be smaller than 2 MB.";
        } else {
            $allowedImages = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['thumbnail']['tmp_name']);
            if (!isset($allowedImages[$mimeType])) {
                $errors[] = "Only JPG, PNG and WEBP images are allowed.";
            } else {
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    $errors[] = "Could not create the uploads folder.";
                } elseif (empty($errors)) {
                    $newFileName = bin2hex(random_bytes(16)) . '.' . $allowedImages[$mimeType];
                    $newFilePath = $uploadDir . $newFileName;
                    if (!move_uploaded_file($_FILES['thumbnail']['tmp_name'], $newFilePath)) {
                        $errors[] = "Could not save the uploaded image.";
                        $newFilePath = null;
                    } else {
                        $thumbnailFile = $newFileName;
                    }
                }
            }
        }
    }

    // Update the database
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE Resource
                SET Title = :title,
                    CourseID = :course,
                    ResourceType = :type,
                    ResourceURL = :url,
                    ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                WHERE ResourceID = :id");

            $stmt->execute([
                'title' => $title,
                'course' => $courseId,
                'type' => $type,
                'url' => $url !== '' ? $url : null,
                'thumbnail' => $thumbnailFile,
                'id' => $resourceId
            ]);

            // Delete the previous image if a new one was uploaded
            if ($newFilePath && $oldThumbnail) {
                $oldPath = __DIR__ . '/uploads/' . basename($oldThumbnail);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header("Location: index.php#resources");
            exit;
        } catch (PDOException $e) {
            // Remove the new image if the database update fails
            if ($newFilePath && is_file($newFilePath)) {
                unlink($newFilePath);
            }
            error_log($e->getMessage());
            $errors[] = "Could not update the resource. Please try again.";
        }
    }

    // Keep the submitted values in the form if validation fails
    $resource['Title'] = $title;
    $resource['CourseID'] = $courseId;
    $resource['ResourceType'] = $type;
    $resource['ResourceURL'] = $url;
    $resource['ThumbnailFile'] = $oldThumbnail;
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
    <title>Edit Resource - Learn It</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="content">
    <h1>Edit Learning Resource</h1>
    <p>Update the details of your learning resource below.</p>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="title">Resource Title</label>
        <input type="text" id="title" name="title" maxlength="150" value="<?= e($resource['Title']) ?>" required>

        <label for="course">Select Course</label>
        <select id="course" name="course" required>
            <option value="">Choose a course</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= e($course['CourseID']) ?>" <?= (int)$resource['CourseID'] === (int)$course['CourseID'] ? 'selected' : '' ?>>
                    <?= e($course['CourseName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="type">Resource Type</label>
        <select id="type" name="type" required>
            <?php foreach (['PDF', 'Video', 'Website', 'Document'] as $option): ?>
                <option value="<?= e($option) ?>" <?= $resource['ResourceType'] === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="url">Resource URL</label>
        <input type="url" id="url" name="url" value="<?= e($resource['ResourceURL']) ?>" placeholder="https://example.com">

        <label>Current Thumbnail</label>
        <?php if (!empty($resource['ThumbnailFile'])): ?>
            <p>
                <img src="uploads/<?= rawurlencode(basename($resource['ThumbnailFile'])) ?>" alt="Current thumbnail" width="150">
            </p>
        <?php else: ?>
            <p>No thumbnail uploaded.</p>
        <?php endif; ?>

        <label for="thumbnail">Choose a New Thumbnail (Optional)</label>
        <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp">
        <p>Leave this empty if you want to keep the current image.</p>
        <button type="submit">Save Changes</button>
        <a href="index.php#resources">Cancel</a>
    </form>
</main>
</body>
</html>