<?php

require_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');
   ;

    if (empty($title) || empty($pages) ||
       ) {

        exit("Please fill all fields.");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO exam_books
        (title, pages)
        VALUES
        (:title, :pages,:)"
    );

    $stmt->execute([
        'title' => $title,
        'pages' => $page,
    
    ]);

    header("Location: index.php");
	exit;

} else {
    echo "Please submit the form first.";
}