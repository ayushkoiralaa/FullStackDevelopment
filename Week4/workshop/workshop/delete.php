<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/partials/load-record.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
require __DIR__ . '/partials/top.php';
?>
<?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<p>Are you sure you want to delete <strong><?= e($record['CourseTitle']) ?></strong>?</p>
<form method="post">
  <button class="button button--green" type="submit">Yes, delete</button>
  <a href="index.php">Cancel</a>
</form>
</main>
</body>
</html>
