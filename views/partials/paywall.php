<?php
/**
 * Prompts a signed-out visitor to create a free account for full/gated
 * content — the free-tier/gated split still exists (SEO surface vs. the
 * app), it's just gated by having an account now, not a subscription.
 * @var string|null $label
 */
?>
<div class="paywall">
  <div class="paywall__icon" aria-hidden="true">🔓</div>
  <h3>পুরোটা পড়তে Login করুন</h3>
  <p class="text-muted"><?= e($label ?? 'সম্পূর্ণ Content, Quiz, ও Progress Tracking আনলক করুন — সম্পূর্ণ Free।') ?></p>
  <div class="d-actions d-actions--center">
    <a href="/register" class="btn btn--accent btn--lg">Free Account তৈরি করুন</a>
    <a href="/login" class="btn btn--ghost">Login করুন</a>
  </div>
</div>
