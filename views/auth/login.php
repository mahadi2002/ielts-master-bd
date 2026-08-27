<?php
/** @var string $next */
$this->layout('layouts/public', ['title' => 'Login করুন']);
?>
<section class="section">
  <div class="wrap grid grid--2 align-center">
    <div>
      <h1 class="section-title">আবার স্বাগতম</h1>
      <p class="section-sub">আপনার Email ও Password দিয়ে Login করুন।</p>
    </div>

    <div class="otp-box">
      <h2>Login করুন</h2>
      <p class="sub">এখনো Account নেই? <a href="/register" class="link-primary" style="color:#C3C8E8;">তৈরি করুন</a>।</p>

      <?php if ($error = error_for('email')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="/login" data-guard class="stack mt-20">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">

        <div class="field<?= error_for('email') ? ' field--error' : '' ?>">
          <label for="login-email">Email</label>
          <input class="input" type="email" id="login-email" name="email" placeholder="you@example.com"
                 value="<?= e(old('email')) ?>" required autofocus autocomplete="email">
        </div>

        <div class="field">
          <label for="login-password">Password</label>
          <input class="input" type="password" id="login-password" name="password"
                 required autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn--accent btn--block btn--lg">Login করুন →</button>
      </form>

      <p class="fs-sm center mb-0 mt-16"><a href="/forgot-password" class="link-primary" style="color:#C3C8E8;">Password ভুলে গেছেন?</a></p>
    </div>
  </div>
</section>
