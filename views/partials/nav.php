<?php
/** @var string $currentPath */
use App\Core\Session;

$userId = Session::userId();
?>
<nav class="nav" aria-label="প্রধান মেনু">
  <a href="/dictionary"<?= str_starts_with($currentPath, '/dictionary') ? ' aria-current="page"' : '' ?>>Dictionary</a>
  <a href="/guides"<?= str_starts_with($currentPath, '/guides') ? ' aria-current="page"' : '' ?>>Guides</a>

  <?php if ($userId !== null): ?>
    <a href="/app" class="btn btn--primary btn--sm">আমার Dashboard</a>
  <?php else: ?>
    <a href="/login" class="link-muted">Login</a>
    <a href="/register" class="btn btn--accent btn--sm">Get Started</a>
  <?php endif; ?>
</nav>
