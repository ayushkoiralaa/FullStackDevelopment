<?php
/*
 * One course card. Expects $course (array) and $isFeatured (bool).
 * Included inside a foreach loop, so the card HTML is written only once.
 */
?>
<article class="card<?= $isFeatured ? ' card--featured' : '' ?>">
  <img src="<?= e($course["image"]) ?>" width="480" height="300" alt="<?= e($course["alt"]) ?>">
  <div class="card__body">
    <p class="card__call"><?= e($course["code"]) ?></p>
    <h3><?= e($course["title"]) ?></h3>
    <p class="card__desc"><?= e($course["description"]) ?></p>
    <?php if (!empty($course["modules"])): ?>
    <ol class="card__modules" aria-label="Modules">
      <?php foreach ($course["modules"] as $module): ?>
      <li><?= e($module) ?></li>
      <?php endforeach; ?>
    </ol>
    <?php endif; ?>
    <dl class="card__meta">
      <?php foreach ($course["category"] as $label => $value): ?>
      <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <?php if (!empty($course["link"])): ?>
    <a class="card__link" href="<?= e($course["link"]["href"]) ?>"><?= e($course["link"]["text"]) ?></a>
    <?php endif; ?>
  </div>
</article>
