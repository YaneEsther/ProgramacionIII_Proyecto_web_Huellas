<?php foreach (flash_tomar() as $f): ?>
  <div class="alert alert-<?= e($f['tipo']) ?> shadow-sm" role="alert"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
