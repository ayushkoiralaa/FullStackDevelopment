<?php
/* Shared by add.php and edit.php: validation and secure upload.
   Expects $values and $errors. */
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$imageFile = null;
$imagePath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $key) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['code'] === '' || mb_strlen($values['code']) > 10) {
        $errors[] = 'Code is required (maximum 10 characters).';
    }
    if ($values['title'] === '' || mb_strlen($values['title']) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if ($values['description'] === '' || mb_strlen($values['description']) > 500) {
        $errors[] = 'Description is required (maximum 500 characters).';
    }
    if (!in_array($values['level'], $levels, true)) {
        $errors[] = 'Choose a level from the list.';
    }
    if (filter_var($values['weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Weeks must be a whole number from 1 to 52.';
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. The maximum size is 2 MB.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/../uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = $imagePath = null;
        }
    }
}
