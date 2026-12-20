
<?php

require_once 'connect.php';

$sql = "SELECT
            c.CourseID,
            c.CourseName,
            c.Description,
            c.Image,
            c.DurationWeeks,
            cl.LevelName
        FROM Course c
        INNER JOIN CourseLevel cl
        ON c.LevelID = cl.LevelID";

$stmt = $pdo->query($sql);

$courses = $stmt->fetchAll();

echo "<pre>";
print_r($courses);
echo "</pre>";

?>
