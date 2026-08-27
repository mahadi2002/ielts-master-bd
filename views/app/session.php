<?php
/**
 * The blended study session view — one continuous card stack interleaving
 * new-word intro cards with due SM-2 review cards (see SessionController).
 *
 * @var array $queue         Interleaved cards, each with a 'card_type' of 'new'|'review'.
 * @var int   $goalTarget
 * @var int   $goalAchieved
 * @var int   $newCount
 * @var int   $reviewCount
 * @var int   $streakBefore
 */
$this->layout('layouts/app', ['scripts' => ['session.js']]);
?>
<?php if (empty($queue)): ?>
  <div class="celebration">
    <div class="fs-22">✅</div>
    <h1 class="section-title">আজকের সব শেষ!</h1>
    <p class="section-sub mi-auto">আজকের লক্ষ্য পূর্ণ হয়েছে এবং কোনো Review বাকি নেই। Quiz দিয়ে অনুশীলন করুন অথবা আপনার Collection দেখুন।</p>
    <div class="d-actions mt-20">
      <a href="/app/quiz" class="btn btn--primary">Quiz দিন</a>
      <a href="/app/collection" class="btn btn--ghost">Collection দেখুন</a>
    </div>
  </div>
<?php else: ?>
  <div class="text-center mb-24">
    <div class="progress-ring progress-ring--pulse" id="js-goal-ring"
         data-target="<?= (int) $goalTarget ?>" data-achieved="<?= (int) $goalAchieved ?>">
      <svg width="140" height="140" viewBox="0 0 140 140">
        <circle class="track" cx="70" cy="70" r="60"></circle>
        <circle class="fill" cx="70" cy="70" r="60"></circle>
      </svg>
      <div class="progress-ring__center">
        <span class="progress-ring__flame">🔥</span>
        <span class="progress-ring__count"><?= (int) $goalAchieved ?>/<?= (int) $goalTarget ?></span>
        <span class="progress-ring__label">আজকের লক্ষ্য</span>
      </div>
    </div>
    <p class="text-muted fs-sm mt-8">
      <?= (int) $newCount ?>টি নতুন শব্দ · <?= (int) $reviewCount ?>টি Review — একই Session-এ
    </p>
  </div>

  <div class="flashcard-stage" id="js-session-stage"
       data-queue='<?= e(json_encode($queue, JSON_UNESCAPED_UNICODE)) ?>'
       data-goal-target="<?= (int) $goalTarget ?>"
       data-goal-achieved="<?= (int) $goalAchieved ?>"
       data-streak-before="<?= (int) $streakBefore ?>">

    <div class="flashcard-scene">
      <div class="flashcard" id="js-flashcard">
        <div class="flashcard__face flashcard__face--front">
          <span class="band-tag" id="js-fc-badge"></span>
          <div class="flashcard__headword lang-en" id="js-fc-headword"></div>
          <span class="flashcard__ipa lang-en" id="js-fc-ipa"></span>
          <p class="flashcard__hint">কার্ডে ক্লিক করুন অর্থ দেখতে</p>
        </div>
        <div class="flashcard__face flashcard__face--back">
          <p id="js-fc-def-en" class="lang-en"></p>
          <p id="js-fc-def-bn"></p>
          <p class="flashcard__hint lang-en" id="js-fc-example"></p>
          <div class="synonym-list" id="js-fc-synonyms"></div>
        </div>
      </div>
    </div>

    <p class="flashcard-progress-text" id="js-fc-progress-text"></p>

    <!-- New-word cards: "again" and "know" both post to /app/learn/mark (unchanged backend). -->
    <div class="flashcard-actions" id="js-fc-actions-new">
      <button class="btn btn--ghost" id="js-fc-again">আবার দেখাও</button>
      <button class="btn btn--primary" id="js-fc-know">শিখেছি ✓</button>
    </div>

    <!-- Review cards: the four SM-2 ratings post to /app/review/answer (unchanged backend). -->
    <div class="rating-row is-hidden" id="js-fc-actions-review">
      <button class="rating-btn rating-btn--again" data-rating="again"><span class="rating-btn__icon" aria-hidden="true">&#8635;</span> আবার</button>
      <button class="rating-btn rating-btn--hard" data-rating="hard"><span class="rating-btn__icon" aria-hidden="true">&#9650;</span> কঠিন</button>
      <button class="rating-btn rating-btn--good" data-rating="good"><span class="rating-btn__icon" aria-hidden="true">&#9679;</span> ভালো</button>
      <button class="rating-btn rating-btn--easy" data-rating="easy"><span class="rating-btn__icon" aria-hidden="true">&#9733;</span> সহজ</button>
    </div>
  </div>

  <div class="empty-state is-hidden" id="js-session-done">
    <div class="empty-state__icon">🎉</div>
    <h2 class="section-title">Session সম্পন্ন!</h2>
    <p class="section-sub mi-auto">আজকের সবকটি কার্ড শেষ। নিচে আপনার ফলাফল দেখুন।</p>

    <div class="grid grid--3 mt-20 max-w-520 mi-auto">
      <div class="card stat-tile">
        <div class="stat-tile__value"><span data-count-to="0" id="js-recap-new">0</span></div>
        <div class="stat-tile__label">নতুন শব্দ শেখা হয়েছে</div>
      </div>
      <div class="card stat-tile">
        <div class="stat-tile__value"><span data-count-to="0" id="js-recap-review">0</span></div>
        <div class="stat-tile__label">Review সম্পন্ন</div>
      </div>
      <div class="card stat-tile">
        <div class="stat-tile__value">🔥 <span data-count-to="0" id="js-recap-streak">0</span></div>
        <div class="stat-tile__label" id="js-recap-streak-label">Current Streak</div>
      </div>
    </div>

    <div class="text-center mt-20" id="js-recap-ring-wrap">
      <div class="progress-ring progress-ring--light" id="js-recap-ring" data-target="100" data-achieved="0">
        <svg width="120" height="120" viewBox="0 0 140 140">
          <circle class="track" cx="70" cy="70" r="60"></circle>
          <circle class="fill" cx="70" cy="70" r="60"></circle>
        </svg>
        <div class="progress-ring__center">
          <span class="progress-ring__count" id="js-recap-accuracy-text">0%</span>
          <span class="progress-ring__label">Review Accuracy</span>
        </div>
      </div>
    </div>

    <div class="d-actions mt-20">
      <a href="/app/quiz" class="btn btn--primary">Quiz দিন</a>
      <a href="/app" class="btn btn--ghost">Dashboard-এ ফিরুন</a>
    </div>
  </div>
<?php endif; ?>
