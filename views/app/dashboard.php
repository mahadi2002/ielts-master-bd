<?php
/**
 * @var array      $statusCounts
 * @var array      $weakWords
 * @var array      $weeklyActivity
 * @var array      $streak
 * @var array      $todayProgress
 * @var int        $collectionCount
 * @var float      $accuracy
 * @var int        $completedThisWeek
 * @var int        $dueCount
 * @var array      $bandCoverage
 * @var int        $targetBand
 * @var array|null $recentUnlock
 * @var array      $badges
 */
$this->layout('layouts/app');
$statusLabels = config('content.word_status', []);
?>
<h1 class="section-title">Dashboard</h1>
<p class="section-sub">আপনার শেখার অগ্রগতি একনজরে।</p>

<div class="d-actions d-actions--start mt-16">
  <?php if ($dueCount > 0): ?>
    <a href="/app/review" class="btn btn--accent">🔁 Review করুন — <?= (int) $dueCount ?> শব্দ অপেক্ষমাণ</a>
  <?php endif; ?>
  <a href="/app/learn" class="btn <?= $dueCount > 0 ? 'btn--ghost' : 'btn--accent' ?>">📖 নতুন শব্দ শিখুন</a>
</div>

<?php if (!empty($badges)): ?>
  <div class="chip-row mt-16">
    <?php foreach ($badges as $badge): ?>
      <span class="streak-chip"><?= e($badge['icon']) ?> <?= e($badge['label']) ?></span>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid grid--4 mt-24">
  <div class="card stat-tile"><div class="stat-tile__value">🔥 <span data-count-to="<?= (int) $streak['current_streak'] ?>">0</span></div><div class="stat-tile__label">Current Streak</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $streak['longest_streak'] ?>">0</span></div><div class="stat-tile__label">Longest Streak</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= (int) $collectionCount ?>">0</span></div><div class="stat-tile__label">Exclusive Words</div></div>
  <div class="card stat-tile"><div class="stat-tile__value"><span data-count-to="<?= e((string) $accuracy) ?>" data-count-decimals="1">0</span>%</div><div class="stat-tile__label">Quiz Accuracy</div></div>
</div>

<div class="grid grid--2 mt-24">
  <div class="card">
    <h3>আজকের লক্ষ্য</h3>
    <div class="progress-ring progress-ring--light m-16-auto"
         data-target="<?= (int) $todayProgress['goal_target'] ?>" data-achieved="<?= (int) $todayProgress['goal_achieved'] ?>">
      <svg width="140" height="140" viewBox="0 0 140 140">
        <circle class="track" cx="70" cy="70" r="60"></circle>
        <circle class="fill" cx="70" cy="70" r="60"></circle>
      </svg>
      <div class="progress-ring__center">
        <span class="progress-ring__flame">🎯</span>
        <span class="progress-ring__count"><?= (int) $todayProgress['goal_achieved'] ?>/<?= (int) $todayProgress['goal_target'] ?></span>
      </div>
    </div>
    <p class="text-center text-muted">গত ৭ দিনে <?= (int) $completedThisWeek ?> বার লক্ষ্য পূর্ণ হয়েছে</p>
  </div>

  <div class="card">
    <h3>শব্দের অবস্থা</h3>
    <ul class="stack mt-12">
      <?php foreach (['new', 'learning', 'review', 'mastered'] as $key): ?>
        <li class="weak-word-row"><span><?= e((string) ($statusLabels[$key] ?? $key)) ?></span><strong><?= (int) $statusCounts[$key] ?></strong></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<div class="grid grid--2 mt-24">
  <div class="card">
    <h3>সাপ্তাহিক কার্যক্রম</h3>
    <div class="bar-chart mt-20">
      <?php
        $max = 1;
        foreach ($weeklyActivity as $row) { $max = max($max, (int) $row['c']); }
      ?>
      <?php foreach ($weeklyActivity as $row): ?>
        <div class="bar-chart__col">
          <div class="bar-chart__bar" data-bar-height="<?= (int) round(((int) $row['c'] / $max) * 100) ?>"></div>
          <span class="bar-chart__label"><?= e(date('d/m', strtotime($row['d']))) ?></span>
        </div>
      <?php endforeach; ?>
      <?php if (empty($weeklyActivity)): ?><p class="text-muted">এখনো কোনো কার্যক্রম নেই।</p><?php endif; ?>
    </div>
  </div>

  <div class="card">
    <h3>দুর্বল শব্দ (Weak Words)</h3>
    <ul class="stack mt-12">
      <?php foreach ($weakWords as $w): ?>
        <li class="weak-word-row"><span class="lang-en"><?= e($w['headword']) ?></span><span class="text-muted"><?= e($w['definition_bn']) ?></span></li>
      <?php endforeach; ?>
      <?php if (empty($weakWords)): ?><p class="text-muted">এখনো কোনো দুর্বল শব্দ চিহ্নিত হয়নি — চালিয়ে যান!</p><?php endif; ?>
    </ul>
  </div>
</div>

<div class="grid grid--2 mt-24">
  <div class="card">
    <h3>Band অনুযায়ী অগ্রগতি <span class="text-muted fs-sm">(আপনার Target: Band <?= (int) $targetBand ?>)</span></h3>
    <ul class="stack mt-12">
      <?php foreach ($bandCoverage as $band => $c): ?>
        <?php $pct = $c['total'] > 0 ? (int) round(($c['started'] / $c['total']) * 100) : 0; ?>
        <li>
          <div class="d-actions d-actions--between">
            <span class="<?= $band === $targetBand ? 'link-primary' : '' ?>">Band <?= (int) $band ?><?= $band === $targetBand ? ' 🎯' : '' ?></span>
            <span class="text-muted fs-sm"><?= (int) $c['started'] ?>/<?= (int) $c['total'] ?> শব্দ শুরু হয়েছে</span>
          </div>
          <div class="quiz-progress__bar mt-6"><div class="quiz-progress__fill" data-bar-width="<?= $pct ?>"></div></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="card">
    <h3>সাম্প্রতিক Exclusive Word</h3>
    <?php if ($recentUnlock): ?>
      <a href="/app/collection" class="card card--hover">
        <span class="band-tag band-tag--exclusive">Band <?= (int) $recentUnlock['ielts_band_level'] ?> · Exclusive</span>
        <div class="headword-md lang-en mt-8"><?= e($recentUnlock['headword']) ?></div>
        <p class="text-muted mt-6"><?= e($recentUnlock['definition_bn']) ?></p>
      </a>
    <?php else: ?>
      <p class="text-muted">আজকের লক্ষ্য পূর্ণ করলে প্রথম Exclusive Word Unlock হবে।</p>
      <a href="/app/learn" class="btn btn--accent btn--sm mt-12">শেখা শুরু করুন</a>
    <?php endif; ?>
  </div>
</div>
