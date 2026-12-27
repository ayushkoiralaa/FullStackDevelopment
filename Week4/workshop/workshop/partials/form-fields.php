<?php if ($errors): ?>
<ul class="errors">
  <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
</ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <label for="code">Course code</label>
  <input type="text" id="code" name="code" maxlength="10" value="<?= e($values['code']) ?>">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150" value="<?= e($values['title']) ?>">
  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="500"><?= e($values['description']) ?></textarea>
  <label for="level">Level</label>
  <select id="level" name="level">
    <?php foreach ($levels as $level): ?>
    <option <?= $values['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="weeks">Length (weeks)</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= e($values['weeks']) ?>">
  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
  <button class="button button--green" type="submit"><?= e($button) ?></button>
</form>
</main>
</body>
</html>
