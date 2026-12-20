
<?php

function formatDuration($weeks) {

    return (int)$weeks === 1
        ? "1 week"
        : (int)$weeks . " weeks";

}


function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        fn($course) => $course["LevelName"] === $level
    );

}


function getCourseSummaries($courses) {

    return array_map(
        fn($course) =>
            $course["CourseName"] . " (" .
            formatDuration($course["DurationWeeks"]) . ")",

        $courses
    );

}


function getTotalWeeks($courses) {

    return array_reduce(
        $courses,

        fn($total, $course) =>
            $total + (int)$course["DurationWeeks"],

        0
    );

}

?>
