<?php
/**
 * @var int   $wordCount
 * @var int   $userCount
 * @var int   $newUsers7d
 * @var int   $openQuestions
 * @var array $pools
 * @var array $alerts
 */
$this->layout('layouts/admin', ['title' => 'Dashboard']);
?>
<h1 class="section-title">Admin Dashboard</h1>

<div class="grid grid--4 mt-20">
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $userCount ?>">0</span></div><div class="stat-tile__label">Active Users</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $newUsers7d ?>">0</span></div><div class="stat-tile__label">নতুন (৭ দিন)</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $wordCount ?>">0</span></div><div class="stat-tile__label">মোট শব্দ</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $openQuestions ?>">0</span></div><div class="stat-tile__label">Open প্রশ্ন</div></div>
</div>

<?php if (!empty($alerts)): ?>
  <div class="mt-20">
    <?php foreach ($alerts as $alert): ?>
      <?php $ctx = json_decode($alert['context'] ?? '{}', true); ?>
      <div class="alert-row">
        <span>⚠️ <?= e($alert['alert_type']) ?> — Band <?= e((string) ($ctx['band'] ?? '?')) ?>
          <?php if (isset($ctx['remaining'])): ?>(অবশিষ্ট: <?= (int) $ctx['remaining'] ?>)<?php endif; ?>
        </span>
        <span class="text-muted fs-xs"><?= bn_date($alert['created_at']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card mt-20">
  <h3>Exclusive Word Pool</h3>
  <div class="grid grid--4 mt-16">
    <?php foreach ($pools as $pool): ?>
      <div class="stat-tile <?= (int) $pool['unclaimed'] < 14 ? 'card--accent' : '' ?>">
        <div class="stat-tile__value"><span data-count-to="<?= (int) $pool['unclaimed'] ?>">0</span> / <span data-count-to="<?= (int) $pool['total'] ?>">0</span></div>
        <div class="stat-tile__label">Band <?= (int) $pool['band'] ?> Unclaimed</div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
