<?php
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


// Task 4.2
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}


// Task 4.3
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Duration"]) . ")",
        $courses
    );
}


// Task 4.4
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + $course["category"]["Duration"],
        0
    );
}
?>