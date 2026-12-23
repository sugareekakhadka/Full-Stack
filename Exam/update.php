<?php

require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $pages = $_POST['pages'] ?? '';

    if (!$id || $id < 1 ||
        empty($title) || empty($email) ||
        ) {

        exit("Please provide valid information.");
    }

    $stmt = $pdo->prepare(
        "UPDATE exam_books
         SET title = :title,
             pages = :pages,
         WHERE id = :id"
    );

    $stmt->execute([
        'title' => $title,
        'pages' => $pages,
    ]);

    header("Location: index.php");
    exit;

} else {
    echo "Invalid request.";
}