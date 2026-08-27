<?php
/**
 * @var array $user
 */
$this->layout('layouts/admin', ['title' => 'User #' . $user['id']]);
?>
<a href="/admin/users" class="text-muted">← সব User-এ ফিরে যান</a>

<div class="card mt-16 max-w-640">
  <h2><?= e($user['email']) ?></h2>
  <p class="text-muted">যোগদান: <?= bn_date($user['created_at']) ?></p>

  <form method="post" action="/admin/users/<?= (int) $user['id'] ?>" class="mt-16">
    <?= csrf_field() ?>
    <div class="field">
      <label for="status">Status</label>
      <select class="input" id="status" name="status">
        <?php foreach (['active', 'blocked'] as $s): ?>
          <option value="<?= $s ?>"<?= $user['status'] === $s ? ' selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn--primary btn--sm">Update করুন</button>
  </form>
</div>
