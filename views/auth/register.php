<?php
/** @var string $next */
$this->layout('layouts/public', ['title' => 'Account তৈরি করুন']);
?>
<section class="section">
  <div class="wrap grid grid--2 align-center">
    <div>
      <h1 class="section-title">আজই শুরু করুন — সম্পূর্ণ Free</h1>
      <p class="section-sub">একটি Account তৈরি করুন, কোনো Payment লাগবে না।</p>
      <ul class="stack mt-24">
        <li>✅ প্রতিদিন Daily Goal + Bonus Word Reward</li>
        <li>✅ Spaced Repetition দিয়ে দীর্ঘমেয়াদী মনে রাখা</li>
        <li>✅ Band 6/7/8/9 অনুযায়ী সাজানো শব্দভাণ্ডার</li>
        <li>✅ Unlimited Quiz, Guide &amp; Progress Dashboard</li>
      </ul>
    </div>

    <div class="otp-box">
      <h2>নতুন Account তৈরি করুন</h2>
      <p class="sub">আগে থেকেই Account থাকলে <a href="/login" class="link-primary" style="color:#C3C8E8;">Login করুন</a>।</p>

      <?php if ($error = error_for('email')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>
      <?php if ($error = error_for('password_confirmation')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="/register" data-guard class="stack mt-20">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">

        <div class="field<?= error_for('email') ? ' field--error' : '' ?>">
          <label for="reg-email">Email</label>
          <input class="input" type="email" id="reg-email" name="email" placeholder="you@example.com"
                 value="<?= e(old('email')) ?>" required autofocus autocomplete="email">
        </div>

        <div class="field<?= error_for('password') ? ' field--error' : '' ?>">
          <label for="reg-password">Password</label>
          <input class="input" type="password" id="reg-password" name="password"
                 minlength="8" required autocomplete="new-password">
          <span class="field-hint">কমপক্ষে ৮ অক্ষর</span>
        </div>

        <div class="field">
          <label for="reg-password-confirm">Password আবার লিখুন</label>
          <input class="input" type="password" id="reg-password-confirm" name="password_confirmation"
                 minlength="8" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn--accent btn--block btn--lg">Account তৈরি করুন →</button>
      </form>
    </div>
  </div>
</section>
