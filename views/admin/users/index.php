<?php
/**
 * @var array  $users
 * @var string $q
 */
$this->layout('layouts/admin', ['title' => 'Users']);
?>
<h1 class="section-title">Users</h1>

<form method="get" action="/admin/users" class="search-bar mt-16">
  <input class="input" type="text" name="q" placeholder="Email দিয়ে খুঁজুন" value="<?= e($q) ?>">
  <button type="submit" class="btn btn--primary">খুঁজুন</button>
</form>

<table class="data-table mt-20">
  <thead><tr><th>Email</th><th>Status</th><th>যোগদান</th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td class="lang-en"><a href="/admin/users/<?= (int) $u['id'] ?>" class="link-primary"><?= e($u['email']) ?></a></td>
        <td><?= e($u['status']) ?></td>
        <td><?= bn_date($u['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($users)): ?><tr><td colspan="3" class="text-center text-muted">কোনো User পাওয়া যায়নি।</td></tr><?php endif; ?>
  </tbody>
</table>
