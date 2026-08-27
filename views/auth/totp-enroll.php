<?php
/**
 * @var string      $secretDisplay
 * @var string      $otpauthUri
 * @var string|null $devCode
 */
$this->layout('layouts/public', ['title' => 'Authenticator App সেটআপ করুন']);
?>
<section class="section">
  <div class="wrap">
    <div class="otp-box">
      <h2>Authenticator App সেটআপ করুন</h2>
      <p class="sub">Admin Account-এর জন্য একটি অতিরিক্ত নিরাপত্তা স্তর — Google Authenticator, Authy বা যেকোনো TOTP App-এ নিচের Key-টি যোগ করুন।</p>

      <div class="notice notice--info">
        <span class="notice__icon" aria-hidden="true">🔑</span>
        <span>Manual Entry Key: <strong class="mono"><?= e($secretDisplay) ?></strong></span>
      </div>

      <p class="fs-sm text-muted">
        Authenticator App-এ "Setup Key দিয়ে যোগ করুন" বেছে নিয়ে উপরের Key-টি বসান, অথবা
        নিচের লিংকটি এমন কোনো ডিভাইসে খুলুন যেখানে App-টি ইনস্টল আছে:<br>
        <span class="mono fs-sm" style="word-break: break-all;"><?= e($otpauthUri) ?></span>
      </p>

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

      <form method="post" action="/admin/totp/enroll">
        <?= csrf_field() ?>

        <div class="field<?= error_for('code') ? ' field--error' : '' ?>">
          <label for="totp-enroll-code">App-এ দেখানো ৬ সংখ্যার Code</label>
          <input class="input input--code" type="text" id="totp-enroll-code" name="code"
                 inputmode="numeric" autocomplete="one-time-code" maxlength="6"
                 pattern="[0-9]{6}" required placeholder="------">
        </div>

        <button class="btn btn--accent btn--block btn--lg" type="submit">যাচাই করে সক্রিয় করুন</button>
      </form>

      <p class="fs-sm center mb-0">এই Key-টি কারো সাথে Share করবেন না — যে কেউ এটি জানলে আপনার Admin Account-এ ঢুকতে পারবে।</p>
    </div>
  </div>
</section>
