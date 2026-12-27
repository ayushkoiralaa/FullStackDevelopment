<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/partials/load-record.php';

$errors = [];
$values = [
    'code' => $record['CourseCode'],
    'title' => $record['CourseTitle'],
    'description' => $record['CourseDescription'],
    'level' => $record['CourseLevel'],
    'weeks' => $record['CourseWeeks'],
];
require __DIR__ . '/partials/course-form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    try {
        $stmt = $pdo->prepare(
            'UPDATE courses SET CourseCode = :code, CourseTitle = :title,
             CourseDescription = :description, CourseLevel = :level, CourseWeeks = :weeks,
             CourseImage = COALESCE(:image, CourseImage)
             WHERE CourseID = :id'
        );
        $stmt->execute($values + ['image' => $imageFile, 'id' => $id]);

        // a new image replaces the old one
        if ($imageFile !== null && !empty($record['CourseImage'])) {
            $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($imagePath !== null && is_file($imagePath)) {
            unlink($imagePath);
        }
        error_log($e->getMessage());
        $errors[] = 'The record could not be saved. Please try again.';
    }
}

$button = 'Save changes';
require __DIR__ . '/partials/top.php';
echo '<h1>Edit course</h1>';
require __DIR__ . '/partials/form-fields.php';
