<?php $this->layout('layouts/public', ['title' => 'Password Reset']); ?>
<section class="section">
  <div class="wrap">
    <div class="otp-box max-w-520 mi-auto">
      <h2>Password ভুলে গেছেন?</h2>
      <p class="sub">আপনার Email দিন — একটি Reset Link পাঠানো হবে।</p>

      <?php if ($error = error_for('email')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="/forgot-password" data-guard class="stack mt-20">
        <?= csrf_field() ?>

        <div class="field<?= error_for('email') ? ' field--error' : '' ?>">
          <label for="forgot-email">Email</label>
          <input class="input" type="email" id="forgot-email" name="email" placeholder="you@example.com"
                 value="<?= e(old('email')) ?>" required autofocus autocomplete="email">
        </div>

        <button type="submit" class="btn btn--accent btn--block btn--lg">Reset Link পাঠান →</button>
      </form>

      <p class="fs-sm center mb-0 mt-16"><a href="/login" class="link-primary" style="color:#C3C8E8;">Login-এ ফিরে যান</a></p>
    </div>
  </div>
</section>
