<?php
/**
 * @var string|null $devCode
 */
$this->layout('layouts/public', ['title' => 'Authenticator Code দিন']);
?>
<section class="section">
  <div class="wrap">
    <div class="otp-box">
      <h2>Authenticator Code দিন</h2>
      <p class="sub">Admin Account-এর জন্য দ্বিতীয় ধাপ — আপনার Authenticator App-এ দেখানো ৬ সংখ্যার Code দিন।</p>

      <?php if ($devCode !== null): ?>
        <div class="notice notice--warn">
          <span class="notice__icon" aria-hidden="true">⚙</span>
          <span>Development mode — বর্তমান Code: <strong class="mono"><?= e($devCode) ?></strong>
            (অথবা <span class="mono">123456</span>)</span>
        </div>
      <?php endif; ?>

      <?php if ($error = error_for('code')): ?>
        <div class="notice notice--error" role="alert">
          <span class="notice__icon" aria-hidden="true">!</span><span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="/admin/totp/verify">
        <?= csrf_field() ?>

        <div class="field<?= error_for('code') ? ' field--error' : '' ?>">
          <label for="totp-verify-code">Authenticator Code</label>
          <input class="input input--code" type="text" id="totp-verify-code" name="code"
                 inputmode="numeric" autocomplete="one-time-code" maxlength="6"
                 pattern="[0-9]{6}" required placeholder="------" autofocus>
        </div>

        <button class="btn btn--accent btn--block btn--lg" type="submit">Verify করুন</button>
      </form>
    </div>
  </div>
</section>
