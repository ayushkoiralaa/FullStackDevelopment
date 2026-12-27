<?php
require __DIR__ . '/connect.php';

$errors = [];
$values = ['code' => '', 'title' => '', 'description' => '', 'level' => 'Beginner', 'weeks' => '12'];
require __DIR__ . '/partials/course-form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO courses (CourseCode, CourseTitle, CourseDescription, CourseLevel, CourseWeeks, CourseImage)
             VALUES (:code, :title, :description, :level, :weeks, :image)'
        );
        $stmt->execute($values + ['image' => $imageFile]);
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

$button = 'Add';
require __DIR__ . '/partials/top.php';
echo '<h1>Add course</h1>';
require __DIR__ . '/partials/form-fields.php';
