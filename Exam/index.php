<?php

require_once 'connect.php';

$stmt = $pdo->query("SELECT * FROM exam_books");

$exam_books = $stmt->fetchAll();

?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><h1>BOOKS</h1> </title>
	<link rel="stylesheet" href="style.css" >

</head>
<body>
	<form>
		<div class="card">

		<p>
			<label for="name">Title: </label>
			<input type="text" id="title" name="book_title" placeholder="Name of the Book">
		</p>

		<p>
			<label for="pages"> Pages: </label>
			<input type="integer" id="pages" name="book_pages" placeholder="No. of Pages in Book">
		</p>
		</div>

			<button id="button" action="submit.php">Submit</button>
</form>
 

<table>
    <tr>
        <th>ID</th>
        <th>title</th>
        <th>pages</th>
    </tr>

    <?php foreach ($exam_books as $exam_book): ?>

        <tr>
            <td><?= htmlspecialchars($student['id']) ?></td>
            <td><?= htmlspecialchars($student['title']) ?></td>
            <td><?= htmlspecialchars($student['pages']) ?></td>
        </tr>
    </table>

        <?php endforeach; ?>


</body>
</html>