<?php
/**
 * functions.php
 * Reusable helper functions for StudyOphelia.
 * Functions only: no HTML, no data, no page output.
 */

/**
 * Format a number of weeks as text: 1 => "1 week", 6 => "6 weeks".
 */
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Keep only the courses at one level (e.g. "Beginner").
 * Takes the list and a level name, returns a shorter list.
 */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/**
 * Build the "Title (Length)" lines, e.g. "Web Foundations (8 weeks)".
 * Takes the list, returns a list of text lines.
 */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " ("
            . formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

/**
 * Add up the length of every course. (int) turns "8 weeks" into 8.
 * Takes the list, returns a number.
 */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

/**
 * Small safety helper: escape text before printing it into HTML.
 */
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
