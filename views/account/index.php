<?php
/**
 * @var array $user
 */
$this->layout('layouts/public', ['title' => 'Account']);
?>
<section class="section">
  <div class="wrap max-w-520 mi-auto">
    <h1 class="section-title">Account</h1>

    <div class="card mt-20">
      <p><strong>ইমেইল:</strong> <span class="lang-en"><?= e($user['email']) ?></span></p>
    </div>

    <form method="post" action="/account/delete" class="mt-24 js-confirm-delete"
          data-confirm="আপনার Account স্থায়ীভাবে Delete হয়ে যাবে। নিশ্চিত?">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn--ghost btn--sm text-error">Account সম্পূর্ণ Delete করুন</button>
    </form>
  </div>
</section>
