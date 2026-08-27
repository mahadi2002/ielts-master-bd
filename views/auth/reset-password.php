<?php
/** @var string $token */
$this->layout('layouts/public', ['title' => 'নতুন Password সেট করুন']);
?>
<section class="section">
  <div class="wrap">
    <div class="otp-box max-w-520 mi-auto">
      <h2>নতুন Password সেট করুন</h2>

      <?php if ($error = error_for('password')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>
      <?php if ($error = error_for('password_confirmation')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="/reset-password/<?= e($token) ?>" data-guard class="stack mt-20">
        <?= csrf_field() ?>

        <div class="field<?= error_for('password') ? ' field--error' : '' ?>">
          <label for="reset-password">নতুন Password</label>
          <input class="input" type="password" id="reset-password" name="password"
                 minlength="8" required autofocus autocomplete="new-password">
          <span class="field-hint">কমপক্ষে ৮ অক্ষর</span>
        </div>

        <div class="field">
          <label for="reset-password-confirm">Password আবার লিখুন</label>
          <input class="input" type="password" id="reset-password-confirm" name="password_confirmation"
                 minlength="8" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn--accent btn--block btn--lg">Password পরিবর্তন করুন</button>
      </form>
    </div>
  </div>
</section>
