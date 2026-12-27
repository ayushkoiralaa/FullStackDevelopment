<?php
/* One course card. Expects $course (a database row).
   Uploaded images are in uploads/, the Week 2 artwork stays in images/. */
$image = $course['CourseImage'];
$folder = $image && is_file(__DIR__ . '/../uploads/' . $image) ? 'uploads/' : 'images/';
?>
<article class="card">
  <?php if ($image): ?>
  <img src="<?= $folder . rawurlencode($image) ?>" width="480" height="300" alt="">
  <?php endif; ?>
  <div class="card__body">
    <p class="card__call"><?= e($course['CourseCode']) ?></p>
    <h3><?= e($course['CourseTitle']) ?></h3>
    <p class="card__desc"><?= e($course['CourseDescription']) ?></p>
    <dl class="card__meta">
      <div><dt>Length</dt><dd><?= e(formatDuration((int) $course['CourseWeeks'])) ?></dd></div>
      <div><dt>Level</dt><dd><?= e($course['CourseLevel']) ?></dd></div>
    </dl>
    <p class="card__actions">
      <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
      <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
    </p>
  </div>
</article>
